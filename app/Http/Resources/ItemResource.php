<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'Plot Number'=>$this->plot_number,
            'Scheme'=>$this->scheme,
            'Area'=>$this->area,
            'Longs'=>$this->longs,
            'Price'=>$this->price,
            'Less Price'=>$this->less_price,
            'Street'=>$this->street,
            'Interface'=>$this->interface,
            'Location'=>$this->location,
            'Phone Number'=>$this->phone_number,
            'Notes'=>$this->notes,
            'Status'=>$this->status,
            'User Name'=>$this->user_name,
            'image'=>ImageResource::collection($this->images),

        ];
    }
}
