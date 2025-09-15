<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
                            'identity_number', 'identity_copy', 'identity_expired_date','identity_expired_date_writing',
                            'place_issue_ID', 'license_number', 'license_expired_date', 'license_expired_date_writing',
                            'employer', 'phone_number', 'home_phone', 'work_phone', 'email', 'nationality', 'city_of_residence',
                            'birth_date', 'identity_photo', 'building_number', 'street_name', 'neighborhood', 'city',
                            'country', 'postal_code', 'additional_address', 'name',
                            'identity_id', 'identity_class_id', 'identity_type_id', 'discount_list_id',
                            ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function identity(): BelongsTo
    {
        return $this->belongsTo(Identity::class);
    }

    public function identityClass(): BelongsTo
    {
        return $this->belongsTo(IdentityClass::class);
    }

    public function identityType(): BelongsTo
    {
        return $this->belongsTo(IdentityType::class);
    }

    public function discountList(): BelongsTo
    {
        return $this->belongsTo(DiscountList::class);
    }

    public function rents(): HasMany
    {
        return $this->hasMany(VehicleRent::class);
    }

    public function companyRents(): HasMany
    {
        return $this->hasMany(CompanyRent::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function receiptDocs(): HasMany
    {
        return $this->hasMany(ReceiptDoc::class);
    }

    public function exchangeDocs(): HasMany
    {
        return $this->hasMany(ExchangeDoc::class);
    }
}
