<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'geoname_id' => $this->resource->geoname_id,
            'name' => $this->resource->name,
            'country_id' => $this->resource->country_id,
        ];
    }
}
