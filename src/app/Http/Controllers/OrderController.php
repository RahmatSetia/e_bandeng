<?php

namespace App\Http\Controllers;

use App\Models\OrderItems;
use App\Models\Orders;
use App\Models\Payment;
use App\Models\Products;
use App\Models\User;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }
    public function index()
    {
        //get orders filter by user.
        $orders = Orders::with('orderItems.product')->where('user_id', auth()->id())->orderByDesc('created_at')->get();
        return view('orders.index', compact('orders'));
    }

    public function success(Orders $order)
    {
        return view('orders.success', compact('order'));
    }

    public function show($orderId)
    {
        $orderData = Orders::with('orderItems.product')->where('id', $orderId)->where('user_id', auth()->id())->firstOrFail();
        $address = UserAddresses::where('id', $orderData->shipping_address_id)->first();

        $addressLine = $address->recipient_name . ' - ' .
            $address->address . ', ' .
            $address->subdistrict . ', ' .
            $address->district . ', ' .
            $address->city . ', ' .
            $address->province . ', ' .
            $address->postal_code;

        $items = $orderData->orderItems;

        $productIds = $items->pluck('product_id')->toArray();

        $products = Products::whereIn('id', $productIds)->get()
            ->sortBy(function ($item) use ($productIds) {
                return array_search($item->id, $productIds);
            })
            ->values();

        // Generate atau ambil payment record
        $payment = $orderData->payment;

        // Jika order pending dan belum ada payment, buat payment baru
        if ($orderData->status === 'pending' && !$payment) {
            $payment = $this->createPayment($orderData, $address, $items);
        }

        return view('orders.orderDetails', compact(
            'orderData',
            'items',
            'addressLine',
            'products',
            'payment'
        ));
    }

    private function createPayment($order, $address, $items)
    {
        DB::beginTransaction();

        try {
            // Buat order_midtrans yang unik
            $orderMidtrans = 'ORDER-' . $order->id . '-' . time();

            // Buat payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'order_midtrans' => $orderMidtrans,
                'amount' => $order->total_price,
                'status' => 'pending',
                'expired_at' => now()->addHours(24),
            ]);

            // Generate snap token
            $snapToken = $this->generateSnapToken($payment, $order, $address, $items);

            // Update payment dengan snap token
            $payment->update(['snap_token' => $snapToken]);

            DB::commit();

            return $payment;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Create Payment Error: ' . $e->getMessage());
            throw $e;
        }
    }

    private function generateSnapToken($payment, $order, $address, $items)
    {
        // Siapkan item details
        $itemDetails = [];

        foreach ($items as $item) {
            $itemDetails[] = [
                'id' => $item->product_id,
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => substr($item->product->name ?? 'Product ' . $item->product_id, 0, 50),
            ];
        }

        // Tambahkan ongkir sebagai item
        if ($order->cost_delivery > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->cost_delivery,
                'quantity' => 1,
                'name' => 'Ongkos Kirim',
            ];
        }

        // Transaction details
        $transactionDetails = [
            'order_id' => $payment->order_midtrans,
            'gross_amount' => (int) $payment->amount,
        ];

        // Customer details
        $customerDetails = [
            'first_name' => $address->recipient_name,
            'email' => auth()->user()->email,
            'phone' => $address->phone,
            'shipping_address' => [
                'first_name' => $address->recipient_name,
                'phone' => $address->phone,
                'address' => $address->address,
                'city' => $address->city,
                'postal_code' => $address->postal_code,
                'country_code' => 'IDN'
            ]
        ];

        // Midtrans transaction parameters
        $params = [
            'transaction_details' => $transactionDetails,
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'enabled_payments' => [
                'credit_card',
                'gopay',
                'shopeepay',
                'other_qris',
                'bca_va',
                'bni_va',
                'bri_va',
                'permata_va',
                'other_va',
                'echannel',
                'alfamart',
                'indomaret'
            ],
            'expiry' => [
                'start_time' => date('Y-m-d H:i:s O'),
                'unit' => 'hours',
                'duration' => 24
            ],
            'callbacks' => [
                'finish' => route('orders.show', $order->id)
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return $snapToken;
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function paymentCallback(Request $request)
    {
        // Log untuk debugging
        Log::info('Midtrans Callback', $request->all());

        $serverKey = config('midtrans.server_key');
        $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        // Validasi signature key
        if ($hashed !== $request->signature_key) {
            Log::error('Invalid signature key');
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        DB::beginTransaction();

        try {
            // Cari payment berdasarkan order_midtrans
            $payment = Payment::where('order_midtrans', $request->order_id)->first();

            if (!$payment) {
                Log::error('Payment not found: ' . $request->order_id);
                return response()->json(['status' => 'error', 'message' => 'Payment not found'], 404);
            }

            // Update payment
            $payment->transaction_id = $request->transaction_id;
            $payment->payment_type = $request->payment_type;
            $payment->payment_method = $request->payment_type; // gopay, bank_transfer, etc
            $payment->midtrans_response = $request->all();

            // Update status payment
            $transactionStatus = $request->transaction_status;
            $fraudStatus = $request->fraud_status ?? 'accept';

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $payment->status = 'capture';
                    $payment->paid_at = now();
                }
            } elseif ($transactionStatus == 'settlement') {
                $payment->status = 'settlement';
                $payment->paid_at = now();
            } elseif ($transactionStatus == 'pending') {
                $payment->status = 'pending';
            } elseif ($transactionStatus == 'deny') {
                $payment->status = 'deny';
            } elseif ($transactionStatus == 'expire') {
                $payment->status = 'expire';
            } elseif ($transactionStatus == 'cancel') {
                $payment->status = 'cancel';
            }

            $payment->save();

            // Update order status berdasarkan payment status
            $order = $payment->order;

            if ($payment->isSuccess()) {
                $order->status = 'processing'; // Ubah ke processing jika payment sukses
                $order->payment_status = 'paid';
            } elseif ($payment->isFailed()) {
                $order->status = 'cancelled'; // Ubah ke cancelled jika payment gagal
                $order->payment_status = 'unpaid';
            }

            $order->save();

            DB::commit();

            Log::info('Payment updated successfully', [
                'payment_id' => $payment->id,
                'order_id' => $order->id,
                'status' => $payment->status
            ]);

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment Callback Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function checkPaymentStatus($orderId)
    {
        $order = Orders::with('payment')
            ->where('id', $orderId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $payment = $order->payment;

        return response()->json([
            'order_status' => $order->status,
            'payment_status' => $payment->status ?? null,
            'paid_at' => $payment->paid_at ?? null,
            'transaction_id' => $payment->transaction_id ?? null,
        ]);
    }
}
