<?php

namespace Tests\Feature;

use App\Support\Articles;
use Tests\TestCase;

class ArticlePagesTest extends TestCase
{
    public function test_the_index_links_to_every_article(): void
    {
        $response = $this->get('/articles')->assertOk();

        foreach (Articles::all() as $slug => $article) {
            $response->assertSeeText($article['title'])
                ->assertSee(route('articles.show', $slug), false);
        }
    }

    public function test_every_article_renders_its_body(): void
    {
        foreach (Articles::all() as $slug => $article) {
            $this->get("/articles/{$slug}")
                ->assertOk()
                ->assertSeeText($article['title'])
                ->assertSee('lp-article__lead', false);
        }
    }

    public function test_an_unknown_article_is_not_found(): void
    {
        $this->get('/articles/not-a-real-article')->assertNotFound();
    }

    public function test_the_sitemap_lists_every_article(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();
        $response->assertSee(url('/articles'), false);

        foreach (array_keys(Articles::all()) as $slug) {
            $response->assertSee(url("/articles/{$slug}"), false);
        }
    }
}
