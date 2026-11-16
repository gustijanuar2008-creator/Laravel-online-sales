@extends('layouts.app')
@section('title', 'Detail Pesanan ' . $order->code)
@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Pesanan {{ $order->code }}</h1>
    <a class="btn btn-light" href="{{ route('orders.index') }}">← Kembali ke Riwayat</a>
</div>

<div class="checkout-layout">
    <div class="card">
        <h2>Informasi Pengiriman</h2>
        <p><strong>Status:</strong> <span class="badge {{ $order->status }}">{{ strtoupper($order->status) }}</span></p>
        <p><strong>Waktu Pesan:</strong> {{ $order->ordered_at->format('d-m-Y H:i') }}</p>
        <p><strong>Penerima:</strong> {{ $order->recipient_name }} ({{ $order->phone }})</p>
        <p><strong>Alamat:</strong> {{ $order->address }}</p>
        <p><strong>Ekspedisi:</strong> {{ $order->shipping_courier }} - {{ $order->shipping_service }} ({{ $order->shipping_eta }})</p>
    </div>

    <div class="card">
        <h2>Rincian Pembayaran</h2>
        <p><strong>Subtotal Produk:</strong> Rp{{ number_format($order->subtotal, 2, ',', '.') }}</p>
        <p><strong>Ongkos Kirim:</strong> Rp{{ number_format($order->shipping_cost, 2, ',', '.') }}</p>
        <hr>
        <h3>Total Bayar: Rp{{ number_format($order->grand_total, 2, ',', '.') }}</h3>
    </div>
</div>

<div class="card" style="margin-top:18px">
    <h2>Daftar Barang</h2>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>Rp{{ number_format($item->price, 2, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp{{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
