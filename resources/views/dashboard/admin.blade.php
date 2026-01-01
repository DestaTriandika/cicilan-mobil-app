@extends('temp')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Dashboard</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                        <li class="breadcrumb-item" aria-current="page">Dashboard</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Dashboard Admin</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-sm-12">
            <!-- Statistik Utama -->
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h5 class="mb-1">Total Mobil</h5>
                                    <h2 class="text-primary mb-0">{{ $totalMobil }}</h2>
                                    <div class="mt-2">
                                        <span class="badge bg-light-success text-success me-2">
                                            Tersedia: {{ $tersedia }}
                                        </span>
                                        <span class="badge bg-light-danger text-danger">
                                            Terjual: {{ $terjual }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-car fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h5 class="mb-1">Total Pelanggan</h5>
                                    <h2 class="text-success mb-0">{{ $totalPembeli }}</h2>
                                    <p class="text-muted mb-0">Semua pembeli terdaftar</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-users fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h5 class="mb-1">Total Kredit</h5>
                                    <h2 class="text-info mb-0">{{ $totalKredit }}</h2>
                                    <p class="text-muted mb-0">Pengajuan kredit aktif</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-file-contract fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h5 class="mb-1">Pendapatan Bulan Ini</h5>
                                    <h2 class="text-warning mb-0">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                                    </h2>
                                    <p class="text-muted mb-0">Total pendapatan</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row Kedua -->
            <div class="row">
                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Cicilan Jatuh Tempo</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="row">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h3 class="text-primary mb-1">{{ $jatuhTempoCount }}</h3>
                                        <p class="text-muted mb-0">Jatuh Tempo Hari Ini</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div>
                                        <h3 class="text-danger mb-1">{{ $telatCount }}</h3>
                                        <p class="text-muted mb-0">Telat Bayar</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Pembayaran Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Pembeli</th>
                                            <th>Jumlah</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($latestPayments as $pay)
                                            <tr>
                                                <td>
                                                    <span
                                                        class="fw-semibold">{{ $pay->kredit->pembeli->Nama_pembeli ?? '-' }}</span>
                                                </td>
                                                <td class="text-success fw-semibold">
                                                    Rp {{ number_format($pay->Jumlah_cicilan, 0, ',', '.') }}
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ $pay->Tgl_cicilan }}</small>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center py-3">
                                                    <div class="text-muted">
                                                        <i class="fas fa-receipt fa-2x mb-2"></i>
                                                        <p>Belum ada pembayaran</p>
                                                    </div>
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

            <!-- Pengajuan Kredit Terbaru -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Pengajuan Kredit Terbaru</h5>
                            <a href="/transaksi-kredit" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Lihat Semua
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="15%">Kode Kredit</th>
                                            <th width="25%">Nama Pembeli</th>
                                            <th width="35%">Mobil</th>
                                            <th width="15%">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($latestKredit as $k)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-primary">{{ $k->Kode_kredit }}</span>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold">{{ $k->pembeli->Nama_pembeli ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    {{ $k->paket->mobil->Merk ?? '-' }} {{ $k->paket->mobil->Type ?? '' }}
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ $k->Tgl_kredit }}</small>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    <div class="text-muted">
                                                        <i class="fas fa-file-contract fa-2x mb-3"></i>
                                                        <p>Belum ada pengajuan kredit</p>
                                                    </div>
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
        <!-- [ sample-page ] end -->
    </div>
@endsection
