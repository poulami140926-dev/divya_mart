<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SellerRegistrationController extends Controller
{
    private const SESSION_KEY = 'seller_onboarding';

    public const BUSINESS_TYPES = [
        'Individual / Sole Proprietor',
        'Partnership Firm',
        'Private Limited / LLP',
        'Retail Store',
        'Manufacturer / Brand',
    ];

    public const PRIMARY_CATEGORIES = [
        'Smart Electronics',
        'EV Accessories',
        'Home Appliances',
        'Puja Electronics & Samagri',
        'Sound & Lighting',
        'Computer & Mobile Gadgets',
    ];

    public const INDIAN_STATES = [
        'Andhra Pradesh',
        'Arunachal Pradesh',
        'Assam',
        'Bihar',
        'Chhattisgarh',
        'Delhi',
        'Goa',
        'Gujarat',
        'Haryana',
        'Himachal Pradesh',
        'Jammu and Kashmir',
        'Jharkhand',
        'Karnataka',
        'Kerala',
        'Ladakh',
        'Madhya Pradesh',
        'Maharashtra',
        'Manipur',
        'Meghalaya',
        'Mizoram',
        'Nagaland',
        'Odisha',
        'Puducherry',
        'Punjab',
        'Rajasthan',
        'Sikkim',
        'Tamil Nadu',
        'Telangana',
        'Tripura',
        'Uttar Pradesh',
        'Uttarakhand',
        'West Bengal',
    ];

    public function create(Request $request): View
    {
        $onboarding = $request->session()->get(self::SESSION_KEY, []);

        return view('seller.join', [
            'businessTypes' => self::BUSINESS_TYPES,
            'primaryCategories' => self::PRIMARY_CATEGORIES,
            'indianStates' => self::INDIAN_STATES,
            'draft' => $onboarding['data'] ?? [],
            'savedStep' => (int) ($onboarding['step'] ?? 1),
            'totalSellersCount' => Seller::count(),
        ]);
    }

    public function validateStep(Request $request): JsonResponse
    {
        $step = (int) $request->input('step', 1);

        if ($step < 1 || $step > 4) {
            return response()->json([
                'message' => 'Invalid onboarding step.',
            ], 422);
        }

        $this->normalizeInputs($request);

        $validator = Validator::make(
            $request->all(),
            $this->rulesForStep($step),
            $this->messages()
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please fix the highlighted fields before continuing.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = Arr::except($validator->validated(), [
            'password',
            'password_confirmation',
            'shop_logo',
            'bank_account_number_confirmation',
            'agree_terms',
        ]);

        $onboarding = $request->session()->get(self::SESSION_KEY, [
            'step' => 1,
            'data' => [],
        ]);

        $onboarding['data'] = array_merge($onboarding['data'] ?? [], $validated);
        $onboarding['step'] = min(4, max((int) ($onboarding['step'] ?? 1), $step + 1));

        $request->session()->put(self::SESSION_KEY, $onboarding);

        return response()->json([
            'ok' => true,
            'next_step' => min(4, $step + 1),
            'saved_fields' => array_keys($validated),
        ]);
    }

    public function resetDraft(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return redirect()
            ->route('seller.join')
            ->with('status', 'Seller onboarding form has been reset.');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $this->normalizeInputs($request);

        $allRules = array_merge(
            $this->rulesForStep(1),
            $this->rulesForStep(2),
            $this->rulesForStep(3),
            $this->rulesForStep(4),
        );

        $validator = Validator::make($request->all(), $allRules, $this->messages());

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Please review the form for validation errors.',
                    'errors' => $validator->errors(),
                    'error_step' => $this->firstFailingStep($validator->errors()->keys()),
                ], 422);
            }

            return redirect()
                ->route('seller.join')
                ->withErrors($validator)
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error_step', $this->firstFailingStep($validator->errors()->keys()));
        }

        $data = $validator->validated();

        $logoPath = null;
        if ($request->hasFile('shop_logo')) {
            $logoPath = $request->file('shop_logo')->store('sellers/logos', 'public');
        }

        $seller = DB::transaction(function () use ($data, $logoPath) {
            $user = User::create([
                'name' => $data['full_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'is_admin' => false,
            ]);

            return Seller::create([
                'user_id' => $user->id,
                'application_number' => $this->generateApplicationNumber(),
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'alternate_phone' => $data['alternate_phone'] ?? null,
                'shop_name' => $data['shop_name'],
                'shop_slug' => $data['shop_slug'],
                'business_type' => $data['business_type'],
                'primary_category' => $data['primary_category'],
                'shop_description' => $data['shop_description'] ?? null,
                'shop_logo' => $logoPath,
                'address_line_1' => $data['address_line_1'],
                'address_line_2' => $data['address_line_2'] ?? null,
                'city' => $data['city'],
                'state' => $data['state'],
                'pincode' => $data['pincode'],
                'gstin' => $data['gstin'] ?: null,
                'pan_number' => $data['pan_number'],
                'bank_account_name' => $data['bank_account_name'],
                'bank_name' => $data['bank_name'],
                'bank_account_number' => $data['bank_account_number'],
                'ifsc_code' => $data['ifsc_code'],
                'status' => 'pending',
                'submitted_at' => now(),
            ]);
        });

        $request->session()->forget(self::SESSION_KEY);
        $request->session()->put('last_seller_application', $seller->application_number);

        $redirectUrl = route('seller.join.success', $seller->application_number);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'application_number' => $seller->application_number,
                'redirect' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl);
    }

    public function success(Request $request, string $applicationNumber): View
    {
        abort_unless(
            $request->session()->get('last_seller_application') === $applicationNumber,
            403,
            'This application confirmation is only visible from the submitting session.'
        );

        $seller = Seller::where('application_number', $applicationNumber)->firstOrFail();

        return view('seller.success', [
            'seller' => $seller,
        ]);
    }

    private function normalizeInputs(Request $request): void
    {
        $normalized = [];

        if ($request->filled('email')) {
            $normalized['email'] = strtolower(trim((string) $request->input('email')));
        }

        if ($request->filled('shop_slug')) {
            $normalized['shop_slug'] = Str::slug((string) $request->input('shop_slug'));
        } elseif ($request->filled('shop_name')) {
            $normalized['shop_slug'] = Str::slug((string) $request->input('shop_name'));
        }

        foreach (['gstin', 'pan_number', 'ifsc_code'] as $upperField) {
            if ($request->filled($upperField)) {
                $normalized[$upperField] = strtoupper(trim((string) $request->input($upperField)));
            }
        }

        if ($normalized !== []) {
            $request->merge($normalized);
        }
    }

    private function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => [
                'full_name' => ['required', 'string', 'min:2', 'max:120'],
                'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:sellers,email', 'unique:users,email'],
                'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
                'alternate_phone' => ['nullable', 'regex:/^[6-9][0-9]{9}$/'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            2 => [
                'shop_name' => ['required', 'string', 'min:2', 'max:120'],
                'shop_slug' => ['required', 'string', 'min:3', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:sellers,shop_slug'],
                'business_type' => ['required', 'string', Rule::in(self::BUSINESS_TYPES)],
                'primary_category' => ['required', 'string', Rule::in(self::PRIMARY_CATEGORIES)],
                'shop_description' => ['nullable', 'string', 'max:500'],
                'shop_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            3 => [
                'address_line_1' => ['required', 'string', 'max:180'],
                'address_line_2' => ['nullable', 'string', 'max:180'],
                'city' => ['required', 'string', 'max:100'],
                'state' => ['required', 'string', Rule::in(self::INDIAN_STATES)],
                'pincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
                'gstin' => ['nullable', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
                'pan_number' => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            ],
            4 => [
                'bank_account_name' => ['required', 'string', 'max:120'],
                'bank_name' => ['required', 'string', 'max:120'],
                'bank_account_number' => ['required', 'regex:/^[0-9]{9,18}$/', 'confirmed'],
                'ifsc_code' => ['required', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
                'agree_terms' => ['accepted'],
            ],
            default => [],
        };
    }

    private function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid 10-digit Indian mobile number starting with 6-9.',
            'alternate_phone.regex' => 'Enter a valid 10-digit Indian mobile number starting with 6-9.',
            'shop_slug.regex' => 'Store URL slug may only contain lowercase letters, numbers, and hyphens.',
            'shop_slug.unique' => 'This store URL slug is already taken. Please choose another.',
            'pincode.regex' => 'Enter a valid 6-digit Indian pincode.',
            'gstin.regex' => 'Enter a valid 15-character GSTIN (e.g. 27ABCDE1234F1Z5).',
            'pan_number.regex' => 'Enter a valid 10-character PAN (e.g. ABCDE1234F).',
            'bank_account_number.regex' => 'Account number must be between 9 and 18 digits.',
            'ifsc_code.regex' => 'Enter a valid 11-character IFSC code (e.g. SBIN0001234).',
            'agree_terms.accepted' => 'You must accept the Seller Terms & Commission Policy to submit.',
        ];
    }

    private function firstFailingStep(array $errorKeys): int
    {
        for ($step = 1; $step <= 4; $step++) {
            $stepFields = array_keys($this->rulesForStep($step));
            foreach ($errorKeys as $key) {
                if (in_array($key, $stepFields, true) || $key === 'password_confirmation' || $key === 'bank_account_number_confirmation') {
                    return $step;
                }
            }
        }

        return 1;
    }

    private function generateApplicationNumber(): string
    {
        do {
            $code = 'DM-SEL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Seller::where('application_number', $code)->exists());

        return $code;
    }
}
