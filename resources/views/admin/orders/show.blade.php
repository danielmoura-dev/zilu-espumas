@extends('layouts.admin')

@section('title', 'Pedido #' . $order->id)
@section('page-title', 'Pedido #' . $order->id)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Coluna principal --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Itens do pedido --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Itens do Pedido</h3>
                </div>
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase border-b border-gray-100">
                            <th class="px-6 py-3">Produto</th>
                            <th class="px-6 py-3">Qtd.</th>
                            <th class="px-6 py-3">Preço Unit.</th>
                            <th class="px-6 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->product_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-gray-200">
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-sm font-semibold text-gray-800 text-right">Total:</td>
                            <td class="px-6 py-4 text-base font-bold text-primary-700">R$ {{ number_format($order->total, 2, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Endereço de entrega --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Endereço de Entrega</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p><strong>Contato:</strong> {{ $order->address->contact_name }}</p>
                    <p><strong>Endereço:</strong> {{ $order->address->street }}, {{ $order->address->number }}</p>
                    <p><strong>Bairro:</strong> {{ $order->address->neighborhood }}</p>
                    <p><strong>Cidade/UF:</strong> {{ $order->address->city }}/{{ $order->address->state }}</p>
                    @if($order->address->reference)
                        <p><strong>Referência:</strong> {{ $order->address->reference }}</p>
                    @endif
                    @if($order->interstate_shipping)
                        <p class="mt-2 text-purple-600 font-medium">⚡ Frete Interestadual (A combinar)</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Alterar status --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Status do Pedido</h3>
                <div class="mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        {{ $order->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $order->status === 'approved'  ? 'bg-blue-100 text-blue-700'    : '' }}
                        {{ $order->status === 'shipping'  ? 'bg-purple-100 text-purple-700': '' }}
                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-700'  : '' }}
                        {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-700'      : '' }}
                    ">
                        {{ $order->statusLabel() }}
                    </span>
                </div>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-3">
                    @csrf @method('PATCH')
                    <select name="status"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="pending"   {{ $order->status === 'pending'   ? 'selected' : '' }}>Aguardando Pagamento</option>
                        <option value="approved"  {{ $order->status === 'approved'  ? 'selected' : '' }}>Aprovado</option>
                        <option value="shipping"  {{ $order->status === 'shipping'  ? 'selected' : '' }}>Enviando</option>
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Finalizado</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                    <button type="submit"
                            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 rounded-xl transition text-sm">
                        Atualizar Status
                    </button>
                </form>
            </div>

            {{-- Dados do cliente --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Dados do Cliente</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p><strong>Nome:</strong> {{ $order->user->name }}</p>
                    <p><strong>E-mail:</strong> {{ $order->user->email }}</p>
                    @if($order->user->phone)
                        <p><strong>Telefone:</strong> {{ $order->user->phone }}</p>
                    @endif
                    @if($order->user->cnpj)
                        <p><strong>CNPJ:</strong> {{ $order->user->cnpj }}</p>
                    @endif
                    @if($order->user->company_name)
                        <p><strong>Empresa:</strong> {{ $order->user->company_name }}</p>
                    @endif
                </div>
            </div>

            {{-- Pagamento --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Pagamento</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p><strong>Método:</strong> PIX</p>
                    @if($order->mp_payment_id)
                        <p><strong>ID MP:</strong> {{ $order->mp_payment_id }}</p>
                    @endif
                    <p><strong>Data:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <a href="{{ route('admin.orders.index') }}"
               class="block text-center border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium px-6 py-3 rounded-xl transition text-sm">
                ← Voltar para Pedidos
            </a>
        </div>
    </div>
@endsection