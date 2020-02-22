<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Slug;
use App\Category;
use Faker\Generator as Faker;

$factory->define(Category::class, function (Faker $faker) {
    return [
        'slug' => Slug::normalize($faker->slug),
        'title' => $faker->text(50),
        'content' => $faker->text(500),
    ];
});
