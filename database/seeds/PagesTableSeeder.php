<?php

use App\Lang;
use App\Slug;
use App\Page;
use Illuminate\Database\Seeder;

class PagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->page('Главная страница', '/', false, \App\Http\PageRenderers\HomeRenderer::class);
        $this->page('Блог', '/blog', false, \App\Http\PageRenderers\BlogRenderer::class);
        $this->page('Кредитные организации', '/partners', true, \App\Http\PageRenderers\PartnersRenderer::class);
        $this->page('FAQ', '/faq', true, \App\Http\PageRenderers\FaqRenderer::class);
        $this->page('Отзывы', '/reviews', true, \App\Http\PageRenderers\ReviewsRenderer::class);
        $this->page('О нас', '/about');
    }

    /**
     * @param string $title
     * @param string $slug
     * @param bool [$hasContent]
     * @param string [$renderer]
     */
    protected function page($title, $slug, $hasContent = true, $renderer = null)
    {
        $page = new Page;
        $page->title = $title;
        $page->seo_title = $title;
        $page->is_system = true;
        $page->is_contentable = $hasContent;
        $page->slug = $slug;
        if ($renderer !== null) {
            $page->renderer = $renderer;
        }
        $page->save();
    }
}
