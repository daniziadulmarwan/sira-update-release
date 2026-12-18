<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class CetakController extends Controller
{
    public function status(): JsonResponse
    {
        return response()->json([
            'is_ready_to_print' => true,
        ]);
    }
}