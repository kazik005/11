<?php

namespace App\Http\Requests\Categories;

use App\Rules\SlugSchemeRule;
use App\Rules\SlugUniqueRule;

class UpdateCategoryRequest extends StoreCategoryRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $parentRules = parent::rules();

        $parentRules['slug'] = ['required', 'string', new SlugSchemeRule(), new SlugUniqueRule('categories', 'slug', $this->route('category')->id)];

        return $parentRules;
    }
}
