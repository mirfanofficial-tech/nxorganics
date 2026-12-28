<?php
namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartDrawerTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attrs = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Herbal Face Wash',
            'slug' => 'herbal-face-wash',
            'price' => 1200,
            'stock' => 10,
            'track_stock' => true,
            'is_active' => true,
        ], $attrs));
    }

    public function test_layout_includes_the_cart_drawer(): void
    {
        $this->get('/')->assertOk()->assertSee('id="cartDrawer"', false);
    }

    public function test_drawer_endpoint_returns_rendered_html_and_counters(): void
    {
        $p = $this->product();

        $res = $this->withSession(['cart' => [$p->id => 2]])->getJson(route('cart.drawer'));

        $res->assertOk()->assertJsonPath('count', 2)->assertJsonPath('subtotal', 2400);
        $this->assertStringContainsString('Herbal Face Wash', $res->json('html'));
        $this->assertStringContainsString('Rs. 2,400', $res->json('html'));
    }

    public function test_ajax_add_to_cart_returns_drawer_payload_and_opens(): void
    {
        $p = $this->product();

        $res = $this->postJson(route('cart.add'), ['product_id' => $p->id, 'qty' => 2]);

        $res->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('open', true)
            ->assertJsonPath('count', 2)
            ->assertJsonPath('message', 'Product added to cart.');
        $this->assertStringContainsString('Herbal Face Wash', $res->json('html'));
        $this->assertSame(2, session('cart')[$p->id]);
    }

    public function test_non_ajax_add_to_cart_still_redirects_with_flash(): void
    {
        $p = $this->product();

        $res = $this->from(route('shop'))->post(route('cart.add'), ['product_id' => $p->id]);

        $res->assertRedirect(route('shop'))->assertSessionHas('success');
        $this->assertSame(1, session('cart')[$p->id]);
    }

    public function test_ajax_update_and_remove(): void
    {
        $p = $this->product();
        $this->withSession(['cart' => [$p->id => 1]]);

        $this->postJson(route('cart.update'), ['qty' => [$p->id => 3]])
            ->assertOk()->assertJsonPath('count', 3);

        $this->postJson(route('cart.remove', $p->id))
            ->assertOk()->assertJsonPath('count', 0)->assertJsonPath('message', 'Item removed.');
        $this->assertSame([], session('cart'));
    }

    public function test_ajax_add_clamps_to_stock_with_error_message(): void
    {
        $p = $this->product(['stock' => 1]);

        $res = $this->postJson(route('cart.add'), ['product_id' => $p->id, 'qty' => 5]);

        $res->assertOk()
            ->assertJsonPath('ok', false)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('open', true);
        $this->assertStringContainsString('Only 1 of Herbal Face Wash available', $res->json('message'));
    }

    public function test_ajax_add_of_out_of_stock_product_does_not_open_drawer(): void
    {
        $p = $this->product(['stock' => 0]);

        $res = $this->postJson(route('cart.add'), ['product_id' => $p->id]);

        $res->assertOk()->assertJsonPath('ok', false)->assertJsonPath('open', false)->assertJsonPath('count', 0);
    }
}
