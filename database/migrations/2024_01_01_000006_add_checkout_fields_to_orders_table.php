<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('state')->nullable()->after('city');
            $table->string('postal_code', 32)->nullable()->after('state');
            $table->decimal('subtotal', 10, 2)->default(0)->after('postal_code');
            $table->decimal('shipping_amount', 10, 2)->default(0)->after('subtotal');
            $table->decimal('tax_amount', 10, 2)->default(0)->after('shipping_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'state',
                'postal_code',
                'subtotal',
                'shipping_amount',
                'tax_amount',
            ]);
        });
    }
};
