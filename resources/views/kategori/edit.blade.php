@extends('layouts.master') {{-- Pastikan ini sesuai dengan nama layout utama Anda --}}

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Kategori: {{ $kategori->nama_kategori }}</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulir Edit Kategori</h6>
        </div>
        <div class="card-body">

            {{-- Form akan mengarah ke method update di controller --}}
            <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
                @csrf
                @method('PUT') {{-- Digunakan untuk spoofing method PUT/PATCH --}}

                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input
                        type="text"
                        class="form-control @error('nama_kategori') is-invalid @enderror"
                        id="nama_kategori"
                        name="nama_kategori"
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        required>

                    @error('nama_kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Perbarui Kategori
                </button>

                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>

</div>
@endsection
