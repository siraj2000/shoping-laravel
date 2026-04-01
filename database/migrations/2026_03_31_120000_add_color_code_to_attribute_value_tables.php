<?php

use App\Support\AttributePresetOptions;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('attribute_preset_values', 'color_code')) {
            Schema::table('attribute_preset_values', function (Blueprint $table) {
                $table->string('color_code', 32)->nullable()->after('slug');
            });
        }

        if (! Schema::hasColumn('attribute_values', 'color_code')) {
            Schema::table('attribute_values', function (Blueprint $table) {
                $table->string('color_code', 32)->nullable()->after('extra_price');
            });
        }

        $this->backfillPresetColorCodes();
        $this->backfillProductColorCodes();
    }

    public function down(): void
    {
        if (Schema::hasColumn('attribute_preset_values', 'color_code')) {
            Schema::table('attribute_preset_values', function (Blueprint $table) {
                $table->dropColumn('color_code');
            });
        }

        if (Schema::hasColumn('attribute_values', 'color_code')) {
            Schema::table('attribute_values', function (Blueprint $table) {
                $table->dropColumn('color_code');
            });
        }
    }

    private function backfillPresetColorCodes(): void
    {
        $rows = DB::table('attribute_preset_values')
            ->join('attributes', 'attributes.id', '=', 'attribute_preset_values.attribute_id')
            ->select('attribute_preset_values.id', 'attribute_preset_values.value', 'attributes.slug as attribute_slug')
            ->get();

        foreach ($rows as $row) {
            if (! AttributePresetOptions::isColorAttribute((string) $row->attribute_slug)) {
                continue;
            }

            $colorCode = AttributePresetOptions::colorCode((string) $row->value);

            if ($colorCode === null) {
                continue;
            }

            DB::table('attribute_preset_values')
                ->where('id', $row->id)
                ->update(['color_code' => $colorCode]);
        }
    }

    private function backfillProductColorCodes(): void
    {
        $rows = DB::table('attribute_values')
            ->join('attributes', 'attributes.id', '=', 'attribute_values.attribute_id')
            ->select('attribute_values.id', 'attribute_values.value', 'attributes.slug as attribute_slug')
            ->get();

        foreach ($rows as $row) {
            if (! AttributePresetOptions::isColorAttribute((string) $row->attribute_slug)) {
                continue;
            }

            $colorCode = AttributePresetOptions::colorCode((string) $row->value);

            if ($colorCode === null) {
                continue;
            }

            DB::table('attribute_values')
                ->where('id', $row->id)
                ->update(['color_code' => $colorCode]);
        }
    }
};
