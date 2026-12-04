<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_banners', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 120)->nullable();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->string('button_text', 80)->nullable();
            $table->string('link_url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('home_banners')->insert([
            [
                'eyebrow' => '⚡ MEGA ELECTRONICS SALE',
                'title' => 'Discover The Future Of Electronics!',
                'description' => 'Explore smartphones, laptops, smart gadgets and premium electronics at unbeatable prices.',
                'image_path' => 'img/elec.png',
                'button_text' => 'SHOP ELECTRONICS',
                'link_url' => '/products',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'eyebrow' => '⚡ POWER YOUR EV JOURNEY',
                'title' => 'Go Electric. Go Smarter. Go Further!',
                'description' => 'Discover EV chargers, charging cables, batteries and smart electric vehicle accessories.',
                'image_path' => 'img/ev.png',
                'button_text' => 'EXPLORE EV PRODUCTS',
                'link_url' => '/ev-products',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'eyebrow' => '🪔 FESTIVE & PUJA COLLECTION',
                'title' => 'Bring Light & Devotion To Every Celebration!',
                'description' => 'Discover LED Diyas, electric Aarti, Mandir Lights, electronic bells and beautiful festive decorations.',
                'image_path' => 'img/puja.png',
                'button_text' => 'SHOP PUJA COLLECTION',
                'link_url' => '/puja-samagri',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('home_banners');
    }
};
