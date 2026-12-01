<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Culinary;
use App\Models\Culture;
use App\Models\Destination;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_crud_routes(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.cultures.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.destinations.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.culinary.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.articles.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.events.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_crud_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Kesenian Rakyat',
                'type' => 'culture',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'kesenian-rakyat')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Seni Tari',
                'slug' => 'seni-tari',
                'type' => 'culture',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'seni-tari']);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_crud_culture_with_image_upload(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create(['type' => 'culture']);

        $this->actingAs($admin)
            ->post(route('admin.cultures.store'), [
                'category_id' => $category->id,
                'title' => 'Sintren Cirebon',
                'description' => 'Kesenian tradisional pesisir.',
                'region' => 'Kabupaten Cirebon',
                'status' => 'published',
                'image' => UploadedFile::fake()->image('sintren.jpg'),
            ])
            ->assertRedirect(route('admin.cultures.index'));

        $culture = Culture::where('slug', 'sintren-cirebon')->firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($culture->image));

        $this->actingAs($admin)
            ->put(route('admin.cultures.update', $culture), [
                'category_id' => $category->id,
                'title' => 'Sintren Pesisir',
                'slug' => 'sintren-pesisir',
                'description' => 'Diperbarui.',
                'region' => 'Kota Cirebon',
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.cultures.index'));

        $this->assertDatabaseHas('cultures', ['id' => $culture->id, 'slug' => 'sintren-pesisir', 'status' => 'draft']);

        $this->actingAs($admin)
            ->delete(route('admin.cultures.destroy', $culture))
            ->assertRedirect(route('admin.cultures.index'));

        $this->assertFalse(Storage::disk('public')->exists($culture->image));
        $this->assertDatabaseMissing('cultures', ['id' => $culture->id]);
    }

    public function test_admin_can_crud_destination_culinary_article_and_event(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $destCategory = Category::factory()->create(['type' => 'destination']);
        $culinaryCategory = Category::factory()->create(['type' => 'culinary']);

        $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'category_id' => $destCategory->id,
            'title' => 'Gua Sunyaragi',
            'description' => 'Situs gua karang bersejarah.',
            'status' => 'published',
        ])->assertRedirect(route('admin.destinations.index'));

        $destination = Destination::where('slug', 'gua-sunyaragi')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.destinations.destroy', $destination))->assertRedirect(route('admin.destinations.index'));

        $this->actingAs($admin)->post(route('admin.culinary.store'), [
            'category_id' => $culinaryCategory->id,
            'title' => 'Docang Cirebon',
            'description' => 'Kuliner sarapan khas.',
            'status' => 'published',
        ])->assertRedirect(route('admin.culinary.index'));

        $culinary = Culinary::where('slug', 'docang-cirebon')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.culinary.destroy', $culinary))->assertRedirect(route('admin.culinary.index'));

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Festival Topeng',
            'content' => 'Isi berita lengkap.',
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('slug', 'festival-topeng')->firstOrFail();
        $this->assertNotNull($article->published_at);
        $this->actingAs($admin)->delete(route('admin.articles.destroy', $article))->assertRedirect(route('admin.articles.index'));

        $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Kirab Budaya',
            'description' => 'Kirab tahunan.',
            'event_date' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'status' => 'published',
        ])->assertRedirect(route('admin.events.index'));

        $event = Event::where('slug', 'kirab-budaya')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));
    }
}
