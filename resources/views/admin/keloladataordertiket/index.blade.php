@extends('layouts.master')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow-sm border-0 rounded-3">
                {{-- Header --}}
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="text-uppercase fw-bold mb-0 text-primary">Data transaksi tiket</h6>
                </div>

                {{-- Table --}}
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 ps-4">No</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Nama costumer</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">order date</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">metode pembayaran</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">status pembayaran</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">total amount</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tiket_orders as $to)
                                    <tr>
                                        <td class="ps-4">
                                            <p class="text-sm font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm text-dark mb-0 fw-semibold text-capitalize">{{ $to->user->name }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">{{ $to->order_date }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">{{ $to->payment_method }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">
                                                <span class="badge
                                                    {{ $to->payment_status == 'paid' ? 'bg-success' :
                                                       ($to->payment_status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                                    {{ ucfirst($to->payment_status) }}
                                                </span>
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">Rp {{ number_format($to->total_amount, 0, ',', '.') }}</p>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('admin.tiket_order.update', $to->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <select name="payment_status" onchange="this.form.submit()" class="form-select form-select-sm">
                                                    <option value="pending" {{ $to->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="paid" {{ $to->payment_status === 'paid' ? 'selected' : '' }}>Approved</option>
                                                    <option value="rejected" {{ $to->payment_status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <p class="text-secondary mb-0">Belum ada data transaksi.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
