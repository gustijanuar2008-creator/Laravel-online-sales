@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h1>Checkout</h1>
<div class="checkout-layout">
    <div class="card">
        <h2>Data Pengiriman</h2>
        <form method="POST" action="{{ route('checkout.store') }}" novalidate>
            @csrf
            <label>Nama Penerima
                <input class="input" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required>
            </label>
            <label>Nomor Telepon / WA
                <input class="input" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required>
            </label>
            <label>Alamat Lengkap
                <textarea class="input" name="address" rows="3" required>{{ old('address', auth()->user()->address) }}</textarea>
            </label>
            <label>Layanan Ekspedisi
                <select name="shipping_service_id" required>
                    <option value="">-- Pilih Ekspedisi --</option>
                    @foreach($shippingServices as $service)
                        <option value="{{ $service->id }}" @selected(old('shipping_service_id') == $service->id)>
                            {{ $service->courier }} - {{ $service->service }} ({{ $service->eta }}) — Rp{{ number_format($service->cost, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </label>
            <button class="btn" style="margin-top:12px">Buat Pesanan</button>
        </form>
    </div>

    <div class="card">
        <h2>Ringkasan Belanja</h2>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>{{ $item['product']->name }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>Rp{{ number_format($item['lineTotal'], 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <hr>
        <p><strong>Subtotal Produk:</strong> Rp{{ number_format($subtotal, 2, ',', '.') }}</p>
        <p class="muted">Ongkos kirim akan ditambahkan otomatis sesuai layanan ekspedisi yang dipilih.</p>
    </div>
</div>
@endsection
