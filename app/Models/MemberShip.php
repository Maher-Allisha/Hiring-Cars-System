<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberShip extends Model
{
    use HasFactory;

    protected $fillable=['membership_name', 'income_from_rent', 'additional_km', 'extra_hours', 'discount_list_id'];

    public function discountList(): BelongsTo
    {
        return $this->belongsTo(DiscountList::class);
    }
}
