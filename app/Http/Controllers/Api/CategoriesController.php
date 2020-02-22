<?php

namespace App\Http\Controllers\Api;

use App\Slug;
use App\Category;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Requests\Categories\StoreCategoryRequest;
use App\Http\Requests\Categories\UpdateCategoryRequest;

class CategoriesController extends Controller
{
    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        return CategoryResource::collection(Category::query()
            ->orderBy('created_at', 'desc')
            ->paginate(50));
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function select()
    {
        return response()->json(Category::query()
            ->orderBy('created_at', 'desc')
            ->get(['id', 'title']));
    }

    /**
     * @param StoreCategoryRequest $request
     * @return CategoryResource
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = new Category;
        $category->slug = Slug::normalize($request->slug);
        $category->title = $request->title;
        $category->content = $request->content;
        $category->seo_title = $request->seo_title;
        $category->seo_description = $request->seo_description;
        $category->seo_keywords = $request->seo_keywords;
        $category->robots_noindex = $request->robots_noindex;
        $category->robots_nofollow = $request->robots_nofollow;
        $category->save();

        return new CategoryResource($category);
    }

    /**
     * @param Category $category
     * @return CategoryResource
     */
    public function show(Category $category)
    {
        return new CategoryResource($category);
    }

    /**
     * @param UpdateCategoryRequest $request
     * @param Category $category
     * @return CategoryResource
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->slug = Slug::normalize($request->slug);
        $category->title = $request->title;
        $category->content = $request->content;
        $category->seo_title = $request->seo_title;
        $category->seo_description = $request->seo_description;
        $category->seo_keywords = $request->seo_keywords;
        $category->robots_noindex = $request->robots_noindex;
        $category->robots_nofollow = $request->robots_nofollow;
        $category->save();

        return new CategoryResource($category);
    }

    /**
     * @param Category $category
     * @throws \Exception
     */
    public function destroy(Category $category)
    {
        $category->delete();
    }
}
