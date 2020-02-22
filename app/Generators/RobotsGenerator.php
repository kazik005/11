<?php

namespace App\Generators;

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

    public static function generate()
    {
        static::append('User-agent: *');
        static::append('Disallow: /admin');
        static::append('Disallow: /assets');

        if (SitemapGenerator::exists()) {
            static::append('Sitemap: ' . SitemapGenerator::url());
        }

        static::write();
    }
}
