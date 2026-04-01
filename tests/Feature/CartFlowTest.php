<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_update_and_remove_cart_item(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'quantity' => 10,
        ]);

        $this->actingAs($user)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $line = Cart::firstOrFail();
        $this->assertSame(2, $line->quantity);

        $this->actingAs($user)->patch(route('cart.update', $line), [
            'quantity' => 4,
        ])->assertRedirect();

        $this->assertSame(4, $line->fresh()->quantity);

        $this->actingAs($user)->delete(route('cart.remove', $line))
            ->assertRedirect();

        $this->assertDatabaseMissing('carts', [
            'id' => $line->id,
        ]);
    }

    public function test_user_cannot_add_more_than_available_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'quantity' => 1,
        ]);

        $this->actingAs($user)->from(route('products.index'))->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseCount('carts', 0);
    }
}
