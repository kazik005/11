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
        $this->page('Главная страница', '/', false);
        $this->page('Блог', '/blog', false);
        $this->page('О нас', '/about');
        $this->page('Правила', '/terms');
        $this->page('Приватность', '/privacy');
        $this->page('Поддержка', '/support');
    }

    /**
     * @param string $title
     * @param string $slugString
     * @param bool [$isContentable]
     */
    protected function page($title, $slug, $isContentable = true)
    {
        $page = new Page;
        $page->title = $title;
        $page->is_system = true;
        $page->is_contentable = $isContentable;
        $page->slug = $slug;
        $page->save();
    }
}
