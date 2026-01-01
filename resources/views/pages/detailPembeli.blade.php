@extends('temp')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Detail Kredit</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('kredit.index') }}">Kredit</a></li>
                        <li class="breadcrumb-item" aria-current="page">Detail Kredit</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Detail Kredit - {{ $kredit->Kode_kredit }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Informasi Pembeli</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">KTP</label>
                                <input type="text" class="form-control bg-light" value="{{ $kredit->pembeli->KTP }}"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Nama Pembeli</label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $kredit->pembeli->Nama_pembeli }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Telepon</label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $kredit->pembeli->Telp_pembeli }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Status Kredit</label>
                                <div>
                                    @if($lunas)
                                        <span class="badge bg-success">LUNAS</span>
                                    @else
                                        <span class="badge bg-warning">BELUM LUNAS</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea class="form-control bg-light" rows="2"
                                    readonly>{{ $kredit->pembeli->Alamat_pembeli }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Dokumen</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#modalEditDokumen">
                        <i class="fas fa-edit me-1"></i>Edit Dokumen
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="document-item">
                                <label class="form-label fw-semibold d-block mb-3">Fotokopi KTP</label>
                                @if ($kredit->Fotokopi_KTP)
                                    <a href="{{ asset('storage/' . $kredit->Fotokopi_KTP) }}" target="_blank"
                                        class="d-inline-block">
                                        <img src="{{ asset('storage/' . $kredit->Fotokopi_KTP) }}" alt="KTP"
                                            class="document-image" width="120" height="80">
                                    </a>
                                    <div class="mt-2">
                                        <small class="text-muted">Klik untuk melihat full size</small>
                                    </div>
                                @else
                                    <div class="text-muted py-3">
                                        <i class="fas fa-file-image fa-2x mb-2 d-block"></i>
                                        <span>Dokumen tidak tersedia</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="document-item">
                                <label class="form-label fw-semibold d-block mb-3">Fotokopi KK</label>
                                @if ($kredit->Fotokopi_KK)
                                    <a href="{{ asset('storage/' . $kredit->Fotokopi_KK) }}" target="_blank"
                                        class="d-inline-block">
                                        <img src="{{ asset('storage/' . $kredit->Fotokopi_KK) }}" alt="KK"
                                            class="document-image" width="120" height="80">
                                    </a>
                                    <div class="mt-2">
                                        <small class="text-muted">Klik untuk melihat full size</small>
                                    </div>
                                @else
                                    <div class="text-muted py-3">
                                        <i class="fas fa-file-image fa-2x mb-2 d-block"></i>
                                        <span>Dokumen tidak tersedia</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="document-item">
                                <label class="form-label fw-semibold d-block mb-3">Fotokopi Slip Gaji</label>
                                @if ($kredit->Fotokopi_slip_gaji)
                                    <a href="{{ asset('storage/' . $kredit->Fotokopi_slip_gaji) }}" target="_blank"
                                        class="d-inline-block">
                                        <img src="{{ asset('storage/' . $kredit->Fotokopi_slip_gaji) }}" alt="Slip Gaji"
                                            class="document-image" width="120" height="80">
                                    </a>
                                    <div class="mt-2">
                                        <small class="text-muted">Klik untuk melihat full size</small>
                                    </div>
                                @else
                                    <div class="text-muted py-3">
                                        <i class="fas fa-file-image fa-2x mb-2 d-block"></i>
                                        <span>Dokumen tidak tersedia</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Informasi Kredit -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Kredit</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Kode Kredit</label>
                                <input type="text" class="form-control bg-light" value="{{ $kredit->Kode_kredit }}"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Kode Paket</label>
                                <input type="text" class="form-control bg-light" value="{{ $kredit->paket->Kode_paket }}"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Tanggal Kredit</label>
                                <input type="text" class="form-control bg-light" value="{{ $kredit->Tgl_kredit }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Mobil</label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $kredit->paket->mobil->Merk }} {{ $kredit->paket->mobil->Type }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Uang Muka</label>
                                <input type="text" class="form-control bg-light" value="Rp{{ number_format($kredit->paket->Uang_muka, 0, '.', '.') }}"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Nilai Cicilan</label>
                                <input type="text" class="form-control bg-light" value="Rp{{ number_format($kredit->paket->Nilai_cicilan, 0, '.', '.') }}"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">Tenor</label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $kredit->paket->Paket_jumlah_cicilan }} Bulan" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Ringkasan Cicilan</h5>
                    @if(!$lunas)
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
                            <i class="fas fa-money-bill-wave me-1"></i>Bayar Cicilan
                        </button>
                    @else
                        <span class="badge bg-success fs-6">LUNAS</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-1 text-muted small">Total Cicilan</p>
                                <h4 class="mb-0 text-primary">{{ $kredit->paket->Paket_jumlah_cicilan }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-1 text-muted small">Cicilan Dibayar</p>
                                <h4 class="mb-0 text-success">
                                    {{ $kredit->paket->Paket_jumlah_cicilan - $cicilan_sisa_ke }}
                                </h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-1 text-muted small">Sisa Cicilan</p>
                                <h4 class="mb-0 text-warning">{{ $cicilan_sisa_ke }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-1 text-muted small">Sisa Harga</p>
                                <h4 class="mb-0 text-danger">{{ $cicilan_sisa_harga }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Riwayat Pembayaran Cicilan</h5>
                    @if (auth()->user()->hak === 'admin')
                        <a href="{{ route('detail.cetak', $kredit->Kode_kredit) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-print me-1"></i>Cetak Riwayat
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="pc-dt-simple">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah Cicilan</th>
                                    <th>Cicilan ke</th>
                                    <th>Sisa Cicilan</th>
                                    <th>Sisa Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cicilan as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->Tgl_cicilan }}</td>
                                        <td class="fw-semibold">Rp{{ number_format($data->Jumlah_cicilan, 0, '.', '.') }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $data->Cicilan_ke }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">{{ $data->Cicilan_sisa_ke }}</span>
                                        </td>
                                        <td class="fw-semibold">Rp{{ number_format($data->Cicilan_sisa_harga, 0, '.', '.')}}</td>
                                        <td>
                                            <a href="{{ route('invoice.cicilan', $data->Kode_cicilan) }}" target="_blank"
                                                class="btn btn-sm btn-success">
                                                <i class="fas fa-file-invoice"></i> Invoice
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-receipt fa-2x mb-3"></i>
                                                <p>Belum ada riwayat pembayaran cicilan</p>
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

    <!-- Modal Create Cicilan -->
    <div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <form action="{{ route('trans.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                        <h5 class="mb-3">Tambah Pembayaran Cicilan</h5>
                        <div class="mb-3">
                            <label>Bayar Berapa Kali</label>
                            <input type="number" name="jumlah_bayar" class="form-control" min="1" value="1">
                        </div>

                        <div class="mb-3">
                            <label>Kode Cicilan</label>
                            <input type="text" class="form-control" value="{{ $nextKodeCicilan }}" readonly>
                        </div>

                        <div class="mb-5">
                            <label>Tanggal</label>
                            <input type="date" name="Tgl_cicilan" class="form-control" value="{{ now()->toDateString() }}">
                        </div>

                        <div class="row mb-3">
                            <div class="form-group col-4">
                                <label>Cicilan ke</label>
                                <input type="text" class="form-control" value="{{ $cicilan_ke }}" readonly>
                            </div>
                            <div class="form-group col-4">
                                <label>Cicilan sisa ke</label>
                                <input type="text" class="form-control" name="Cicilan_sisa_ke"
                                    value="{{ $cicilan_sisa_ke }}" readonly>
                            </div>
                            <div class="form-group col-4">
                                <label>Cicilan sisa harga</label>
                                <input type="text" class="form-control" name="Cicilan_sisa_harga"
                                    value="{{ $cicilan_sisa_harga }}" readonly>
                            </div>
                        </div>

                        <input type="hidden" name="Jumlah_cicilan" value="{{ $kredit->paket->Paket_jumlah_cicilan }}">
                        <input type="hidden" name="Kode_kredit" value="{{ $kredit->Kode_kredit }}">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-success">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Dokumen -->
    <div class="modal fade" id="modalEditDokumen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('kredit.update', $kredit->Kode_kredit) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Dokumen Kredit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Fotokopi KTP -->
                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label class="form-label fw-semibold">Fotokopi KTP</label>
                                    <div class="document-upload-area">
                                        @if ($kredit->Fotokopi_KTP)
                                            <div class="current-file mb-2">
                                                <small class="text-success">File saat ini:</small>
                                                <div class="d-flex align-items-center mt-1">
                                                    <img src="{{ asset('storage/' . $kredit->Fotokopi_KTP) }}" alt="KTP Current"
                                                        class="current-thumbnail me-2" width="40" height="30">
                                                    <span class="file-name small">{{ basename($kredit->Fotokopi_KTP) }}</span>
                                                </div>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="Fotokopi_KTP"
                                            accept=".jpg,.jpeg,.png,.pdf,.webp">
                                        <small class="form-text text-muted">Format: JPG, PNG, PDF, WEBP (Max: 2MB)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Fotokopi KK -->
                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label class="form-label fw-semibold">Fotokopi KK</label>
                                    <div class="document-upload-area">
                                        @if ($kredit->Fotokopi_KK)
                                            <div class="current-file mb-2">
                                                <small class="text-success">File saat ini:</small>
                                                <div class="d-flex align-items-center mt-1">
                                                    <img src="{{ asset('storage/' . $kredit->Fotokopi_KK) }}" alt="KK Current"
                                                        class="current-thumbnail me-2" width="40" height="30">
                                                    <span class="file-name small">{{ basename($kredit->Fotokopi_KK) }}</span>
                                                </div>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="Fotokopi_KK"
                                            accept=".jpg,.jpeg,.png,.pdf,.webp">
                                        <small class="form-text text-muted">Format: JPG, PNG, PDF, WEBP (Max: 2MB)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Fotokopi Slip Gaji -->
                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label class="form-label fw-semibold">Fotokopi Slip Gaji</label>
                                    <div class="document-upload-area">
                                        @if ($kredit->Fotokopi_slip_gaji)
                                            <div class="current-file mb-2">
                                                <small class="text-success">File saat ini:</small>
                                                <div class="d-flex align-items-center mt-1">
                                                    <img src="{{ asset('storage/' . $kredit->Fotokopi_slip_gaji) }}"
                                                        alt="Slip Gaji Current" class="current-thumbnail me-2" width="40"
                                                        height="30">
                                                    <span
                                                        class="file-name small">{{ basename($kredit->Fotokopi_slip_gaji) }}</span>
                                                </div>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="Fotokopi_slip_gaji"
                                            accept=".jpg,.jpeg,.png,.pdf,.webp">
                                        <small class="form-text text-muted">Format: JPG, PNG, PDF, WEBP (Max: 2MB)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update Dokumen</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if (session('open_invoice_cicilan'))
        <a id="autoInvoiceCicilan" href="{{ route('invoice.cicilan', session('open_invoice_cicilan')) }}" target="_blank"
            style="display:none;">
        </a>

        <script>
            window.onload = function () {
                document.getElementById('autoInvoiceCicilan').click();
            };
        </script>
    @endif


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const table = new simpleDatatables.DataTable("#pc-dt-simple");
        });
    </script>

    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
@endsection
