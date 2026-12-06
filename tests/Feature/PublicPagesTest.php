<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Culinary;
use App\Models\Culture;
use App\Models\Destination;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_published_destinations_and_events(): void
    {
        $category = Category::factory()->create(['name' => 'Wisata Sejarah', 'type' => 'destination']);

        $publishedDestination = Destination::factory()->create([
            'category_id' => $category->id,
            'title' => 'Keraton Kasepuhan',
            'status' => 'published',
        ]);
        $draftDestination = Destination::factory()->create([
            'category_id' => $category->id,
            'title' => 'Destinasi Draft',
            'status' => 'draft',
        ]);

        $publishedEvent = Event::factory()->create([
            'title' => 'Festival Cirebon',
            'status' => 'published',
        ]);
        $draftEvent = Event::factory()->create([
            'title' => 'Event Draft',
            'status' => 'draft',
        ]);

        $response = $this->get(route('public.home'));

        $response->assertOk();
        $response->assertSee($publishedDestination->title);
        $response->assertDontSee($draftDestination->title);
        $response->assertSee($publishedEvent->title);
        $response->assertDontSee($draftEvent->title);
    }

    public function test_cultures_index_and_show_render_published_records_and_filter(): void
    {
        $artCategory = Category::factory()->create(['name' => 'Kesenian', 'slug' => 'kesenian', 'type' => 'culture']);
        $historyCategory = Category::factory()->create(['name' => 'Sejarah', 'slug' => 'sejarah', 'type' => 'culture']);

        $batik = Culture::factory()->create([
            'category_id' => $artCategory->id,
            'title' => 'Batik Mega Mendung',
            'slug' => 'batik-mega-mendung',
            'region' => 'Kota Cirebon',
            'status' => 'published',
        ]);
        $keraton = Culture::factory()->create([
            'category_id' => $historyCategory->id,
            'title' => 'Keraton Kanoman',
            'slug' => 'keraton-kanoman',
            'region' => 'Kabupaten Cirebon',
            'status' => 'published',
        ]);
        $draft = Culture::factory()->create([
            'category_id' => $artCategory->id,
            'title' => 'Budaya Draft',
            'slug' => 'budaya-draft',
            'status' => 'draft',
        ]);

        $this->get(route('public.cultures.index'))
            ->assertOk()
            ->assertSee($batik->title)
            ->assertSee($keraton->title)
            ->assertDontSee($draft->title);

        $this->get(route('public.cultures.index', ['category' => 'kesenian', 'search' => 'Batik']))
            ->assertOk()
            ->assertSee($batik->title)
            ->assertDontSee($keraton->title);

        $this->get(route('public.cultures.show', $batik->slug))
            ->assertOk()
            ->assertSee($batik->title);

        $this->get(route('public.cultures.show', $draft->slug))
            ->assertNotFound();
    }

    public function test_destinations_index_and_show_render_published_records(): void
    {
        $category = Category::factory()->create(['name' => 'Wisata Religi', 'slug' => 'wisata-religi', 'type' => 'destination']);

        $published = Destination::factory()->create([
            'category_id' => $category->id,
            'title' => 'Masjid Agung Sang Cipta Rasa',
            'slug' => 'masjid-agung-sang-cipta-rasa',
            'status' => 'published',
        ]);
        $draft = Destination::factory()->create([
            'category_id' => $category->id,
            'title' => 'Destinasi Tersembunyi',
            'slug' => 'destinasi-tersembunyi',
            'status' => 'draft',
        ]);

        $this->get(route('public.destinations.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get(route('public.destinations.show', $published->slug))
            ->assertOk()
            ->assertSee($published->title);

        $this->get(route('public.destinations.show', $draft->slug))
            ->assertNotFound();
    }

    public function test_culinary_index_renders_published_records(): void
    {
        $category = Category::factory()->create(['name' => 'Kuliner Khas', 'slug' => 'kuliner-khas', 'type' => 'culinary']);

        $published = Culinary::factory()->create([
            'category_id' => $category->id,
            'title' => 'Empal Gentong',
            'status' => 'published',
        ]);
        $draft = Culinary::factory()->create([
            'category_id' => $category->id,
            'title' => 'Kuliner Draft',
            'status' => 'draft',
        ]);

        $this->get(route('public.culinary.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
    }

    public function test_articles_index_agenda_and_show_render_published_records(): void
    {
        $publishedArticle = Article::factory()->create([
            'title' => 'Merawat Cerita Lokal',
            'slug' => 'merawat-cerita-lokal',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $draftArticle = Article::factory()->create([
            'title' => 'Artikel Draft',
            'slug' => 'artikel-draft',
            'status' => 'draft',
        ]);

        $publishedEvent = Event::factory()->create([
            'title' => 'Pesta Laut Nadran',
            'status' => 'published',
        ]);
        $draftEvent = Event::factory()->create([
            'title' => 'Agenda Draft',
            'status' => 'draft',
        ]);

        $this->get(route('public.articles.index'))
            ->assertOk()
            ->assertSee($publishedArticle->title)
            ->assertDontSee($draftArticle->title);

        $this->get(route('public.articles.show', $publishedArticle->slug))
            ->assertOk()
            ->assertSee($publishedArticle->title);

        $this->get(route('public.articles.show', $draftArticle->slug))
            ->assertNotFound();

        $this->get(route('public.articles.agenda'))
            ->assertOk()
            ->assertSee($publishedEvent->title)
            ->assertDontSee($draftEvent->title);
    }

    public function test_public_article_search_matches_title_and_content(): void
    {
        $titleMatch = Article::factory()->create([
            'title' => 'Cerita Lokal Cirebon',
            'content' => 'Kabar budaya terbaru dari Cirebon.',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $contentMatch = Article::factory()->create([
            'title' => 'Kabar Budaya',
            'content' => 'Cerita lokal tentang tradisi pesisir Cirebon.',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('public.articles.index', ['search' => 'cerita lokal']))
            ->assertOk()
            ->assertSee($titleMatch->title)
            ->assertSee($contentMatch->title);
    }

    public function test_agenda_search_shows_matching_news_tab(): void
    {
        $article = Article::factory()->create([
            'title' => 'Cerita Lokal Cirebon',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Event::factory()->create([
            'title' => 'Pesta Laut Nadran',
            'status' => 'published',
        ]);

        $this->get(route('public.articles.agenda', ['search' => 'cerita lokal']))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee('id="section-berita" class="mt-14 ', false)
            ->assertDontSee('id="section-berita" class="mt-14 hidden', false);
    }
}
