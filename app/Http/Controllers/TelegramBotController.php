<?php

namespace App\Http\Controllers;

use App\Events\TelegramMessageReceived;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramBotController extends Controller
{
    private $telegramApiUrl;

    public function __construct()
    {
        $this->telegramApiUrl = 'https://api.telegram.org/bot' . env('TELEGRAM_BOT_TOKEN') . '/';
    }

public function telegramWebhook(Request $request)
{
    $data = $request->input('message');

    if ($data) {
        $message = Message::create([
            'user_name' => $data['from']['username'] ?? 'No username',
            'text' => $data['text'] ?? '',
        ]);

        // Eventni chaqirish
        event(new TelegramMessageReceived($data));
    }

    return response()->json(['status' => 'ok']);
}

private function downloadFile($fileId)
{
    $botToken = env('TELEGRAM_BOT_TOKEN');

    $response = Http::get("https://api.telegram.org/bot$botToken/getFile?file_id=$fileId");

    if ($response->successful()) {
        $filePath = $response['result']['file_path'];
        $fileUrl = "https://api.telegram.org/file/bot$botToken/$filePath";
        $fileContents = file_get_contents($fileUrl);

        $fileName = basename($filePath);
        $saveDir = public_path('uploads/telegram');

        if (!file_exists($saveDir)) {
            mkdir($saveDir, 0755, true);
        }

        $fullPath = $saveDir . '/' . $fileName;
        file_put_contents($fullPath, $fileContents);

        return 'uploads/telegram/' . $fileName;
    }

    return null;
}

public function handle(Request $request)
{
    $data = $request->all();

    // Agar xabarda "message" mavjud bo'lsa
    if (isset($data['message'])) {
        $chatId = $data['message']['chat']['id'];
        $text = $data['message']['text'] ?? '';
        $userName = $data['message']['from']['first_name'] ?? 'Foydalanuvchi';
        $caption = $data['message']['caption'] ?? '';

        $filePath = null;
        $fileType = null;

        // 📷 Rasm yuborilgan bo‘lsa
        if (isset($data['message']['photo'])) {
            $photo = end($data['message']['photo']); // eng katta o'lcham
            $fileId = $photo['file_id'];
            $fileType = 'photo';
            $filePath = $this->downloadFile($fileId);
        }

        // 📄 Hujjat yuborilgan bo‘lsa
        if (isset($data['message']['document'])) {
            $fileId = $data['message']['document']['file_id'];
            $fileType = 'document';
            $filePath = $this->downloadFile($fileId);
        }
        if (isset($data['message']['video'])) {
            $fileId = $data['message']['video']['file_id'];
            $fileType = 'video';
            $filePath = $this->downloadFile($fileId);
        }
        if (isset($data['message']['audio'])) {
            $fileId = $data['message']['audio']['file_id'];
            $fileType = 'audio';
            $filePath = $this->downloadFile($fileId);
        }
        if (isset($data['message']['voice'])) {
            $fileId = $data['message']['voice']['file_id'];
            $fileType = 'voice';
            $filePath = $this->downloadFile($fileId);
        }
        if (isset($data['message']['location'])) {
            $latitude = $data['message']['location']['latitude'];
            $longitude = $data['message']['location']['longitude'];
            $fileType = 'location';
            $filePath = "Lat: $latitude, Lng: $longitude";
        }

        // 💾 Bazaga yozish
        Message::create([
            'user_name' => $userName,
            'text' => $text,
            'chat_id' => $chatId,
            'caption' => $caption,
            'file_type' => $fileType,
            'file_path' => $filePath,
        ]);

        // /start komanda uchun menyu chiqarish
        if ($text == '/start') {
            $this->startCommand($chatId);
        }
    }

    // Agar callback_query mavjud bo'lsa
    if (isset($data['callback_query'])) {
        $callbackData = $data['callback_query']['data'];
        $chatId = $data['callback_query']['message']['chat']['id'];

        if (str_starts_with($callbackData, 'product_')) {
            $productId = (int)str_replace('product_', '', $callbackData);
            $this->showProductDetails($chatId, $productId, 'products_list');
        } elseif ($callbackData === 'products_list') {
            // Orqaga mahsulotlar ro'yxatiga qaytish
            $this->showProductCategories($chatId); // Mahsulot kategoriyalarini ko'rsatish
        } else {
            switch ($callbackData) {
                case 'mahsulotlar':
                    $this->showProductCategories($chatId); // Mahsulotlar bo'limini ko'rsatish
                    break;
                case 'filiallar':
                    // Filiallar bo'limini ko'rsatish (bu yerda qo'shish mumkin)
                    break;
                case 'Ichimliklar':
                    $this->showProducts($chatId, 'Ichimliklar'); // Ichimliklar turidagi mahsulotlarni ko'rsatish
                    break;
                case 'Sabzavotlar':
                    $this->showProducts($chatId, 'Sabzavotlar'); // Sabzavotlar turidagi mahsulotlarni ko'rsatish
                    break;
                case 'Alkogol':
                    $this->showProducts($chatId, 'Alkogol'); // Alkogol turidagi mahsulotlarni ko'rsatish
                    break;
                case 'Gosht':
                    $this->showProducts($chatId, 'Gosht'); // Go'sht turidagi mahsulotlarni ko'rsatish
                    break;
                case 'Oziq-ovqat':
                    $this->showProducts($chatId, 'Oziq-ovqat'); // Oziq-ovqat turidagi mahsulotlarni ko'rsatish
                    break;
                case 'ortga_qaytish':
                    $this->startCommand($chatId); // Asosiy menyuga qaytish
                    break;
            }
        }
    }

    return response('ok', 200); // Telegramga javob qaytarish
}


    // Mahsulot turlari tugmalarini yaratish
    public function showProductCategories($chatId)
    {
        $inlineKeyboard = [
            [
                ['text' => 'Ichimliklar', 'callback_data' => 'Ichimliklar'],
                ['text' => 'Sabzavotlar', 'callback_data' => 'Sabzavotlar'],
            ],
            [
                ['text' => 'Alkogol Mahsulotlar', 'callback_data' => 'Alkogol'],
                ['text' => 'Gosht Mahsulotlar', 'callback_data' => 'Gosht'],
            ],
            [
                ['text' => 'Oziq-ovqat Mahsulotlar', 'callback_data' => 'Oziq-ovqat'],
            ],
            [
                ['text' => 'Ortga Qaytish', 'callback_data' => 'ortga_qaytish'],
            ]
        ];

        $replyMarkup = [
            'inline_keyboard' => $inlineKeyboard,
        ];

        // Mahsulot kategoriyalarini yuborish
        $response = Http::post($this->telegramApiUrl . 'sendMessage', [
            'chat_id' => $chatId,
            'text' => 'Kerakli mahsulot turini tanlang:',
            'reply_markup' => json_encode($replyMarkup),
        ]);

    }

    // Callback query (inline tugmalar bosilganda)

    // Mahsulot turini ko'rsatish
    public function showProducts($chatId, $productType)
    {
        // Mahsulotlar turiga mos mahsulotlarni bazadan olish
        $products = Product::where('product_type', $productType)->get();

        if ($products->isEmpty()) {
            $message = "Hozirda {$productType} turidagi mahsulotlar mavjud emas.";
        } else {
            $message = "Quyidagi {$productType} turidagi mahsulotlar mavjud:\n\n";

            $inlineKeyboard = [];
            $row = []; // Qatorni yaratish uchun vaqtinchalik massiv

            foreach ($products as $index => $product) {
                // Har bir mahsulotni xabar matniga qo'shish
                $message .= ($index + 1) . ". {$product->name} - {$product->price} so'm\n";

                // Qatorga tugma qo'shish
                $row[] = [
                    'text' => (string)($index + 1),
                    'callback_data' => 'product_' . $product->id
                ];

                // Har 3 ta tugmadan keyin yangi qatorga o'tish
                if (count($row) === 3) {
                    $inlineKeyboard[] = $row;
                    $row = []; // Qatorni tozalash
                }
            }

            // Oxirgi qolgan tugmalarni ham qo'shish (agar mavjud bo'lsa)
            if (!empty($row)) {
                $inlineKeyboard[] = $row;
            }
        }

        // Orqaga qaytish tugmasini oxiriga qo'shish
        $inlineKeyboard[] = [
            ['text' => '⬅️ Orqaga qaytish', 'callback_data' => 'products_list']
        ];

        $replyMarkup = [
            'inline_keyboard' => $inlineKeyboard,
        ];

        // Mahsulotlar ro'yxatini tugmalar bilan birga yuborish
        Http::post($this->telegramApiUrl . 'sendMessage', [
            'chat_id' => $chatId,
            'text' => $message,
            'reply_markup' => json_encode($replyMarkup),
        ]);
    }

    // Boshlang'ich menyuni ko'rsatish
    public function startCommand($chatId)
    {
        // Mahsulotlar va Filiallar tugmalarini ko'rsatish
        $inlineKeyboard = [
            [
                ['text' => 'Mahsulotlar', 'callback_data' => 'mahsulotlar'],
                ['text' => 'Filiallar', 'callback_data' => 'filiallar'],
            ]
        ];

        $replyMarkup = [
            'inline_keyboard' => $inlineKeyboard,
        ];

        // Inline tugmalar bilan xabar yuborish
        Http::post($this->telegramApiUrl . 'sendMessage', [
            'chat_id' => $chatId,
            'text' => 'Assalomu alaykum! Iltimos, kerakli bo‘limni tanlang:',
            'reply_markup' => json_encode($replyMarkup),
        ]);
    }

    // Mahsulot tafsilotlarini ko'rsatish
    // Mahsulot tafsilotlarini ko'rsatish
public function showProductDetails($chatId, $productId, $backCallback)
{
    // Mahsulotni bazadan olish
    $product = Product::find($productId);

    if ($product) {
        // Mahsulot ma'lumotlarini tayyorlash
        $message = "📦 Mahsulot: {$product->name}\n";
        $message .= "💵 Narx: {$product->price} so'm\n";
        $message .= "📄 Tavsif: {$product->description}\n";

        // To'liq URL generatsiya qilish (agar nisbiy yo'l ishlatilsa)
        $productImageUrl = $product->image_url ? asset('storage/' . $product->image_url) : null;

        // Orqaga qaytish tugmasini qo'shish
        $replyMarkup = [
            'inline_keyboard' => [
                [
                    ['text' => '⬅️ Orqaga qaytish', 'callback_data' => $backCallback]
                ]
            ]
        ];

        // Agar mahsulot rasmi mavjud bo'lsa, uni yuborish
        if ($productImageUrl) {
            // Agar mahsulot rasmi mavjud bo'lsa, uni yuborish
            $response = Http::post($this->telegramApiUrl . 'sendPhoto', [
                'chat_id' => $chatId,
                'photo' => $productImageUrl,  // Rasm URL si
                'caption' => $message,
                'reply_markup' => json_encode($replyMarkup),
            ]);
        } else {
            // Agar rasm yo'q bo'lsa, faqat matn yuborish
            $response = Http::post($this->telegramApiUrl . 'sendMessage', [
                'chat_id' => $chatId,
                'text' => $message,
                'reply_markup' => json_encode($replyMarkup),
            ]);
        }

}
}
}