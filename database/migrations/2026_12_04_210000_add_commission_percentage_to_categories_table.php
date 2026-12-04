<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->decimal('commission_percentage', 5, 2)->nullable()->after('image_path');
        });

        DB::table('categories')
            ->whereNull('parent_id')
            ->update(['commission_percentage' => 0]);
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn('commission_percentage');
        });
    }
};
