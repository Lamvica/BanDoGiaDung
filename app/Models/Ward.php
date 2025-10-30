<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;

    protected $table = 'wards';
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
        'province_code',
        'district_code',
        'administrative_unit_id'
    ];

    // Relationship với Province
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'code');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_code', 'code');
    }

    // Scope để lấy wards theo province
    public function scopeByProvince($query, $provinceCode)
    {
        return $query->where('province_code', $provinceCode)->orderBy('name');
    }

    public function scopeByDistrict($query, $districtCode)
    {
        return $query->where('district_code', $districtCode)->orderBy('name');
    }
}