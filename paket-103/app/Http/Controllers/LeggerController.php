<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class InfoRdmController extends Controller
{
    public function status(): JsonResponse
    {
        return response()->json([
            'versi_legger' => '1.0.2',
            'status' => 'Siap didownload',
        ]);
    }
}