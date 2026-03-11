<?php

namespace Aranus\MinaraChatbot\Models;

use Illuminate\Database\Eloquent\Model;

class ChatHistory extends Model
{
    protected $table = 'minara_chat_histories';

    protected $fillable = [
        'user_message',
        'bot_reply',
        'session_id',
    ];
}

