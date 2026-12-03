<?php

namespace Tests\Feature;

use App\Support\Industries;
use Tests\TestCase;

class IndustryPagesTest extends TestCase
{
    public function test_every_industry_page_renders_its_own_copy(): void
    {
        foreach (Industries::all() as $slug => $industry) {
            $this->get("/industries/{$slug}")
                ->assertOk()
                ->assertSeeText($industry['accent'])
                ->assertSee(route('industries.show', $slug), false);
        }
    }

    public function test_an_unknown_industry_is_not_found(): void
    {
        $this->get('/industries/not-a-real-industry')->assertNotFound();
    }

    public function test_the_sitemap_lists_every_industry(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        foreach (array_keys(Industries::all()) as $slug) {
            $response->assertSee(url("/industries/{$slug}"), false);
        }
    }
}
