<?php

namespace App\Generators;

use App\Page;
use App\Post;

class RobotsGenerator extends AbstractGenerator
{
    protected static $lines = [];

    protected static function append($line)
    {
        static::$lines[] = $line;
    }

    public static function name()
    {
        return 'robots.txt';
    }

    protected static function write()
    {
        @file_put_contents(static::path(), implode("\n", static::$lines));
        static::$lines = [];
    }

    public static function disallowPages()
    {
        return Page::query()
            ->where('robots_noindex', true)
            ->where('robots_nofollow', true)
            ->get();
    }

    public static function disallowPosts()
    {
        return Post::query()
            ->where('robots_noindex', true)
            ->where('robots_nofollow', true)
            ->get();
    }

    public static function generate()
    {
        static::append('User-agent: *');
        static::append('Disallow: /admin');
        static::append('Disallow: /assets');

        foreach(static::disallowPages() as $page) {
            static::append('Disallow: ' . $page->slug);
        }

        foreach(static::disallowPosts() as $post) {
            static::append('Disallow: /blog' . $post->slug);
        }

        if (SitemapGenerator::exists()) {
            static::append('Sitemap: ' . SitemapGenerator::url());
        }

        static::write();
    }
}
