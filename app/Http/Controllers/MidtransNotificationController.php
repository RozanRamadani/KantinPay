<?php

namespace App\Http\Controllers;

use App\Services\MidtransPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request, MidtransPaymentService $midtransPaymentService): JsonResponse
    {
        Log::info('Midtrans notification received', [
            'order_id' => $request->input('order_id'),
            'transaction_status' => $request->input('transaction_status'),
            'payment_type' => $request->input('payment_type'),
        ]);

        $midtransPaymentService->configure();
        $midtransPaymentService->markOrderFromNotification($request->all());

        return response()->json(['received' => true]);
    }
}
