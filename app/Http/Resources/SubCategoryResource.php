<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ID'=>$this->id,
            'Name'=>$this->name,
            'Image'=>$this->image,
            'Related to category its Id is'=>$this->category_id,
            'Related to category Named'=>$this->category->name,
        ];
    }
}
