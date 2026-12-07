<?php

namespace Tests\Feature;

use App\Models\Category;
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
            ->assertSee('Log in or create a Findora account');
    }

    public function test_home_page_hides_login_bar_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('Log in or create a Findora account');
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
        $response->assertSee($product->image_url, escape: false);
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

    public function test_product_page_shows_category_filters(): void
    {
        Category::factory()->create(['name' => 'Bags']);
        Category::factory()->create(['name' => 'Tumblers']);
        Category::factory()->create(['name' => 'Cosmetics']);
        Category::factory()->create(['name' => 'Jackets']);
        Category::factory()->create(['name' => 'Sandals']);

        $response = $this->get(route('product'));

        $response->assertOk();
        $response->assertSee('All Products');
        $response->assertSee('Bags');
        $response->assertSee('Tumblers');
        $response->assertSee('Cosmetics');
        $response->assertSee('Jackets');
        $response->assertSee('Sandals');
    }

    public function test_product_page_can_be_filtered_by_category(): void
    {
        $bags = Category::factory()->create(['name' => 'Bags']);
        $tumblers = Category::factory()->create(['name' => 'Tumblers']);

        $bagProduct = Product::factory()->for($bags)->create(['name' => 'Selected Bag']);
        $tumblerProduct = Product::factory()->for($tumblers)->create(['name' => 'Other Tumbler']);

        $response = $this->get(route('product', ['category' => $bags->id]));

        $response->assertOk();
        $response->assertSee($bagProduct->name);
        $response->assertDontSee($tumblerProduct->name);
    }

    public function test_product_page_only_shows_three_products_per_page(): void
    {
        $products = collect(range(1, 4))->map(
            fn (int $number) => Product::factory()->create(['name' => "Product {$number}"]),
        );

        $response = $this->get(route('product'));

        $response->assertOk();
        $response->assertSee($products[0]->name);
        $response->assertSee($products[1]->name);
        $response->assertSee($products[2]->name);
        $response->assertDontSee($products[3]->name);
        $response->assertSee('page=2', escape: false);
    }

    public function test_product_page_shows_the_remaining_products_on_the_second_page(): void
    {
        $products = collect(range(1, 4))->map(
            fn (int $number) => Product::factory()->create(['name' => "Product {$number}"]),
        );

        $response = $this->get(route('product', ['page' => 2]));

        $response->assertOk();
        $response->assertSee($products[3]->name);
        $response->assertDontSee($products[0]->name);
        $response->assertDontSee($products[1]->name);
        $response->assertDontSee($products[2]->name);
    }

    public function test_product_pagination_preserves_the_category_filter(): void
    {
        $bags = Category::factory()->create(['name' => 'Bags']);
        $tumblers = Category::factory()->create(['name' => 'Tumblers']);

        $bagProducts = collect(range(1, 4))->map(
            fn (int $number) => Product::factory()->for($bags)->create(['name' => "Bag {$number}"]),
        );

        $tumblerProduct = Product::factory()->for($tumblers)->create(['name' => 'Other Tumbler']);

        $response = $this->get(route('product', ['category' => $bags->id, 'page' => 2]));

        $response->assertOk();
        $response->assertSee($bagProducts[3]->name);
        $response->assertDontSee($tumblerProduct->name);
        $response->assertSee('category='.$bags->id, escape: false);
    }

    public function test_product_page_returns_not_found_for_an_unknown_category(): void
    {
        $this->get(route('product', ['category' => 99999]))->assertNotFound();
    }

    public function test_regular_user_can_open_the_public_product_page(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Product For User']);

        $response = $this->actingAs($user)->get(route('product'));

        $response->assertOk();
        $response->assertSee($product->name);
    }

    public function test_admin_cannot_open_the_public_product_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('product'))
            ->assertForbidden();
    }

    public function test_product_link_is_hidden_for_admin_in_navigation(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('product'), escape: false);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('product'), escape: false);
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
