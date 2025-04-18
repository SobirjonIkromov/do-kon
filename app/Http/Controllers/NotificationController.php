<?php

namespace App\Http\Controllers;

use App\Events\TelegramMessageReceived;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class NotificationController extends Controller
{
    private $telegramApiUrl;

    public function __construct()
    {
        $this->telegramApiUrl = 'https://api.telegram.org/bot' . env('TELEGRAM_BOT_TOKEN') . '/';
    }

    public function markAsRead(Request $request, $messageId)
    {
        $message = Message::find($messageId);

        if ($message) {
            $message->is_read = true;
            $message->save();

            // Xabarni o'qilgan deb belgilash
            broadcast(new TelegramMessageReceived($message)); // Yangi event yaratish kerak bo'ladi

            // Yangi xabar yuborilganidan so'ng yangi "status" javobini yuborish
            return response()->json(['status' => 'success', 'message_id' => $messageId]);
        }

        return response()->json(['status' => 'error'], 400);
    }



    public function reply(Request $request)
{
    $request->validate([
        'chat_id' => 'required',
        'reply_text' => 'required|string',
        'file' => 'nullable|file|max:10240', // 10MB gacha faylni qo'llab-quvvatlash
    ]);

    $chatId = $request->chat_id;
    $text = $request->reply_text;
    $token = env('TELEGRAM_BOT_TOKEN');
    $file = null;
    $response = null; // Response ni initializatsiya qilamiz

    // Faylni olish va Telegramga yuborish
    if ($request->hasFile('file')) {
        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('telegram_files', 'public'); // Faylni serverga saqlash
        $filePath = public_path("storage/{$path}"); // Faylga to'liq yo'lni olish

        $fileType = $uploadedFile->getMimeType(); // Faylning turini olish

        // Telegram API'ga yuborish
        if (str_contains($fileType, 'image/')) {
            // Agar rasm bo'lsa
            $response = Http::attach('photo', file_get_contents($filePath), $uploadedFile->getClientOriginalName())
                ->post("https://api.telegram.org/bot{$token}/sendPhoto", [
                    'chat_id' => $chatId,
                    'caption' => $text,
                ]);
        } elseif (str_contains($fileType, 'audio/')) {
            // Agar audio (qo'shiq) bo'lsa
            $response = Http::attach('audio', file_get_contents($filePath), $uploadedFile->getClientOriginalName())
                ->post("https://api.telegram.org/bot{$token}/sendAudio", [
                    'chat_id' => $chatId,
                    'caption' => $text,
                ]);
        } elseif (str_contains($fileType, 'video/')) {
            // Agar video bo'lsa
            $response = Http::attach('video', file_get_contents($filePath), $uploadedFile->getClientOriginalName())
                ->post("https://api.telegram.org/bot{$token}/sendVideo", [
                    'chat_id' => $chatId,
                    'caption' => $text,
                ]);
        } elseif (str_contains($fileType, 'application/')) {
            // Agar hujjat bo'lsa
            $response = Http::attach('document', file_get_contents($filePath), $uploadedFile->getClientOriginalName())
                ->post("https://api.telegram.org/bot{$token}/sendDocument", [
                    'chat_id' => $chatId,
                    'caption' => $text,
                ]);
        } else {
            return back()->with('error', 'Noma\'lum turdagi fayl.');
        }
    } else {
        // Agar fayl bo'lmasa, faqat matnli javob yuborish
        $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]);
    }

    // Fayl yuborilganida yoki matnli javob yuborilganida
    if ($response && $response->successful()) {
        // Xabarni o‘qilgan deb belgilash
        Message::where('chat_id', $chatId)->where('is_read', false)->update(['is_read' => true]);

        return redirect()->route('admin.notifications')->with('success', 'Javob yuborildi.');
    } else {
        return back()->with('error', 'Xatolik yuz berdi.');
    }
}




    // Telegram xabarlarini ko‘rsatish
    public function index()
    {
        // Barcha xabarlarni olish
        $messages = Message::orderBy('id', 'desc')->paginate(10);

        // O'qilmagan xabarlar sonini hisoblash
        $newCount = Message::where('is_read', false)->count();

        // Kirilganini o‘qilgan deb belgilash
        Message::where('is_read', false)->update(['is_read' => true]);

        return view('admin.notifications', compact('messages', 'newCount'));
    }
}