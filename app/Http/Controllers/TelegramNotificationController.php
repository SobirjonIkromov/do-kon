<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class TelegramNotificationController extends Controller
{
    public function webhook(Request $request)
    {
        $data = $request->all();

        if (isset($data['message'])) {
            $chat = $data['message']['chat'];
            $text = $data['message']['text'] ?? '';
            $name = $chat['first_name'] ?? 'Foydalanuvchi';

            // Yangi xabarni ma'lumotlar bazasiga saqlash
            Message::create([
                'user_name' => $name,
                'text' => $text,
            ]);
        }

        return response()->json(['status' => 'received']);
    }
}
