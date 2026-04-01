<?php

use App\Models\AttributeValue;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('attribute_values', 'product_id')) {
            Schema::table('attribute_values', function (Blueprint $table) {
                $table->foreignId('product_id')->nullable()->after('id')->constrained('products')->cascadeOnDelete();
            });
        }

        $this->createPlainIndexIfMissing('attribute_values', 'attribute_values_attribute_id_index', [
            'attribute_id',
        ]);

        $this->dropIndexIfExists('attribute_values', 'attribute_values_attribute_id_value_unique');
        $this->dropIndexIfExists('attribute_values', 'attribute_values_attribute_id_slug_unique');

        $productIds = Product::query()->pluck('id');

        foreach ($productIds as $productId) {
            $variantValueIds = DB::table('attribute_value_product_variant')
                ->join('product_variants', 'product_variants.id', '=', 'attribute_value_product_variant.product_variant_id')
                ->where('product_variants.product_id', $productId)
                ->pluck('attribute_value_product_variant.attribute_value_id')
                ->unique()
                ->values();

            foreach ($variantValueIds as $valueId) {
                $value = AttributeValue::query()->find($valueId);
                if (! $value) {
                    continue;
                }

                $existing = AttributeValue::query()
                    ->where('product_id', $productId)
                    ->where('attribute_id', $value->attribute_id)
                    ->where('value', $value->value)
                    ->first();

                if (! $existing) {
                    $existing = AttributeValue::query()->create([
                        'product_id' => $productId,
                        'attribute_id' => $value->attribute_id,
                        'value' => $value->value,
                        'slug' => $value->slug,
                        'extra_price' => $value->extra_price,
                    ]);
                }

                DB::table('attribute_value_product_variant')
                    ->join('product_variants', 'product_variants.id', '=', 'attribute_value_product_variant.product_variant_id')
                    ->where('product_variants.product_id', $productId)
                    ->where('attribute_value_product_variant.attribute_value_id', $valueId)
                    ->update([
                        'attribute_value_id' => $existing->id,
                    ]);
            }
        }

        AttributeValue::query()->whereNull('product_id')->delete();

        Schema::table('attribute_values', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable(false)->change();
        });

        $this->createIndexIfMissing('attribute_values', 'product_attribute_value_unique', [
            'product_id',
            'attribute_id',
            'value',
        ]);
        $this->createIndexIfMissing('attribute_values', 'product_attribute_slug_unique', [
            'product_id',
            'attribute_id',
            'slug',
        ]);
    }

    public function down(): void
    {
        $this->dropIndexIfExists('attribute_values', 'product_attribute_value_unique');
        $this->dropIndexIfExists('attribute_values', 'product_attribute_slug_unique');

        $this->createIndexIfMissing('attribute_values', 'attribute_values_attribute_id_value_unique', [
            'attribute_id',
            'value',
        ]);
        $this->createIndexIfMissing('attribute_values', 'attribute_values_attribute_id_slug_unique', [
            'attribute_id',
            'slug',
        ]);

        if (Schema::hasColumn('attribute_values', 'product_id')) {
            Schema::table('attribute_values', function (Blueprint $table) {
                $table->dropConstrainedForeignId('product_id');
            });
        }
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function createIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if ($this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->unique($columns, $indexName);
        });
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function createPlainIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if ($this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->index($columns, $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
            $blueprint->dropUnique($indexName);
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        if (DB::getDriverName() === 'sqlite') {
            return false;
        }

        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::raw('schema()'))
            ->where('table_name', $table)
            ->where('index_name', $indexName)
            ->exists();
    }
};
