<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_page_is_served_from_the_root_url(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('WELCOME TO FINDORA');
    }

    public function test_old_home_url_redirects_to_the_root_url(): void
    {
        $this->get('/home')->assertRedirect('/');
    }

    public function test_home_page_shows_login_bar_for_guests(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Login atau daftar akun Findora');
    }

    public function test_home_page_hides_login_bar_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('Login atau daftar akun Findora');
    }

    public function test_product_page_lists_products_with_their_category(): void
    {
        $product = Product::factory()->create([
            'name' => 'Arsenal Varsity Jacket',
            'image' => 'jaketarsenal-cutout.webp',
            'description' => 'A maroon wool varsity jacket from Arsenal.',
        ]);

        $response = $this->get(route('product'));

        $response->assertOk();
        $response->assertSee('FINDORA COLLECTION');
        $response->assertSee($product->name);
        $response->assertSee($product->category->name);
        $response->assertSee($product->description);
        $response->assertSee(asset('mydesign/images/'.$product->image), escape: false);
    }

    public function test_product_page_has_whatsapp_order_link(): void
    {
        $product = Product::factory()->create([
            'name' => 'BrüMate Era Tumbler',
        ]);

        $response = $this->get(route('product'));

        $response->assertOk();
        $response->assertSee($product->whatsappLink(), escape: false);
    }

    public function test_testimonial_page_lists_testimonials(): void
    {
        $testimonial = Testimonial::factory()->create([
            'name' => 'John Doe',
            'testimonial' => 'This product exceeded my expectations.',
        ]);

        $response = $this->get(route('testimoni'));

        $response->assertOk();
        $response->assertSee('WHAT THEY SAY');
        $response->assertSee($testimonial->name);
        $response->assertSee($testimonial->testimonial);
    }

    public function test_testimonial_page_shows_empty_message_when_there_are_no_testimonials(): void
    {
        $response = $this->get(route('testimoni'));

        $response->assertOk();
        $response->assertSee('Customer stories are coming soon.');
    }

    public function test_navigation_marks_the_current_page_as_active(): void
    {
        $this->get(route('testimoni'))
            ->assertOk()
            ->assertSee('class="active"', escape: false);
    }
}
