<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $table = 'provinces';
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code',
        'name',
        'name_en',
        'full_name',
        'full_name_en',
        'code_name',
        'administrative_unit_id'
    ];

    // Relationship với Ward
    public function wards()
    {
        return $this->hasMany(Ward::class, 'province_code', 'code');
    }

    // Scope để lấy tất cả tỉnh
    public function scopeAll($query)
    {
        return $query->orderBy('name');
    }
}