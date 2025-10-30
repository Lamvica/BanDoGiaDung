<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class AdminFaqController extends Controller
{
    /**
     * Hiển thị danh sách FAQ
     */
    public function index()
    {
        $faqs = Faq::ordered()->paginate(20);
        return view('admin.faq.index', compact('faqs'));
    }

    /**
     * Hiển thị form tạo FAQ
     */
    public function create()
    {
        return view('admin.faq.create');
    }

    /**
     * Lưu FAQ mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'cau_hoi' => 'required|string|max:500',
            'cau_tra_loi' => 'required|string|max:2000',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        Faq::create([
            'cau_hoi' => $request->cau_hoi,
            'cau_tra_loi' => $request->cau_tra_loi,
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?: 0
        ]);

        return redirect()->route('admin.faq.index')->with('success', 'Đã tạo FAQ thành công');
    }

    /**
     * Hiển thị form chỉnh sửa FAQ
     */
    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        return view('admin.faq.edit', compact('faq'));
    }

    /**
     * Cập nhật FAQ
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'cau_hoi' => 'required|string|max:500',
            'cau_tra_loi' => 'required|string|max:2000',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        $faq = Faq::findOrFail($id);
        $faq->update([
            'cau_hoi' => $request->cau_hoi,
            'cau_tra_loi' => $request->cau_tra_loi,
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?: 0
        ]);

        return redirect()->route('admin.faq.index')->with('success', 'Đã cập nhật FAQ thành công');
    }

    /**
     * Xóa FAQ
     */
    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('admin.faq.index')->with('success', 'Đã xóa FAQ thành công');
    }

    /**
     * Toggle trạng thái active
     */
    public function toggle($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->update(['is_active' => !$faq->is_active]);

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái FAQ');
    }
}
