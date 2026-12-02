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
            'name' => 'Produk Ilegal',
            'description' => 'Tidak boleh dibuat.',
            'image' => UploadedFile::fake()->image('produk.webp'),
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('products', ['name' => 'Produk Ilegal']);
    }

    public function test_regular_user_cannot_update_a_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['description' => 'Deskripsi lama']);

        $response = $this->actingAs($user)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'description' => 'Deskripsi baru',
        ]);

        $response->assertForbidden();
        $this->assertSame('Deskripsi lama', $product->fresh()->description);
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
        $product = Product::factory()->create(['name' => 'Produk Pilihan']);

        $response = $this->actingAs($admin)->get(route('admin.products.index'));

        $response->assertOk();
        $response->assertSee('Kelola');
        $response->assertSee($product->name);
        $response->assertSee($product->category->name);
    }

    public function test_admin_can_see_the_create_product_form(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Tas']);

        $response = $this->actingAs($admin)->get(route('admin.products.create'));

        $response->assertOk();
        $response->assertSee('Tambah');
        $response->assertSee('Tas');
    }

    public function test_admin_can_see_the_edit_product_form(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'name' => 'Produk Diedit',
            'description' => 'Deskripsi yang bisa diubah.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.products.edit', $product));

        $response->assertOk();
        $response->assertSee('Produk Diedit');
        $response->assertSee('Deskripsi yang bisa diubah.');
        $response->assertSee('Simpan Perubahan');
    }

    public function test_admin_can_create_a_product_with_an_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Cosmetic']);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Produk Baru',
            'description' => 'Deskripsi produk baru.',
            'image' => UploadedFile::fake()->image('produk-baru.webp', 800, 800),
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Produk Baru')->firstOrFail();

        $this->assertSame($category->id, $product->category_id);
        $this->assertSame('Deskripsi produk baru.', $product->description);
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
                'name' => 'Produk Tanpa Gambar',
                'description' => 'Deskripsi produk.',
            ]);

        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('products', ['name' => 'Produk Tanpa Gambar']);
    }

    public function test_admin_can_update_product_image_and_description(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'image' => 'products/gambar-lama.webp',
            'description' => 'Deskripsi lama.',
        ]);
        Storage::disk('public')->put('products/gambar-lama.webp', 'gambar lama');

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'description' => 'Deskripsi yang sudah diperbarui.',
            'image' => UploadedFile::fake()->image('gambar-baru.webp', 800, 800),
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('Deskripsi yang sudah diperbarui.', $product->description);
        $this->assertNotSame('products/gambar-lama.webp', $product->image);
        Storage::disk('public')->assertExists($product->image);
        Storage::disk('public')->assertMissing('products/gambar-lama.webp');
    }

    public function test_admin_can_update_a_product_without_changing_its_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'image' => 'products/gambar-tetap.webp',
            'description' => 'Deskripsi lama.',
        ]);
        Storage::disk('public')->put('products/gambar-tetap.webp', 'gambar tetap');

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => 'Nama Baru',
            'description' => 'Deskripsi baru.',
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('Nama Baru', $product->name);
        $this->assertSame('Deskripsi baru.', $product->description);
        $this->assertSame('products/gambar-tetap.webp', $product->image);
        Storage::disk('public')->assertExists('products/gambar-tetap.webp');
    }

    public function test_admin_can_delete_a_product_and_its_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['image' => 'products/hapus-saya.webp']);
        Storage::disk('public')->put('products/hapus-saya.webp', 'gambar');

        $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing('products/hapus-saya.webp');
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
