@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid">

        <div class="card shadow-lg border-0 rounded-3 mt-3">
            <div class="card-header text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Tambah Tiket Tersedia</h5>
                <a href="{{ route('tikettersedia.index') }}" class="btn btn-light btn-sm">Kembali</a>
            </div>

            <div class="card-body">
                <form action="{{ route('tikettersedia.store') }}" method="POST">
                    @csrf

                    {{-- Dropdown Pertandingan --}}
                    <div class="mb-3">
                        <label class="form-label">Pertandingan (Tanggal)</label>
                        <select name="id_pertandingan" class="form-select @error('id_pertandingan') is-invalid @enderror">
                            <option value="">-- Pilih Pertandingan --</option>
                            @foreach($pertandingans as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->tim_home }} vs {{ $p->tim_away }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">Silakan pilih Pertandingan</div>
                    </div>

                    {{-- Dropdown Kategori --}}
                    <div class="mb-3">
                        <label class="form-label">Kategori Tiket</label>
                        <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">masukan kategori</div>
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" step="0.01" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}">
                        <div class="invalid-feedback">masukan harga</div>
                    </div>

                    {{-- Stok --}}
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok') }}">
                        <div class="invalid-feedback">masukan stok</div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
@endsection
