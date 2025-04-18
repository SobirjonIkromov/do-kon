<?php

namespace App\Listeners;

use App\Events\TelegramMessageReceived;
use App\Models\Message;

class SendTelegramMessageNotification
{
    public function handle(TelegramMessageReceived $event)
    {
        Message::create([
            'user_name' => $event->message['from']['username'] ?? 'No username',
            'text' => $event->message['text'] ?? '',
            'chat_id' => $event->message['chat']['id']
        ]);
    }
}
