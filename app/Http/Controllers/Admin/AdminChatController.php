<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use Illuminate\Http\Request;

class AdminChatController extends Controller
{
    /**
     * Hiển thị danh sách tin nhắn
     */
    public function index()
    {
        $query = Chat::query();

        // Filters
        $status = request('status'); // all|read|unread
        if ($status === 'read') {
            $query->where('is_read', true);
        } elseif ($status === 'unread') {
            $query->where('is_read', false);
        }

        $dateFrom = request('date_from');
        $dateTo = request('date_to');
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $chats = $query->orderBy('chat_id', 'asc')->paginate(20)->withQueryString();
        return view('admin.chat.index', [
            'chats' => $chats,
            'status' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    /**
     * Hiển thị chi tiết tin nhắn
     */
    public function show($id)
    {
        $chat = Chat::findOrFail($id);
        
        // Đánh dấu đã đọc
        if (!$chat->is_read) {
            $chat->update(['is_read' => true]);
        }
        
        return view('admin.chat.show', compact('chat'));
    }

    /**
     * Trả lời tin nhắn
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'tra_loi_admin' => 'required|string|max:2000'
        ]);

        $chat = Chat::findOrFail($id);
        $chat->update([
            'tra_loi_admin' => $request->tra_loi_admin
        ]);

        return redirect()->back()->with('success', 'Đã trả lời tin nhắn thành công');
    }

    /**
     * Xóa tin nhắn
     */
    public function destroy($id)
    {
        $chat = Chat::findOrFail($id);
        $chat->delete();

        return redirect()->route('admin.chat.index')->with('success', 'Đã xóa tin nhắn thành công');
    }

    /**
     * Đánh dấu đã đọc
     */
    public function markAsRead($id)
    {
        $chat = Chat::findOrFail($id);
        $chat->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Lấy số tin nhắn chưa đọc
     */
    public function getUnreadCount()
    {
        $count = Chat::unread()->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Xóa hàng loạt tin nhắn
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'chat_ids' => 'required|array',
            'chat_ids.*' => 'integer|exists:chats,chat_id'
        ]);

        $chatIds = $request->input('chat_ids');
        $deletedCount = Chat::whereIn('chat_id', $chatIds)->delete();

        return redirect()->route('admin.chat.index')
            ->with('success', "Đã xóa thành công {$deletedCount} tin nhắn");
    }
}
