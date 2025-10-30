<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chats';
    protected $primaryKey = 'chat_id';

    protected $fillable = [
        'user_name',
        'user_email',
        'noi_dung',
        'tra_loi_admin',
        'is_read'
    ];

    protected $casts = [
        'is_read' => 'boolean'
    ];

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeWithReply($query)
    {
        return $query->whereNotNull('tra_loi_admin');
    }

    public function scopeWithoutReply($query)
    {
        return $query->whereNull('tra_loi_admin');
    }
}
