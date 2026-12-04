<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('placement', 20);
            $table->string('label', 120)->nullable();
            $table->string('title', 180);
            $table->string('highlighted_text', 180)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->string('button_text', 80)->nullable();
            $table->string('link_url', 2048)->nullable();
            $table->unsignedTinyInteger('discount_percentage')->nullable();
            $table->string('supporting_text', 180)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('promotions')->insert([
            [
                'placement' => 'tile',
                'label' => null,
                'title' => 'EV products promotion',
                'highlighted_text' => null,
                'description' => null,
                'image_path' => 'img/ev1.png',
                'button_text' => null,
                'link_url' => '/ev-products',
                'discount_percentage' => null,
                'supporting_text' => null,
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'placement' => 'tile',
                'label' => null,
                'title' => 'Puja products promotion',
                'highlighted_text' => null,
                'description' => null,
                'image_path' => 'img/puja2.png',
                'button_text' => null,
                'link_url' => '/puja-samagri',
                'discount_percentage' => null,
                'supporting_text' => null,
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'placement' => 'callout',
                'label' => 'LIMITED TIME OFFER',
                'title' => 'Big Deals.',
                'highlighted_text' => 'Bigger Savings!',
                'description' => 'Upgrade your lifestyle with amazing electronics, smart gadgets, EV accessories and more.',
                'image_path' => 'img/cta.png',
                'button_text' => 'SHOP NOW',
                'link_url' => '/products',
                'discount_percentage' => 50,
                'supporting_text' => 'Exciting Deals Await!',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
