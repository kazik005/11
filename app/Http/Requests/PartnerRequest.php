<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class PartnerRequest
 * @package App\Http\Requests
 * @property-read string $name
 * @property-read string $image
 * @property-read float $rate
 * @property-read null|int $min
 * @property-read null|int $max
 * @property-read null|int $min_age
 * @property-read null|int $max_age
 * @property-read null|int $min_term
 * @property-read null|int $max_term
 * @property-read string $link
 */
class PartnerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string',
            'image' => 'required|string',
            'rate' => 'required|numeric|between:0.00,99.99',
            'min' => 'nullable|integer|min:0',
            'max' => 'nullable|integer|min:0',
            'min_age' => 'nullable|integer|min:0',
            'max_age' => 'nullable|integer|min:0',
            'link' => 'required|string',
            'min_term' => 'nullable|integer|min:0',
            'max_term' => 'nullable|integer|min:0',
        ];
    }
}
