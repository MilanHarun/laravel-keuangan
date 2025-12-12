@extends('layouts.master') {{-- Pastikan ini sesuai dengan nama layout utama Anda --}}

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Daftar Transaksi Keuangan</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah Transaksi</span>
            </a>
        </div>
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $transaksi->jenis_transaksi == 'Masuk' ? 'success' : 'danger' }}">
                                    {{ $transaksi->jenis_transaksi }}
                                </span>
                            </td>
                            <td>{{ $transaksi->kategori }}</td>
                            <td>{{ $transaksi->keterangan }}</td>
                            <td class="text-right">Rp{{ number_format($transaksi->nominal, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data transaksi. Silakan tambahkan transaksi baru.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
    {{-- Tambahkan inisialisasi DataTables jika Anda menggunakannya --}}
    {{-- <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script> --}}
@endpush
