@extends('layouts.master') {{-- Pastikan ini sesuai dengan nama layout utama Anda --}}

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Transaksi (ID: {{ $transaksi->id }})</h1>

    <div class="card shadow mb-4">
        <div class="card-body">

            {{-- Form mengarah ke method update dengan mengirimkan ID transaksi --}}
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Digunakan untuk spoofing method PUT --}}

                <div class="form-group">
                    <label for="tgl_transaksi">Tanggal Transaksi</label>
                    <input
                        type="date"
                        class="form-control @error('tgl_transaksi') is-invalid @enderror"
                        id="tgl_transaksi"
                        name="tgl_transaksi"
                        {{-- Menggunakan data lama (old) jika ada error, jika tidak, gunakan data dari objek transaksi --}}
                        value="{{ old('tgl_transaksi', $transaksi->tgl_transaksi) }}"
                        required>
                    @error('tgl_transaksi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_transaksi">Jenis Transaksi</label>
                    <select
                        class="form-control @error('jenis_transaksi') is-invalid @enderror"
                        id="jenis_transaksi"
                        name="jenis_transaksi"
                        required>
                        <option value="">Pilih Jenis</option>
                        {{-- Cek apakah jenis_transaksi Masuk atau Keluar --}}
                        <option value="Masuk" {{ old('jenis_transaksi', $transaksi->jenis_transaksi) == 'Masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="Keluar" {{ old('jenis_transaksi', $transaksi->jenis_transaksi) == 'Keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                    @error('jenis_transaksi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select
                        class="form-control @error('kategori') is-invalid @enderror"
                        id="kategori"
                        name="kategori"
                        required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategoris as $kategori)
                            {{-- Cek kategori mana yang sedang dipilih --}}
                            <option
                                value="{{ $kategori->nama_kategori }}"
                                {{ old('kategori', $transaksi->kategori) == $kategori->nama_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nominal">Nominal (Rp)</label>
                    <input
                        type="number"
                        class="form-control @error('nominal') is-invalid @enderror"
                        id="nominal"
                        name="nominal"
                        value="{{ old('nominal', $transaksi->nominal) }}"
                        required min="1">
                    @error('nominal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea
                        class="form-control @error('keterangan') is-invalid @enderror"
                        id="keterangan"
                        name="keterangan">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Perbarui Transaksi
                </button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
