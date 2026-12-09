<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

class ProductSubmissionService
{
    /**
     * @param  array<int, int>  $categoryIds
     * @return array<string, array<int, mixed>>
     */
    public function rules(Request $request, ?Product $product, array $categoryIds): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:180', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category_id' => ['required', 'integer', Rule::in($categoryIds)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:10000'],
            'brand' => ['nullable', 'string', 'max:120'],
            'product_type' => ['required', Rule::in(['physical', 'digital', 'service'])],
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product?->id)],
            'image' => [$product?->image_path ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'mrp' => ['required', 'numeric', 'gt:0', 'max:99999999.99', 'gte:selling_price'],
            'selling_price' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'cost_price' => ['nullable', 'numeric', 'gte:0', 'max:99999999.99'],
            'gst_rate' => ['required', 'numeric', 'between:0,100'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'available_stock' => ['required', 'integer', 'min:0', 'lte:stock_quantity'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000000'],
            'variants' => ['nullable', 'array', 'max:40'],
            'variants.*.id' => [
                'nullable',
                'integer',
                Rule::exists('product_variants', 'id')->where('product_id', $product?->id ?? 0),
            ],
            'variants.*.size' => ['nullable', 'string', 'max:60'],
            'variants.*.color' => ['nullable', 'string', 'max:60'],
            'variants.*.material' => ['nullable', 'string', 'max:60'],
            'variants.*.attribute_set' => ['nullable', 'string', 'max:120'],
            'variants.*.custom_attribute' => ['nullable', 'string', 'max:120'],
            'variants.*.variant_sku' => ['required', 'string', 'max:80'],
            'variants.*.variant_price' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
            'variants.*.variant_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'variants.*.variant_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'variants.*.status' => ['required', Rule::in(['active', 'inactive'])],
            'shipping_weight' => ['nullable', 'numeric', 'gt:0', 'max:99999.999'],
            'length' => ['nullable', 'numeric', 'gt:0', 'max:99999.99'],
            'width' => ['nullable', 'numeric', 'gt:0', 'max:99999.99'],
            'height' => ['nullable', 'numeric', 'gt:0', 'max:99999.99'],
            'shipping_class' => ['nullable', 'string', 'max:80'],
            'shipping_charge' => ['required', 'numeric', 'gte:0', 'max:99999999.99'],
            'free_shipping' => ['required', Rule::in(['0', '1', 0, 1])],
            'return_eligible' => ['required', Rule::in(['0', '1', 0, 1])],
            'return_period_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'delivery_restrictions' => ['nullable', 'string', 'max:2000'],
        ];

        foreach ($request->input('variants', []) as $index => $variant) {
            $variantId = $variant['id'] ?? null;
            $existingVariant = $variantId
                ? $product?->variants()->whereKey($variantId)->exists()
                : false;

            $skuRule = Rule::unique('product_variants', 'sku');
            if ($existingVariant) {
                $skuRule->ignore($variantId);
            }
            $rules["variants.{$index}.variant_sku"][] = $skuRule;
        }

        return $rules;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(
        Request $request,
        Product $product,
        ?Seller $seller,
        Category $category,
        array $data,
        bool $publish = false,
        ?int $reviewedBy = null,
    ): Product {
        return DB::transaction(function () use ($request, $product, $seller, $category, $data, $publish, $reviewedBy): Product {
            $mainImage = $this->storeImage($request, 'image') ?? $product->image_path;
            $thumbnail = $this->storeImage($request, 'thumbnail') ?? $product->thumbnail_path;
            $gallery = $product->gallery_images ?? [];

            if ($request->hasFile('gallery_images')) {
                $gallery = [];
                foreach ($request->file('gallery_images') as $file) {
                    $gallery[] = $this->storeUploadedFile($file);
                }
            }

            $rate = $seller?->commission_percentage ?? $category->effectiveCommissionPercentage();
            $status = $publish ? 'approved' : ($product->exists ? $product->status : 'pending');

            $product->fill([
                'category_id' => $category->id,
                'name' => $data['name'],
                'slug' => $data['slug'],
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'],
                'brand' => $data['brand'] ?? null,
                'product_type' => $data['product_type'],
                'sku' => $data['sku'] ?? null,
                'price' => $data['selling_price'],
                'mrp' => $data['mrp'],
                'cost_price' => $data['cost_price'] ?? null,
                'gst_rate' => $data['gst_rate'],
                'commission_percentage' => $rate,
                'stock' => $data['stock_quantity'],
                'stock_quantity' => $data['stock_quantity'],
                'available_stock' => $data['available_stock'],
                'low_stock_threshold' => $data['low_stock_threshold'],
                'image_path' => $mainImage,
                'thumbnail_path' => $thumbnail,
                'gallery_images' => $gallery,
                'shipping_weight' => $data['shipping_weight'] ?? null,
                'length' => $data['length'] ?? null,
                'width' => $data['width'] ?? null,
                'height' => $data['height'] ?? null,
                'shipping_class' => $data['shipping_class'] ?? null,
                'shipping_charge' => $data['shipping_charge'],
                'free_shipping' => (bool) $data['free_shipping'],
                'return_eligible' => (bool) $data['return_eligible'],
                'return_period_days' => $data['return_eligible'] ? ($data['return_period_days'] ?? null) : null,
                'delivery_restrictions' => $data['delivery_restrictions'] ?? null,
                'status' => $status,
                'reviewed_by' => $publish ? $reviewedBy : $product->reviewed_by,
                'reviewed_at' => $publish ? now() : $product->reviewed_at,
                'published_at' => $publish ? now() : $product->published_at,
            ]);

            if (! $product->exists) {
                if ($seller) {
                    $seller->products()->save($product);
                } else {
                    $product->save();
                }
            } else {
                $product->save();
            }

            $existingVariants = $product->variants()->get()->keyBy('id');
            $product->variants()->delete();

            foreach ($data['variants'] ?? [] as $index => $variantData) {
                $attributes = array_filter([
                    'set' => $variantData['attribute_set'] ?? null,
                    'size' => $variantData['size'] ?? null,
                    'color' => $variantData['color'] ?? null,
                    'material' => $variantData['material'] ?? null,
                    'other' => $variantData['custom_attribute'] ?? null,
                ], fn (?string $value): bool => filled($value));

                $oldVariant = isset($variantData['id'])
                    ? $existingVariants->get($variantData['id'])
                    : null;

                $product->variants()->create([
                    'attributes' => $attributes,
                    'sku' => $variantData['variant_sku'],
                    'price' => $variantData['variant_price'] ?? null,
                    'stock' => $variantData['variant_stock'],
                    'image_path' => $this->storeImage($request, "variants.{$index}.variant_image")
                        ?? $oldVariant?->image_path,
                    'is_active' => $variantData['status'] === 'active',
                ]);
            }

            return $product->load('variants', 'category');
        });
    }

    private function storeImage(Request $request, string $key): ?string
    {
        $file = $request->file($key);

        return $file ? $this->storeUploadedFile($file) : null;
    }

    private function storeUploadedFile(UploadedFile $file): string
    {
        $path = $file->store('products', 'public');
        if (! is_string($path)) {
            throw new RuntimeException('Unable to store a product image.');
        }

        return $path;
    }
}
