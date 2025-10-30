<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'address',
        'city',
        'district',
        'ward',
        'type',
        'is_default',
        'notes'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    // Relationship với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope để lấy địa chỉ mặc định
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    // Scope để lấy địa chỉ theo loại
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Accessor để lấy địa chỉ đầy đủ
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->ward,
            $this->district,
            $this->city
        ]);
        
        return implode(', ', $parts);
    }

    // Method để đặt làm địa chỉ mặc định
    public function setAsDefault()
    {
        // Bỏ địa chỉ mặc định cũ của user này
        $this->user->addresses()->update(['is_default' => false]);
        
        // Đặt địa chỉ này làm mặc định
        $this->update(['is_default' => true]);
    }

    // Boot method để xử lý logic khi tạo/cập nhật
    protected static function boot()
    {
        parent::boot();

        // Khi tạo địa chỉ mới
        static::creating(function ($address) {
            // Nếu địa chỉ này được đặt làm mặc định
            if ($address->is_default) {
                // Bỏ địa chỉ mặc định cũ của user này
                static::where('user_id', $address->user_id)
                      ->where('is_default', true)
                      ->update(['is_default' => false]);
            }
        });

        // Khi cập nhật địa chỉ
        static::updating(function ($address) {
            // Nếu địa chỉ này được đặt làm mặc định
            if ($address->is_default && $address->isDirty('is_default')) {
                // Bỏ địa chỉ mặc định cũ của user này
                static::where('user_id', $address->user_id)
                      ->where('is_default', true)
                      ->where('id', '!=', $address->id)
                      ->update(['is_default' => false]);
            }
        });
    }
}
