<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    // ------------------------------------------------------------------ access

    public function test_admin_is_gated_behind_login(): void
    {
        $this->get('/admin')->assertRedirect();
        $this->get('/admin/login')->assertOk();
    }

    public function test_every_role_can_sign_in_to_the_panel(): void
    {
        foreach (UserRole::cases() as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->get('/admin')->assertOk();
        }
    }

    public function test_a_new_user_defaults_to_the_least_privileged_role(): void
    {
        // The column is NOT NULL with a 'viewer' default, so a row can never
        // exist without a role, and never silently gains privilege.
        $user = User::create([
            'name' => 'No Role Given',
            'email' => 'norole@example.com',
            'password' => 'secret-password',
        ]);

        $this->assertSame(UserRole::Viewer, $user->fresh()->role);
        $this->assertFalse($user->canManageContent());
        $this->assertFalse($user->canManageUsers());
    }

    public function test_admin_can_open_every_panel_page(): void
    {
        $admin = User::factory()->admin()->create();

        $pages = [
            '/admin',
            '/admin/hero-slides',
            '/admin/hero-slides/create',
            '/admin/products',
            '/admin/products/create',
            '/admin/categories',
            '/admin/contact-messages',
            '/admin/site-content',
            '/admin/users',
            '/admin/users/create',
        ];

        foreach ($pages as $page) {
            $this->actingAs($admin)->get($page)->assertOk();
        }
    }

    // ------------------------------------------------------------------- roles

    public function test_only_admins_can_manage_users(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/admin/users')->assertOk();
        $this->actingAs(User::factory()->editor()->create())->get('/admin/users')->assertForbidden();
        $this->actingAs(User::factory()->viewer()->create())->get('/admin/users')->assertForbidden();
    }

    public function test_editors_can_reach_content_screens(): void
    {
        $editor = User::factory()->editor()->create();

        foreach (['/admin/hero-slides', '/admin/products/create', '/admin/site-content'] as $page) {
            $this->actingAs($editor)->get($page)->assertOk();
        }
    }

    public function test_viewers_cannot_reach_create_screens(): void
    {
        $viewer = User::factory()->viewer()->create();

        $this->actingAs($viewer)->get('/admin/hero-slides')->assertOk();
        $this->actingAs($viewer)->get('/admin/hero-slides/create')->assertForbidden();
        $this->actingAs($viewer)->get('/admin/products/create')->assertForbidden();
    }

    // ---------------------------------------------------------------- policies

    public function test_content_policies_follow_the_role_matrix(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $viewer = User::factory()->viewer()->create();

        $category = Category::first();
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Policy Test',
            'slug' => 'policy-test',
        ]);
        $slide = HeroSlide::first();
        $message = ContactMessage::create([
            'name' => 'A', 'email' => 'a@example.com', 'message' => 'Hello there friend',
        ]);

        foreach ([$admin, $editor] as $canEdit) {
            $this->assertTrue($canEdit->can('update', $product), 'update product');
            $this->assertTrue($canEdit->can('delete', $product), 'delete product');
            $this->assertTrue($canEdit->can('update', $slide), 'update slide');
            $this->assertTrue($canEdit->can('update', $category), 'update category');
            $this->assertTrue($canEdit->can('delete', $message), 'delete message');
        }

        $this->assertTrue($viewer->can('view', $product));
        $this->assertFalse($viewer->can('update', $product));
        $this->assertFalse($viewer->can('delete', $product));
        $this->assertFalse($viewer->can('update', $slide));
        $this->assertFalse($viewer->can('update', $category));
        $this->assertFalse($viewer->can('delete', $message));
    }

    public function test_categories_can_never_be_created_or_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::first();

        $this->assertFalse($admin->can('create', Category::class));
        $this->assertFalse($admin->can('delete', $category));
        $this->actingAs($admin)->get('/admin/categories/create')->assertNotFound();
    }

    public function test_an_admin_cannot_delete_their_own_account(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->admin()->create();

        $this->assertFalse($admin->can('delete', $admin));
        $this->assertTrue($admin->can('delete', $other));
    }

    public function test_viewers_cannot_save_site_content(): void
    {
        $viewer = User::factory()->viewer()->create();

        $this->actingAs($viewer);

        $this->assertFalse(\App\Filament\Pages\SiteContent::userCanEdit());
    }
}
