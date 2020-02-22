<?php

namespace App\Http\Controllers;

use App\Faq;
use App\Page;
use App\Slug;
use App\Post;
use App\Review;
use Carbon\Carbon;
use Jenssegers\Date\Date;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    protected function setLang($lang)
    {
        if (in_array($lang, ['ru', 'en'])) {
            session()->put('lang', $lang);
            app()->setLocale($lang);
            Carbon::setLocale($lang);
            Date::setLocale($lang);
        }
    }

    public function redirect()
    {
        return redirect('/' . app()->getLocale() . '/' . request()->path());
    }

    public function showPost($lang, $slug)
    {
        $this->setLang($lang);

        $post = Slug::query()
            ->where('slug', '/' . $slug)
            ->where('lang', $lang)
            ->where('sluggable_type', Post::class)
            ->firstOrFail()
            ->sluggable;

        return view('front.post', [
            'lang' => $lang,
            'post' => $post,
            'similar' => Post::query()
                ->where('id', '!=', $post->id)
                ->where('lang', $lang)
                ->inRandomOrder()
                ->limit(3)
                ->get(),
        ]);
    }

    public function showPage($lang, $slug)
    {
        $this->setLang($lang);

        $page = Slug::query()
            ->where('slug', '/' . $slug)
            ->where('lang', $lang)
            ->where('sluggable_type', Page::class)
            ->firstOrFail()
            ->sluggable;

        return view('front.page', [
            'lang' => $lang,
            'page' => $page,
        ]);
    }

    public function index($lang)
    {
        $this->setLang($lang);
        return view('front.index', [
            'lang' => $lang,
            'page' => Slug::query()
                ->where('slug', '/')
                ->where('lang', $lang)
                ->firstOrFail()
                ->sluggable,
            'reviews' => Review::query()
                ->where('lang', $lang)
                ->where('is_active', true)
                ->inRandomOrder()
                ->limit(7)
                ->get(),
            'posts' => Post::query()
                ->where('lang', $lang)
                ->inRandomOrder()
                ->limit(3)
                ->get(),
            'faq' => Faq::query()
                ->where('lang', $lang)
                ->orderBy('id', 'asc')
                ->get(),
        ]);
    }

    public function blog($lang)
    {
        $this->setLang($lang);
        return view('front.blog', [
            'lang' => $lang,
            'page' => Slug::query()
                ->where('slug', '/blog')
                ->where('lang', $lang)
                ->firstOrFail()
                ->sluggable,
            'posts' => Post::query()
                ->where('lang', $lang)
                ->orderBy('created_at', 'desc')
                ->paginate(9),
        ]);
    }
}
