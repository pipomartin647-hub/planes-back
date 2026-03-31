<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function view($filename)
    {
        // Registra que la solicitud ha llegado
        Log::info('Solicitud recibida para el archivo: ' . $filename);

        // Captura la IP del cliente
        $clientIp = request()->ip();

        // Registra la IP en el log
        Log::info('IP del cliente: ' . $clientIp);

        // Sirve el archivo PDF
        return response()->file(public_path($filename));
    }
}
