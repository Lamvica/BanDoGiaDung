<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Ward;
use App\Models\District;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Lấy danh sách tất cả tỉnh
     */
    public function getProvinces()
    {
        try {
            $provinces = Province::all()->map(function ($province) {
                return [
                    'code' => $province->code,
                    'name' => $province->name,
                    'full_name' => $province->full_name
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $provinces
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy danh sách tỉnh'
            ], 500);
        }
    }

    /**
     * Lấy danh sách xã theo tỉnh
     */
    public function getWardsByProvince(Request $request)
    {
        try {
            $provinceCode = $request->input('province_code');
            
            if (!$provinceCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mã tỉnh không được để trống'
                ], 400);
            }

            $wards = Ward::byProvince($provinceCode)->get()->map(function ($ward) {
                return [
                    'code' => $ward->code,
                    'name' => $ward->name,
                    'full_name' => $ward->full_name
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $wards
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy danh sách xã'
            ], 500);
        }
    }

    /**
     * Lấy danh sách quận/huyện theo tỉnh
     */
    public function getDistrictsByProvince(Request $request)
    {
        try {
            $provinceCode = $request->input('province_code');
            if (!$provinceCode) {
                return response()->json(['success' => false, 'message' => 'Mã tỉnh không được để trống'], 400);
            }
            $districts = District::byProvince($provinceCode)->get()->map(function ($d) {
                return [
                    'code' => $d->code,
                    'name' => $d->name,
                    'full_name' => $d->full_name
                ];
            });
            return response()->json(['success' => true, 'data' => $districts]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Có lỗi xảy ra khi lấy danh sách quận/huyện'], 500);
        }
    }

    /**
     * Lấy danh sách phường/xã theo quận/huyện
     */
    public function getWardsByDistrict(Request $request)
    {
        try {
            $districtCode = $request->input('district_code');
            if (!$districtCode) {
                return response()->json(['success' => false, 'message' => 'Mã quận/huyện không được để trống'], 400);
            }
            $wards = Ward::byDistrict($districtCode)->get()->map(function ($w) {
                return [
                    'code' => $w->code,
                    'name' => $w->name,
                    'full_name' => $w->full_name
                ];
            });
            return response()->json(['success' => true, 'data' => $wards]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Có lỗi xảy ra khi lấy danh sách phường/xã'], 500);
        }
    }
}