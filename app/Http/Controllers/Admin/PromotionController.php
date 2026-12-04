<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class PromotionController extends Controller
{
    public function index(): View
    {
        return view('admin.web-settings.promotions.index', [
            'promotions' => Promotion::query()
                ->orderBy('placement')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.web-settings.promotions.form', ['promotion' => new Promotion]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, true);
        $data['image_path'] = $this->storeImage($request);

        Promotion::create($data);

        return redirect()->route('admin.web-settings.promotions.index')
            ->with('status', 'Promotion created.');
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.web-settings.promotions.form', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $oldImagePath = $promotion->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        $promotion->update($data);
        if (isset($data['image_path']) && $oldImagePath !== $promotion->image_path) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return redirect()->route('admin.web-settings.promotions.index')
            ->with('status', 'Promotion updated.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $imagePath = $promotion->image_path;
        $promotion->delete();
        $this->deleteUploadedImage($imagePath);

        return redirect()->route('admin.web-settings.promotions.index')
            ->with('status', 'Promotion deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, bool $requireImage): array
    {
        $data = $request->validate([
            'placement' => ['required', Rule::in(['tile', 'callout'])],
            'label' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:180'],
            'highlighted_text' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'link_url' => ['nullable', 'string', 'max:2048', 'regex:/^(https?:\/\/|\/|#)/i'],
            'discount_percentage' => ['nullable', 'integer', 'min:0', 'max:100'],
            'supporting_text' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('image')->store('promotions', 'public');
        if (!is_string($path)) {
            throw new RuntimeException('Unable to store the promotion image.');
        }

        return $path;
    }

    private function deleteUploadedImage(string $path): void
    {
        if (!str_starts_with($path, 'promotions/')) {
            return;
        }

        if (!Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Unable to remove the promotion image.');
        }
    }
}
