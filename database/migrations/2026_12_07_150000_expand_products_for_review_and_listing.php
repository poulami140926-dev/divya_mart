<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('slug', 180)->nullable()->unique();
            $table->string('short_description', 500)->nullable();
            $table->string('brand', 120)->nullable();
            $table->string('product_type', 30)->default('physical');
            $table->string('sku', 80)->nullable()->unique();
            $table->decimal('mrp', 10, 2)->nullable();
            $table->decimal('cost_price', 10, 2)->nullable();
            $table->decimal('gst_rate', 5, 2)->default(0);
            $table->decimal('commission_percentage', 5, 2)->default(0);
            $table->string('thumbnail_path')->nullable();
            $table->json('gallery_images')->nullable();
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('available_stock')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);
            $table->decimal('shipping_weight', 8, 3)->nullable();
            $table->decimal('length', 8, 2)->nullable();
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
            $table->string('shipping_class', 80)->nullable();
            $table->decimal('shipping_charge', 10, 2)->default(0);
            $table->boolean('free_shipping')->default(false);
            $table->boolean('return_eligible')->default(true);
            $table->unsignedSmallInteger('return_period_days')->nullable();
            $table->text('delivery_restrictions')->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->index(['status', 'published_at']);
        });

        DB::table('products')->orderBy('id')->chunkById(100, function ($products): void {
            foreach ($products as $product) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update([
                        'slug' => 'product-'.$product->id,
                        'mrp' => $product->price,
                        'stock_quantity' => $product->stock,
                        'available_stock' => $product->stock,
                    ]);
            }
        });

        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->json('attributes');
            $table->string('sku', 80)->unique();
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');

        Schema::table('products', function (Blueprint $table): void {
            $table->dropForeign(['reviewed_by']);
            $table->dropUnique(['slug']);
            $table->dropUnique(['sku']);
            $table->dropIndex(['status', 'published_at']);
            $table->dropColumn([
                'slug',
                'short_description',
                'brand',
                'product_type',
                'sku',
                'mrp',
                'cost_price',
                'gst_rate',
                'commission_percentage',
                'thumbnail_path',
                'gallery_images',
                'stock_quantity',
                'available_stock',
                'low_stock_threshold',
                'shipping_weight',
                'length',
                'width',
                'height',
                'shipping_class',
                'shipping_charge',
                'free_shipping',
                'return_eligible',
                'return_period_days',
                'delivery_restrictions',
                'status',
                'reviewed_by',
                'reviewed_at',
                'published_at',
            ]);
        });
    }
};
