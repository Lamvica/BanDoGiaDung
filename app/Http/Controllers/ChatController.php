<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Lấy danh sách FAQ cho chatbox
     */
    public function getFaqs()
    {
        $faqs = Faq::active()->ordered()->get();
        return response()->json($faqs);
    }

    /**
     * Lấy câu trả lời FAQ theo ID
     */
    public function getFaqAnswer($id)
    {
        $faq = Faq::active()->find($id);
        if (!$faq) {
            return response()->json(['error' => 'Câu hỏi không tồn tại'], 404);
        }
        return response()->json($faq);
    }

    /**
     * Gửi tin nhắn từ khách hàng
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'noi_dung' => 'required|string|max:1000',
            'user_name' => 'nullable|string|max:100',
            'user_email' => 'nullable|email|max:100'
        ]);

        $chat = Chat::create([
            'noi_dung' => $request->noi_dung,
            'user_name' => $request->user_name ?: (Auth::check() ? Auth::user()->name : 'Khách'),
            'user_email' => $request->user_email ?: (Auth::check() ? Auth::user()->email : null)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tin nhắn của bạn đã được gửi. Người bán sẽ trả lời trong giờ hành chính (8h - 17h).',
            'chat_id' => $chat->chat_id
        ]);
    }

    /**
     * Kiểm tra tin nhắn có trả lời chưa
     */
    public function checkReply($chatId)
    {
        $chat = Chat::find($chatId);
        if (!$chat) {
            return response()->json(['error' => 'Tin nhắn không tồn tại'], 404);
        }

        return response()->json([
            'has_reply' => !is_null($chat->tra_loi_admin),
            'reply' => $chat->tra_loi_admin,
            'created_at' => $chat->created_at
        ]);
    }

    /**
     * Lấy toàn bộ lịch sử chat
     */
    public function getChatHistory($chatId)
    {
        $chat = Chat::find($chatId);
        if (!$chat) {
            return response()->json(['error' => 'Tin nhắn không tồn tại'], 404);
        }

        return response()->json([
            'chat_id' => $chat->chat_id,
            'user_message' => $chat->noi_dung,
            'user_name' => $chat->user_name,
            'user_email' => $chat->user_email,
            'admin_reply' => $chat->tra_loi_admin,
            'created_at' => $chat->created_at,
            'updated_at' => $chat->updated_at
        ]);
    }
}
