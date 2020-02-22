<?php

use App\Faq;
use App\Page;
use App\Post;
use App\Review;
use App\Category;
use Illuminate\Database\Seeder;

class DummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(Post::class, 30)->create();
        factory(Faq::class, 10)->create();
        factory(Review::class, 10)->create();
        factory(Category::class, 10)->create();
    }
}
