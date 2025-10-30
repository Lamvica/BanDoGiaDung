<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCouponController extends Controller
{
    public function index(Request $request)
    {
        $query = Coupon::query();
        if ($request->filled('type')) {
            $type = $request->get('type');
            if (in_array($type, ['percent', 'fixed', 'free_shipping'], true)) {
                $query->where('type', $type);
            }
        }
        if ($request->filled('status')) {
            $status = $request->get('status');
            $now = now();
            if ($status === 'active') {
                $query->where('is_active', true)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                    })
                    ->where(function ($q) {
                        $q->whereNull('max_uses')->orWhereColumn('times_used', '<', 'max_uses');
                    });
            } elseif ($status === 'expired') {
                $query->whereNotNull('ends_at')->where('ends_at', '<', $now);
            } elseif ($status === 'out_of_uses') {
                $query->whereNotNull('max_uses')->whereColumn('times_used', '>=', 'max_uses');
            } elseif ($status === 'not_started') {
                $query->whereNotNull('starts_at')->where('starts_at', '>', $now);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        $coupons = $query->orderBy('created_at', 'desc')->paginate(15)->appends($request->query());
        
        // Thêm trạng thái tự động cho mỗi coupon
        $coupons->getCollection()->transform(function ($coupon) {
            $now = now();
            $status = 'active'; // Mặc định
            
            // Kiểm tra hết hạn
            if ($coupon->ends_at && $coupon->ends_at->isPast()) {
                $status = 'expired';
            }
            // Kiểm tra hết lượt dùng
            elseif ($coupon->max_uses && $coupon->times_used >= $coupon->max_uses) {
                $status = 'out_of_uses';
            }
            // Kiểm tra chưa đến thời gian bắt đầu
            elseif ($coupon->starts_at && $coupon->starts_at->isFuture()) {
                $status = 'not_started';
            }
            // Kiểm tra bị tắt thủ công
            elseif (!$coupon->is_active) {
                $status = 'inactive';
            }
            
            $coupon->auto_status = $status;
            return $coupon;
        });
        
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:percent,fixed,free_shipping',
            'value' => 'nullable|numeric|min:0',
            'min_order_total' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            // Các trường phạm vi & kích hoạt không dùng nữa
        ]);

        // Thiết lập mặc định: mỗi khách dùng 1 lần, luôn kích hoạt khi tạo
        $data['max_uses_per_user'] = 1;
        $data['is_active'] = true;

        $data['created_by'] = auth()->user()->name ?? null;
        Coupon::create($data);
        return redirect()->route('admin.coupons.index')->with('success', 'Tạo mã giảm giá thành công');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:percent,fixed,free_shipping',
            'value' => 'nullable|numeric|min:0',
            'min_order_total' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            // Không chỉnh các trường phạm vi & kích hoạt từ form
        ]);

        // Luôn đảm bảo giới hạn mỗi khách 1 lần
        $data['max_uses_per_user'] = 1;

        $coupon->update($data);
        return redirect()->route('admin.coupons.index')->with('success', 'Cập nhật mã giảm giá thành công');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Đã xóa mã giảm giá');
    }

    public function show(Coupon $coupon)
    {
        return view('admin.coupons.show', compact('coupon'));
    }

    public function toggleActive(Coupon $coupon)
    {
        $coupon->is_active = ! (bool) $coupon->is_active;
        $coupon->save();
        return back()->with('success', 'Đã ' . ($coupon->is_active ? 'bật' : 'tắt') . ' mã giảm giá');
    }

    // Quick-create free shipping coupon
    public function quickFreeShippingForm()
    {
        return view('admin.coupons.quick_free_shipping');
    }

    public function quickFreeShippingStore(Request $request)
    {
        $data = $request->validate([
            'max_uses' => 'required|integer|min:1',
            'ends_at' => 'nullable|date|after:now',
            'description' => 'nullable|string|max:255',
        ]);

        $code = 'FREESHIP-' . strtoupper(Str::random(6));
        Coupon::create([
            'code' => $code,
            'description' => $data['description'] ?? 'Miễn phí vận chuyển nhanh',
            'type' => 'free_shipping',
            'value' => null,
            'min_order_total' => null,
            'max_uses' => $data['max_uses'],
            'max_uses_per_user' => 1,
            'starts_at' => now(),
            'ends_at' => $data['ends_at'] ?? null,
            'is_active' => true,
            'created_by' => auth()->user()->name ?? null,
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Đã tạo mã miễn phí vận chuyển');
    }
}


