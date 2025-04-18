<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Response;

class DownloadController extends Controller
{
    public function download($filename)
{
    $path = public_path('uploads/telegram/' . $filename);

    if (file_exists($path)) {
        return response()->download($path);
    } else {
        abort(404, 'Fayl topilmadi');
    }
}
}