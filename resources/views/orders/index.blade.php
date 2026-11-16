@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')
<h1>Riwayat Pesanan</h1>
@if($orders->isEmpty())
    <div class="card">Belum ada pesanan. <a href="{{ route('shop.index') }}">Mulai belanja.</a></div>
@else
    <div class="card">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->ordered_at->format('d-m-Y H:i') }}</td>
                        <td>Rp{{ number_format($order->grand_total, 2, ',', '.') }}</td>
                        <td><span class="badge {{ $order->status }}">{{ strtoupper($order->status) }}</span></td>
                        <td><a class="btn btn-light" href="{{ route('orders.show', $order) }}">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    </div>
@endif
@endsection
