@extends('layouts.main')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
  <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
    <h2 class="text-2xl font-bold text-blue-800 mb-6 text-center">Checkout Membership</h2>

    {{-- Informasi Paket --}}
    <div class="bg-blue-50 p-5 rounded-lg mb-6">
      <h3 class="text-xl font-semibold text-blue-700 mb-2">{{ $plan->nama }}</h3>
      <p class="text-gray-700">Durasi: {{ $plan->durasi_perbulan }} bulan</p>
      <p class="text-gray-700 mb-2">Diskon: {{ $plan->discount_percent }}%</p>
      <p class="font-semibold text-gray-900 text-lg">
        Total Bayar: Rp {{ number_format($plan->harga, 0, ',', '.') }}
      </p>
    </div>

    {{-- Form Pembayaran --}}
    <form action="{{ route('membershiporder.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
      @csrf
      <input type="hidden" name="id_mp" value="{{ $plan->id }}">

      <select id="payment_method" name="payment_method" class="w-full border rounded-lg px-4 py-2 bg-white text-gray-800 focus:ring focus:ring-blue-200" required>
        <option value="">Pilih Metode Pembayaran</option>
        <option value="bank_transfer">Transfer Bank</option>
        <option value="gopay">GOPAY</option>
        <option value="qris">QRIS</option>
      </select>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Upload Bukti Pembayaran</label>
  <input type="file" id="payment_proof" name="payment_proof" accept="image/*" class="w-full border rounded-lg px-4 py-2">
        <p class="text-sm text-gray-500 mt-1">Upload bukti transfer (format: JPG, PNG)</p>
      </div>

      <div class="text-center">
        <button type="submit"
          class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
          Konfirmasi Pembayaran
        </button>
      </div>
    </form>

    <div class="mt-8 text-sm text-gray-600 border-t pt-4">
      <p>💡 Setelah mengirim bukti pembayaran, admin akan memverifikasi dan mengaktifkan status membership Anda.</p>
    </div>
  </div>
</div>
<script>
document.getElementById('payment_method').addEventListener('change', function() {
  const proof = document.getElementById('payment_proof');
  if (this.value === 'bank_transfer') {
    proof.required = true;
  } else {
    proof.required = false;
  }
});
</script>

@endsection
