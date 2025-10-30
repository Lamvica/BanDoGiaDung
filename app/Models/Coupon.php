<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'description', 'type', 'value', 'min_order_total', 'max_uses', 'max_uses_per_user',
        'starts_at', 'ends_at', 'is_active', 'created_by',
        'included_category_ids', 'included_product_ids', 'included_user_groups',
        'times_used'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'included_category_ids' => 'array',
        'included_product_ids' => 'array',
        'included_user_groups' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q){
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function($q){
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->where(function($q){
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function($q){
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->where(function($q){
                $q->whereNull('max_uses')->orWhereRaw('times_used < max_uses');
            });
    }

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }
}


