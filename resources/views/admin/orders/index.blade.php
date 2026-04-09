@extends('layouts.admin')

@section('title', 'Pedidos')
@section('page-title', 'Pedidos')

@section('content')
    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por cliente ou #pedido..."
               class="flex-1 min-w-48 px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        <select name="status" class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            <option value="">Todos os status</option>
            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Aguardando Pagamento</option>
            <option value="approved"  {{ request('status') === 'approved'  ? 'selected' : '' }}>Aprovado</option>
            <option value="shipping"  {{ request('status') === 'shipping'  ? 'selected' : '' }}>Enviando</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Finalizado</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
        </select>
        <button type="submit" class="bg-primary-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-primary-700 transition">
            Filtrar
        </button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.orders.index') }}" class="border border-gray-200 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-50 transition">
                Limpar
            </a>
        @endif
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4">#Pedido</th>
                    <th class="px-6 py-4">Cliente</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Data</th>
                    <th class="px-6 py-4">Ação</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm font-medium text-primary-600">
                            <a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-800">{{ $order->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $order->user->email }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-800">
                            R$ {{ number_format($order->total, 2, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $order->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $order->status === 'approved'  ? 'bg-blue-100 text-blue-700'    : '' }}
                                {{ $order->status === 'shipping'  ? 'bg-purple-100 text-purple-700': '' }}
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-700'  : '' }}
                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-700'      : '' }}
                            ">
                                {{ $order->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="text-sm text-primary-600 hover:underline font-medium">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">Nenhum pedido encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection