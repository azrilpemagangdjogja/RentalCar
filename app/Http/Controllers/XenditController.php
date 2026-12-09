<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class XenditController extends Controller
{
    public function payment(){
        $secret_key = config('services.xendit.secret_key');

        $data = [
            'reference_id' => 'RC-TEST-' . Str::uuid(),
            'session_type' => 'PAY',
            // 'mode' => 'PAYMENT_LINK',
            'mode' => 'COMPONENTS',
            'amount' => 10000,
            'currency' => 'IDR',
            'country' => 'ID',
            // 'success_return_url' => route('xendit.webhook'),
            // 'cancel_return_url' => route('xendit.webhook'),
            'components_configuration' => [
                'origins' => [
                    'https://stillness-excusably-paddle.ngrok-free.dev'
                ],
                'return_url' => 'https://stillness-excusably-paddle.ngrok-free.dev/customer-dashboard',  
            ]
        ];
        $response = Http::withBasicAuth($secret_key, '')->post('https://api.xendit.co/sessions', $data);

        // dd($response->json());
        $componentsSdkKey = $response->json('components_sdk_key');

        $formattedAmount = number_format($data['amount'], 0, ',', '.');

        return view('pages.customer.transaction.index', compact('componentsSdkKey', 'formattedAmount'));

        // $payment_url = $response->json('payment_link_url');
        // return redirect()->away($payment_url);
    }

    public function webhook(Request $request){

        $callback_token = $request->header('X-Callback-Token');
        $expected_token = config('services.xendit.callback_token');

        if (
            !$callback_token ||
            !$expected_token ||
            hash_equals($callback_token, $expected_token)
        ) {
            return response()->json(['Invalid callback token'], 401);
        }

        return response()->json(['message' => 'Webhook received successfully']);
    }
}   
