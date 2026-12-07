<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_product_management(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_open_product_management(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_regular_user_cannot_create_a_product(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Illegal Product',
            'description' => 'This should not be created.',
            'image' => UploadedFile::fake()->image('product.webp'),
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('products', ['name' => 'Illegal Product']);
    }

    public function test_regular_user_cannot_update_a_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['description' => 'Old description']);

        $response = $this->actingAs($user)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'description' => 'New description',
        ]);

        $response->assertForbidden();
        $this->assertSame('Old description', $product->fresh()->description);
    }

    public function test_regular_user_cannot_delete_a_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->delete(route('admin.products.destroy', $product));

        $response->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_admin_can_see_the_product_management_page(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Selected Product']);

        $response = $this->actingAs($admin)->get(route('admin.products.index'));

        $response->assertOk();
        $response->assertSee('Manage');
        $response->assertSee($product->name);
        $response->assertSee($product->category->name);
    }

    public function test_admin_can_see_the_create_product_form(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Bags']);

        $response = $this->actingAs($admin)->get(route('admin.products.create'));

        $response->assertOk();
        $response->assertSee('Add');
        $response->assertSee('Bags');
    }

    public function test_admin_can_see_the_edit_product_form(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'name' => 'Edited Product',
            'description' => 'A description that can be changed.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.products.edit', $product));

        $response->assertOk();
        $response->assertSee('Edited Product');
        $response->assertSee('A description that can be changed.');
        $response->assertSee('Save Changes');
    }

    public function test_admin_can_create_a_product_with_an_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Cosmetics']);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'New Product',
            'description' => 'A brand new product description.',
            'image' => UploadedFile::fake()->image('new-product.webp', 800, 800),
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'New Product')->firstOrFail();

        $this->assertSame($category->id, $product->category_id);
        $this->assertSame('A brand new product description.', $product->description);
        $this->assertStringStartsWith('products/', $product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_image_is_required_when_creating(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Product Without Image',
                'description' => 'Product description.',
            ]);

        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('products', ['name' => 'Product Without Image']);
    }

    public function test_admin_can_update_product_image_and_description(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'image' => 'products/old-image.webp',
            'description' => 'Old description.',
        ]);
        Storage::disk('public')->put('products/old-image.webp', 'old image');

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'description' => 'Updated description.',
            'image' => UploadedFile::fake()->image('new-image.webp', 800, 800),
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('Updated description.', $product->description);
        $this->assertNotSame('products/old-image.webp', $product->image);
        Storage::disk('public')->assertExists($product->image);
        Storage::disk('public')->assertMissing('products/old-image.webp');
    }

    public function test_admin_can_update_a_product_without_changing_its_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'image' => 'products/unchanged-image.webp',
            'description' => 'Old description.',
        ]);
        Storage::disk('public')->put('products/unchanged-image.webp', 'unchanged image');

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => 'New Name',
            'description' => 'New description.',
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('New Name', $product->name);
        $this->assertSame('New description.', $product->description);
        $this->assertSame('products/unchanged-image.webp', $product->image);
        Storage::disk('public')->assertExists('products/unchanged-image.webp');
    }

    public function test_admin_can_delete_a_product_and_its_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['image' => 'products/delete-me.webp']);
        Storage::disk('public')->put('products/delete-me.webp', 'image');

        $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing('products/delete-me.webp');
    }

    public function test_only_admin_sees_the_product_management_link(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('admin.products.index'), escape: false);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('admin.products.index'), escape: false);
    }
}
