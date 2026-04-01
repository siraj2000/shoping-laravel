<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('attribute_values', 'image')) {
            Schema::table('attribute_values', function (Blueprint $table) {
                $table->string('image', 2048)->nullable()->after('color_code');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('attribute_values', 'image')) {
            Schema::table('attribute_values', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
