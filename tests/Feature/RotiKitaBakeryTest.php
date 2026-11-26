<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RotiKitaBakeryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_are_accessible_and_display_seeded_products(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Roti Hangat')->assertSee('Roti Coklat');
        $this->get('/produk')->assertStatus(200)->assertSee('Croissant');
        $this->get('/produk/roti-coklat')->assertStatus(200)->assertSee('Roti Coklat')->assertSee('Rp8.000');
        $this->get('/tentang')->assertStatus(200)->assertSee('Dibuat dengan Cinta, Disajikan Hangat');
        $this->get('/kontak')->assertStatus(200)->assertSee('Jl. Roti Indah No. 123');
    }

    public function test_category_and_product_eloquent_relationship(): void
    {
        $category = Category::where('slug', 'roti')->firstOrFail();
        $this->assertTrue($category->products()->exists());

        $product = Product::where('slug', 'roti-coklat')->firstOrFail();
        $this->assertEquals('Roti', $product->category->name);
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/products')->assertRedirect(route('admin.login'));
        $this->get('/admin/categories')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@rotikitabakery.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'admin@rotikitabakery.id',
            'password' => 'rotikita123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->get('/admin/dashboard')->assertStatus(200)->assertSee('Dashboard RotiKita Bakery');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_can_crud_product_with_image_upload_and_validation(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@rotikitabakery.id')->firstOrFail();
        $category = Category::where('slug', 'pastry')->firstOrFail();

        // Validation failure check
        $this->actingAs($admin)->post('/admin/products', [
            'name' => '',
            'price' => -500,
        ])->assertSessionHasErrors(['name', 'category_id', 'price', 'description']);

        // Create product with uploaded image (valid 1x1 PNG without requiring GD extension)
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $file = UploadedFile::fake()->createWithContent('brioche.png', $pngBytes);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Brioche Mentega',
            'category_id' => $category->id,
            'price' => 15000,
            'badge' => 'Fresh Today',
            'description' => 'Brioche lembut dengan mentega murni yang dipanggang setiap pagi.',
            'image' => $file,
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'brioche-mentega')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);

        $oldImage = $product->image;

        // Update product with new image
        $newFile = UploadedFile::fake()->createWithContent('brioche-new.png', $pngBytes);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Brioche Mentega Spesial',
            'category_id' => $category->id,
            'price' => 16500,
            'badge' => 'Best Seller',
            'description' => 'Brioche spesial lembut dengan aroma mentega pilihan.',
            'image' => $newFile,
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertEquals('Brioche Mentega Spesial', $product->name);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image);

        // Delete product and ensure image is removed
        $currentImage = $product->image;
        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($currentImage);
    }

    public function test_admin_cannot_delete_category_with_products_and_can_delete_empty_category(): void
    {
        $admin = User::where('email', 'admin@rotikitabakery.id')->firstOrFail();
        $usedCategory = Category::where('slug', 'roti')->firstOrFail();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $usedCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $usedCategory->id]);

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Kue Kering',
            'description' => 'Aneka kue kering renyah.',
        ])->assertRedirect(route('admin.categories.index'));

        $emptyCategory = Category::where('slug', 'kue-kering')->firstOrFail();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $emptyCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $emptyCategory->id]);
    }
}
