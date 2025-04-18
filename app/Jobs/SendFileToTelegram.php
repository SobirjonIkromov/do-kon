<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class SendFileToTelegram implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $chatId;
    protected $text;
    protected $filePath;
    protected $fileType;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($chatId, $text, $filePath, $fileType)
    {
        $this->chatId = $chatId;
        $this->text = $text;
        $this->filePath = $filePath;
        $this->fileType = $fileType;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $response = null;

        // Faylni Telegram API'ga yuborish
        if (str_contains($this->fileType, 'image/')) {
            $response = Http::attach('photo', file_get_contents($this->filePath), basename($this->filePath))
                ->post("https://api.telegram.org/bot{$token}/sendPhoto", [
                    'chat_id' => $this->chatId,
                    'caption' => $this->text,
                ]);
        } elseif (str_contains($this->fileType, 'audio/')) {
            $response = Http::attach('audio', file_get_contents($this->filePath), basename($this->filePath))
                ->post("https://api.telegram.org/bot{$token}/sendAudio", [
                    'chat_id' => $this->chatId,
                    'caption' => $this->text,
                ]);
        } elseif (str_contains($this->fileType, 'video/')) {
            $response = Http::attach('video', file_get_contents($this->filePath), basename($this->filePath))
                ->post("https://api.telegram.org/bot{$token}/sendVideo", [
                    'chat_id' => $this->chatId,
                    'caption' => $this->text,
                ]);
        } elseif (str_contains($this->fileType, 'application/')) {
            $response = Http::attach('document', file_get_contents($this->filePath), basename($this->filePath))
                ->post("https://api.telegram.org/bot{$token}/sendDocument", [
                    'chat_id' => $this->chatId,
                    'caption' => $this->text,
                ]);
        }
    }
}
