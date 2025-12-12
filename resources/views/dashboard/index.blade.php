@extends('layouts.master') {{-- Pastikan ini sesuai dengan nama layout utama Anda --}}

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Catatan Keuangan</h1>
    </div>

    <div class="row">

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pemasukan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-plus-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pengeluaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-minus-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-12 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Sisa Saldo</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp{{ number_format($sisaSaldo, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Pemasukan & Pengeluaran per Kategori</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><span class="badge badge-success">Pemasukan</span></h6>
                            <ul class="list-group">
                                @forelse ($detailPemasukan as $item)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $item->kategori }}
                                        <span class="badge badge-success badge-pill">Rp{{ number_format($item->sum_total, 0, ',', '.') }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item">Belum ada data Pemasukan.</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><span class="badge badge-danger">Pengeluaran</span></h6>
                            <ul class="list-group">
                                @forelse ($detailPengeluaran as $item)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $item->kategori }}
                                        <span class="badge badge-danger badge-pill">Rp{{ number_format($item->sum_total, 0, ',', '.') }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item">Belum ada data Pengeluaran.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Pengeluaran Terbanyak (%)</h6>
                </div>
                <div class="card-body">
                    {{-- KANVAS DIAGRAM --}}
                    @if($totalPengeluaran > 0)
                        <div class="chart-pie pt-4 pb-2">
                            <canvas id="myPieChart"></canvas>
                        </div>
                        {{-- Legend Diagram --}}
                        <div class="mt-4 text-center small">
                            @foreach($pengeluaranTerbanyak as $item)
                                <span class="mr-2">
                                    {{-- Gunakan $chartBackgroundColors untuk warna legenda --}}
                                    <i class="fas fa-circle" style="color: {{ $chartBackgroundColors[$loop->index % count($chartBackgroundColors)] }}"></i> {{ $item['kategori'] }} ({{ $item['persentase'] }}%)
                                </span>
                            @endforeach
                        </div>
                    @else
                        {{-- Pesan jika data pengeluaran kosong --}}
                        <div class="text-center p-5">
                            <p>Belum ada data pengeluaran untuk ditampilkan dalam diagram.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        {{-- AKHIR Diagram Lingkaran --}}
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<script>
    @if($totalPengeluaran > 0)
    var ctx = document.getElementById("myPieChart");
    var myPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                data: @json($chartData),
                backgroundColor: @json($chartBackgroundColors),
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                callbacks: {
                    label: function(tooltipItem, data) {
                        var label = data.labels[tooltipItem.index] || '';
                        if (label) { label += ': '; }
                        var value = data.datasets[0].data[tooltipItem.index];
                        var percentage = (value / {{ $totalPengeluaran > 0 ? $totalPengeluaran : 1 }}) * 100;

                        var formatter = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0,
                        });

                        label += formatter.format(value) + ' (' + percentage.toFixed(1) + '%)';
                        return label;
                    }
                }
            },
            legend: { display: false },
            cutoutPercentage: 80,
        },
    });
    @endif
</script>
@endpush
