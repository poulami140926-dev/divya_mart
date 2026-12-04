<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeBanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class HomeBannerController extends Controller
{
    public function index(): View
    {
        return view('admin.web-settings.banners.index', [
            'banners' => HomeBanner::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.web-settings.banners.form', ['banner' => new HomeBanner]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, true);
        $data['image_path'] = $this->storeImage($request);
        $banner = new HomeBanner($data);
        $this->saveAtPosition($banner, $data, (int) $data['sort_order']);

        return redirect()->route('admin.web-settings.banners.index')
            ->with('status', 'Home banner created.');
    }

    public function edit(HomeBanner $banner): View
    {
        return view('admin.web-settings.banners.form', compact('banner'));
    }

    public function update(Request $request, HomeBanner $banner): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $oldImagePath = $banner->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        $this->saveAtPosition($banner, $data, (int) $data['sort_order']);
        if (isset($data['image_path']) && $oldImagePath !== $banner->image_path) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return redirect()->route('admin.web-settings.banners.index')
            ->with('status', 'Home banner updated.');
    }

    public function destroy(HomeBanner $banner): RedirectResponse
    {
        $imagePath = $banner->image_path;
        DB::transaction(function () use ($banner): void {
            $banner->delete();
            $this->normalizeOrder();
        });
        $this->deleteUploadedImage($imagePath);

        return redirect()->route('admin.web-settings.banners.index')
            ->with('status', 'Home banner deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, bool $requireImage): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'link_url' => ['required', 'string', 'max:2048', 'regex:/^(https?:\/\/|\/|#)/i'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function saveAtPosition(HomeBanner $banner, array $data, int $requestedPosition): void
    {
        DB::transaction(function () use ($banner, $data, $requestedPosition): void {
            $banners = HomeBanner::query()
                ->lockForUpdate()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($banner->exists) {
                $banners = $banners->reject(fn (HomeBanner $item): bool => $item->is($banner))->values();
            }

            $position = $requestedPosition === 0
                ? $banners->count() + 1
                : min($requestedPosition, $banners->count() + 1);
            $banner->fill($data);
            $banners->splice($position - 1, 0, [$banner]);

            foreach ($banners as $index => $item) {
                $nextPosition = $index + 1;
                if ($item !== $banner && (int) $item->sort_order === $nextPosition) {
                    continue;
                }

                $item->sort_order = $nextPosition;
                $item->save();
            }
        });
    }

    private function normalizeOrder(): void
    {
        HomeBanner::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values()
            ->each(function (HomeBanner $banner, int $index): void {
                $position = $index + 1;
                if ((int) $banner->sort_order === $position) {
                    return;
                }

                $banner->sort_order = $position;
                $banner->save();
            });
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('image')->store('home-banners', 'public');
        if (!is_string($path)) {
            throw new RuntimeException('Unable to store the home banner image.');
        }

        return $path;
    }

    private function deleteUploadedImage(string $path): void
    {
        if (!str_starts_with($path, 'home-banners/')) {
            return;
        }

        if (!Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Unable to remove the home banner image.');
        }
    }
}
