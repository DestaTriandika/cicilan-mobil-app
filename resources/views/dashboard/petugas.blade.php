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
                        <h2 class="mb-0">Dashboard Petugas</h2>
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
                                    <h5 class="mb-1">Pengajuan Hari Ini</h5>
                                    <h2 class="text-primary mb-0">{{ $pengajuanHariIni }}</h2>
                                    <p class="text-muted mb-0">Total pengajuan baru</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-file-alt fa-2x text-primary"></i>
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
                                    <h5 class="mb-1">Pembayaran Hari Ini</h5>
                                    <h2 class="text-success mb-0">Rp {{ number_format($pembayaranHariIni, 0, ',', '.') }}
                                    </h2>
                                    <p class="text-muted mb-0">Total pembayaran</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-money-bill-wave fa-2x text-success"></i>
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
                                    <h5 class="mb-1">Cicilan Jatuh Tempo</h5>
                                    <h2 class="text-warning mb-0">{{ $cicilanJatuhTempoHariIni }}</h2>
                                    <p class="text-muted mb-0">Perlu penagihan</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-calendar-exclamation fa-2x text-warning"></i>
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
                                    <h5 class="mb-1">Pelanggan Telat</h5>
                                    <h2 class="text-danger mb-0">{{ count($telatList) }}</h2>
                                    <p class="text-muted mb-0">Melebihi jatuh tempo</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Daftar Pelanggan Telat</h5>
                            <span class="badge bg-danger">{{ count($telatList) }}</span>
                        </div>
                        <div class="card-body">
                            @if(count($telatList))
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nama Pelanggan</th>
                                                <th>Jatuh Tempo</th>
                                                <th>Keterlambatan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($telatList as $t)
                                                <tr>
                                                    <td>
                                                        <span
                                                            class="fw-semibold">{{ $t['kredit']->pembeli->Nama_pembeli ?? '-' }}</span>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">{{ $t['due'] }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger">{{ $t['days'] }} hari</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('detail.index', $t['kredit']->Kode_kredit) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye me-1"></i>Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-check-circle fa-2x mb-3 text-success"></i>
                                        <p>Tidak ada pelanggan telat</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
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
                                        @forelse($recentPayments as $r)
                                            <tr>
                                                <td>
                                                    <span
                                                        class="fw-semibold">{{ $r->kredit->pembeli->Nama_pembeli ?? '-' }}</span>
                                                </td>
                                                <td class="text-success fw-semibold">
                                                    Rp {{ number_format($r->Jumlah_cicilan, 0, ',', '.') }}
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ $r->Tgl_cicilan }}</small>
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
        </div>
        <!-- [ sample-page ] end -->
    </div>
@endsection
