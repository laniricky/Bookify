<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'description',
        'status',
        'profile_photo_path',
        'banner_path',
        'social_links',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];

    /**
     * Get the user that owns the seller profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the books for the seller.
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Get the order items for the seller.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
