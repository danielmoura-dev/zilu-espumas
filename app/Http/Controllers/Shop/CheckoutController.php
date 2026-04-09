<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\MercadoPagoConfig;

class CheckoutController extends Controller
{
    public function __construct()
    {
        MercadoPagoConfig::setAccessToken(config('services.mercadopago.access_token'));
        MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);
    }

    // ─── Exibir página de checkout ────────────────────────────────────────────
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Seu carrinho está vazio.');
        }

        // Validar regras de quantidade antes de mostrar checkout
        $cartController = new CartController();
        $cartItems       = $cartController->buildCartItems($cart);
        $validationErrors = $cartController->validateCart($cartItems);

        if (!empty($validationErrors)) {
            return redirect()->route('cart.index')
                ->with('error', 'Corrija os itens do carrinho antes de continuar.');
        }

        $subtotal        = collect($cartItems)->sum('subtotal');
        $user            = auth()->user();
        $defaultAddress  = $user->addresses()->where('is_default', true)->first();

        return view('shop.checkout', compact(
            'cartItems',
            'subtotal',
            'user',
            'defaultAddress'
        ));
    }

    // ─── Processar checkout e gerar PIX ──────────────────────────────────────
    public function process(Request $request)
    {
        $request->validate([
            'contact_name'        => 'required|string|max:255',
            'street'              => 'required|string|max:255',
            'number'              => 'required|string|max:20',
            'neighborhood'        => 'required|string|max:255',
            'city'                => 'required|string|max:255',
            'state'               => 'required|string|size:2',
            'zip_code'            => 'nullable|string|max:10',
            'reference'           => 'nullable|string|max:255',
            'interstate_shipping' => 'boolean',
            'cnpj'                => 'nullable|string|max:18',
            'inscricao_estadual'  => 'nullable|string|max:30',
            'phone'               => 'required|string|max:20',
            'company_name'        => 'nullable|string|max:255',
        ], [
            'contact_name.required' => 'O nome do contato é obrigatório.',
            'street.required'       => 'O endereço é obrigatório.',
            'number.required'       => 'O número é obrigatório.',
            'neighborhood.required' => 'O bairro é obrigatório.',
            'city.required'         => 'A cidade é obrigatória.',
            'state.required'        => 'O estado é obrigatório.',
            'state.size'            => 'Use a sigla do estado (ex: CE).',
            'phone.required'        => 'O telefone de contato é obrigatório.',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Seu carrinho está vazio.');
        }

        $cartController   = new CartController();
        $cartItems         = $cartController->buildCartItems($cart);
        $validationErrors  = $cartController->validateCart($cartItems);

        if (!empty($validationErrors)) {
            return redirect()->route('cart.index')
                ->with('error', 'Corrija os itens do carrinho antes de continuar.');
        }

        $user     = auth()->user();
        $subtotal = collect($cartItems)->sum('subtotal');

        try {
            DB::beginTransaction();

            // Atualizar dados fiscais do usuário
            $user->update([
                'cnpj'               => $request->cnpj,
                'inscricao_estadual' => $request->inscricao_estadual,
                'phone'              => $request->phone,
                'company_name'       => $request->company_name,
            ]);

            // Criar ou atualizar endereço
            if ($request->boolean('save_address')) {
                // Remover padrão anterior
                $user->addresses()->update(['is_default' => false]);
            }

            $address = Address::create([
                'user_id'      => $user->id,
                'contact_name' => $request->contact_name,
                'street'       => $request->street,
                'number'       => $request->number,
                'neighborhood' => $request->neighborhood,
                'city'         => $request->city,
                'state'        => strtoupper($request->state),
                'zip_code'     => $request->zip_code,
                'reference'    => $request->reference,
                'is_default'   => $request->boolean('save_address'),
            ]);

            // Criar pedido
            $order = Order::create([
                'user_id'             => $user->id,
                'address_id'          => $address->id,
                'status'              => 'pending',
                'subtotal'            => $subtotal,
                'total'               => $subtotal,
                'interstate_shipping' => $request->boolean('interstate_shipping'),
            ]);

            // Criar itens do pedido e descontar estoque
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'],
                    'unit_price'   => $item['price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['subtotal'],
                ]);

                // Descontar estoque se não for infinito
                if (!$item['infinite_stock']) {
                    Product::where('id', $item['product_id'])
                        ->decrement('stock', $item['quantity']);
                }
            }

            // Gerar PIX via Mercado Pago
            $pixData = $this->generatePix($order, $user, $cartItems);

            $order->update([
                'mp_preference_id'    => $pixData['preference_id'],
                'mp_payment_id'       => $pixData['payment_id'],
                'pix_qr_code'         => $pixData['qr_code'],
                'pix_qr_code_base64'  => $pixData['qr_code_base64'],
            ]);

            DB::commit();

            // Limpar carrinho
            session()->forget('cart');

            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();

            // Restaurar estoque se houve desconto
            report($e);

            return back()->with('error', 'Erro ao processar pedido: ' . $e->getMessage());
        }
    }

    // ─── Tela de sucesso / PIX ────────────────────────────────────────────────
    public function success(Order $order)
    {
        // Garantir que o pedido pertence ao usuário logado
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items', 'address']);

        $whatsappNumber  = config('services.whatsapp.number', '5585999999999');
        $itemsList       = $order->items->map(fn($i) => "{$i->quantity}x {$i->product_name}")->join(', ');
        $whatsappMessage = urlencode(
            "Olá! Quero confirmar meu pedido #{$order->id}.\n" .
            "Itens: {$itemsList}\n" .
            "Total: R$ " . number_format($order->total, 2, ',', '.') . "\n" .
            "Aguardo informações sobre a entrega. Obrigado!"
        );
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$whatsappMessage}";

        return view('shop.checkout-success', compact('order', 'whatsappUrl'));
    }

    // ─── Webhook do Mercado Pago ──────────────────────────────────────────────
    public function webhook(Request $request)
    {
        $data = $request->all();

        if (($data['type'] ?? '') !== 'payment') {
            return response()->json(['status' => 'ignored']);
        }

        $paymentId = $data['data']['id'] ?? null;

        if (!$paymentId) {
            return response()->json(['status' => 'no_payment_id'], 400);
        }

        try {
            MercadoPagoConfig::setAccessToken(config('services.mercadopago.access_token'));

            $client  = new PaymentClient();
            $payment = $client->get($paymentId);

            $order = Order::where('mp_payment_id', $paymentId)->first();

            if (!$order) {
                // Tentar encontrar pelo preference_id
                $order = Order::where('mp_preference_id', $payment->external_reference ?? '')->first();
            }

            if (!$order) {
                return response()->json(['status' => 'order_not_found'], 404);
            }

            if ($payment->status === 'approved') {
                $order->update(['status' => 'approved']);
            } elseif ($payment->status === 'cancelled' || $payment->status === 'rejected') {
                $order->update(['status' => 'cancelled']);
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // ─── Helper: gerar PIX no Mercado Pago ───────────────────────────────────
    private function generatePix(Order $order, $user, array $cartItems): array
    {
        $client = new PaymentClient();

        $items = array_values(array_map(fn($item) => [
            'id'          => (string) $item['product_id'],
            'title'       => $item['name'],
            'quantity'    => $item['quantity'],
            'unit_price'  => (float) $item['price'],
            'currency_id' => 'BRL',
        ], $cartItems));

        $paymentData = [
            'transaction_amount' => (float) $order->total,
            'description'        => "Pedido #{$order->id} — Zilu Espumas",
            'payment_method_id'  => 'pix',
            'external_reference' => (string) $order->id,
            'payer'              => [
                'email'       => $user->email,
                'first_name'  => explode(' ', $user->name)[0],
                'last_name'   => implode(' ', array_slice(explode(' ', $user->name), 1)) ?: 'Cliente',
                'identification' => [
                    'type'   => 'CPF',
                    'number' => preg_replace('/\D/', '', $user->cnpj ?? '00000000000'),
                ],
            ],
            'additional_info' => [
                'items' => $items,
            ],
        ];

        $payment = $client->create($paymentData);

        return [
            'payment_id'    => (string) $payment->id,
            'preference_id' => (string) $order->id,
            'qr_code'       => $payment->point_of_interaction->transaction_data->qr_code ?? null,
            'qr_code_base64'=> $payment->point_of_interaction->transaction_data->qr_code_base64 ?? null,
        ];
    }
}