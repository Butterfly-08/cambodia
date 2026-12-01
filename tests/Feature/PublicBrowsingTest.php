<?php

namespace Tests\Feature;

use App\Enums\CampaignStatus;
use App\Enums\TempleStatus;
use App\Models\Campaign;
use App\Models\DonationCategory;
use App\Models\Temple;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicBrowsingTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_browse_blog_posts_and_open_an_article(): void
    {
        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Stories of seva and heritage')
            ->assertSee('A simple guide to giving with confidence')
            ->assertSee(route('blog.show', 'giving-with-confidence'), false);

        $this->get(route('blog.show', 'giving-with-confidence'))
            ->assertOk()
            ->assertSee('Clear information and careful record-keeping')
            ->assertSee('Back to the blog');
    }

    public function test_unknown_blog_article_returns_not_found(): void
    {
        $this->get(route('blog.show', 'missing-article'))->assertNotFound();
    }

    public function test_homepage_offers_temple_exploration_without_a_3d_tour_button(): void
    {
        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('Explore Temples')
            ->assertSee('videos/gemini-generated-video.mp4')
            ->assertSee('autoplay muted loop playsinline preload="metadata"', false)
            ->assertDontSee('Explore Brihadeeswarar 3D Tour')
            ->assertDontSee('How Your Contribution Is Handled');

        $this->assertDoesNotMatchRegularExpression('/<video\b[^>]*\scontrols(?:\s|=|>)/s', $response->getContent());
        $this->assertSame(2, substr_count($response->getContent(), 'videos/gemini-generated-video.mp4'));

        preg_match_all('/<nav\b[^>]*>(.*?)<\/nav>/s', $response->getContent(), $navigationMenus);
        $this->assertNotEmpty($navigationMenus[1]);
        foreach ($navigationMenus[1] as $menu) {
            $this->assertStringNotContainsString('href="' . route('temples.index') . '"', $menu);
        }
    }

    public function test_visitor_can_browse_published_temples_and_filter_by_search_and_state(): void
    {
        $published = Temple::factory()->create([
            'name' => 'Meenakshi Heritage Shrine',
            'state' => 'Tamil Nadu',
            'district' => 'Madurai',
            'status' => TempleStatus::Published,
        ]);

        $draft = Temple::factory()->draft()->create([
            'name' => 'Hidden Draft Shrine',
        ]);

        $response = $this->get(route('temples.index', ['q' => 'Meenakshi', 'state' => 'Tamil Nadu']));
        $response->assertOk();
        $response->assertSee('Meenakshi Heritage Shrine');
        $response->assertDontSee('Hidden Draft Shrine');

        $this->get(route('temples.show', $published->slug))->assertOk();
        $this->get(route('temples.show', $draft->slug))->assertNotFound();
    }

    public function test_visitor_can_view_open_campaign_but_not_archived_campaign(): void
    {
        $category = DonationCategory::factory()->create();
        $open = Campaign::factory()->create([
            'category_id' => $category->id,
            'status' => CampaignStatus::Open,
            'title' => 'Open Annadanam Seva',
        ]);

        $archived = Campaign::factory()->create([
            'category_id' => $category->id,
            'status' => CampaignStatus::Archived,
            'title' => 'Archived Seva',
        ]);

        $this->get(route('campaigns.index'))->assertOk()->assertSee('Open Annadanam Seva')->assertDontSee('Archived Seva');
        $this->get(route('campaigns.show', $open->slug))->assertOk();
        $this->get(route('campaigns.show', $archived->slug))->assertNotFound();
    }
}

