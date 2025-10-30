<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\UserAddress;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Hiển thị trang thông tin cá nhân
     */
    public function show()
    {
        $user = Auth::user();
        $addresses = $user->addresses()->orderBy('is_default', 'desc')->get();
        
        return view('profile.show', compact('user', 'addresses'));
    }

    /**
     * Cập nhật thông tin cá nhân
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'phone', 'address']);
        
        // Xử lý upload avatar
        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ nếu có
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $avatarPath;
        }

        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Cập nhật thông tin thành công!');
    }

    /**
     * Hiển thị trang đổi mật khẩu
     */
    public function showChangePassword()
    {
        return view('profile.change-password');
    }

    /**
     * Xử lý đổi mật khẩu
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.show')->with('success', 'Đổi mật khẩu thành công!');
    }

    /**
     * Hiển thị trang quản lý địa chỉ
     */
    public function addresses()
    {
        $user = Auth::user();
        $addresses = $user->addresses()->orderBy('is_default', 'desc')->get();
        
        return view('profile.addresses', compact('addresses'));
    }

    /**
     * Hiển thị form tạo địa chỉ mới
     */
    public function createAddress()
    {
        return view('profile.address-form');
    }

    /**
     * Lưu địa chỉ mới
     */
    public function storeAddress(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'address' => 'required|string|max:500',
                'province_code' => 'required|string|max:20',
                'district_code' => 'required|string|max:20',
                'ward_code' => 'required|string|max:20',
                'district' => 'nullable|string|max:100',
                'type' => 'required|in:home,office,other',
                'is_default' => 'boolean',
                'notes' => 'nullable|string|max:500',
            ]);

            $data = $request->all();
            $data['user_id'] = Auth::id();
            
            // Lấy tên tỉnh, quận/huyện, xã từ code
            $province = \App\Models\Province::where('code', $request->province_code)->first();
            $district = \App\Models\District::where('code', $request->district_code)->first();
            $ward = \App\Models\Ward::where('code', $request->ward_code)->first();
            
            if (!$province || !$district || !$ward) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tỉnh/Quận/Huyện hoặc Xã không hợp lệ'
                ], 400);
            }
            
            // Cập nhật dữ liệu với tên thực tế
            $data['city'] = $province->name;
            $data['district'] = $district->name;
            $data['ward'] = $ward->name;
            $data['is_default'] = false;

            // Tạo địa chỉ mới
            $address = UserAddress::create($data);

            // Nếu là AJAX request, trả về JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thêm địa chỉ thành công!',
                    'address' => [
                        'id' => $address->id,
                        'name' => $address->name,
                        'phone' => $address->phone,
                        'full_address' => $address->full_address,
                        'type' => $address->type,
                        'is_default' => $address->is_default,
                        'notes' => $address->notes
                    ]
                ]);
            }

            return redirect()->route('profile.addresses')->with('success', 'Thêm địa chỉ thành công!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error creating address: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi thêm địa chỉ: ' . $e->getMessage()
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Hiển thị form chỉnh sửa địa chỉ
     */
    public function editAddress(UserAddress $address)
    {
        // Kiểm tra quyền sở hữu
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        return view('profile.address-form', compact('address'));
    }

    /**
     * Cập nhật địa chỉ
     */
    public function updateAddress(Request $request, UserAddress $address)
    {
        // Kiểm tra quyền sở hữu
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'nullable|string|max:100',
            'type' => 'required|in:home,office,other',
            'is_default' => 'boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        $data = $request->all();

        // Nếu đặt làm mặc định, bỏ địa chỉ mặc định cũ
        if ($request->has('is_default') && $request->is_default) {
            UserAddress::where('user_id', Auth::id())->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update($data);

        return redirect()->route('profile.addresses')->with('success', 'Cập nhật địa chỉ thành công!');
    }

    /**
     * Xóa địa chỉ
     */
    public function destroyAddress(UserAddress $address)
    {
        // Kiểm tra quyền sở hữu
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();

        return redirect()->route('profile.addresses')->with('success', 'Xóa địa chỉ thành công!');
    }

    /**
     * Đặt địa chỉ làm mặc định
     */
    public function setDefaultAddress(UserAddress $address)
    {
        // Kiểm tra quyền sở hữu
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->setAsDefault();

        return redirect()->route('profile.addresses')->with('success', 'Đặt địa chỉ mặc định thành công!');
    }
}
