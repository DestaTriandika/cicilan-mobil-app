@extends('temp')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Kelola Kredit</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Transaksi</a></li>
                        <li class="breadcrumb-item" aria-current="page">Kredit</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- [ basic-table ] start -->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4>Data Kredit</h4>
                        <span class="d-block m-t-5">Berikut adalah daftar data kredit yang tercatat</span>
                    </div>
                    <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                        data-bs-target="#modalCreateKredit">
                        Tambah Kredit
                    </button>
                </div>
                <div class="card-body table-border-style">
                    <div class="row mb-3">
                        <div class="col-6">
                            <form method="GET">
                                <div class="d-flex">
                                    <!-- Dari -->
                                    <div class="input-group input-group-sm me-1">
                                        <span class="input-group-text">Dari</span>
                                        <input type="date" class="form-control" name="dari" value="{{ request('dari') }}">
                                    </div>

                                    <!-- Sampai -->
                                    <div class="input-group input-group-sm me-1">
                                        <span class="input-group-text">Sampai</span>
                                        <input type="date" class="form-control" name="sampai"
                                            value="{{ request('sampai') }}">
                                    </div>

                                    <!-- Petugas -->
                                    <div class="input-group input-group-sm me-1">
                                        <span class="input-group-text">Petugas</span>
                                        <select class="form-control" name="petugas">
                                            <option value="">Semua</option>
                                            @foreach ($petugasList as $p)
                                                <option value="{{ $p->id }}" {{ request('petugas') == $p->id ? 'selected' : '' }}>
                                                    {{ $p->nama_petugas }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Tombol Filter -->
                                    <button type="submit" class="btn btn-success btn-sm ms-1 round">
                                        Filter
                                    </button>

                                </div>
                            </form>
                        </div>
                        <div class="col-6">
                            @if (auth()->user()->hak === 'admin')
                                                    <div class="d-flex justify-content-end">
                                                        <a href="{{ route('kredit.cetak', [
                                    'dari' => request('dari'),
                                    'sampai' => request('sampai'),
                                    'petugas' => request('petugas')
                                ]) }}"
                                                            class="btn btn-success btn-sm" target="_blank">
                                                            Cetak
                                                        </a>
                                                    </div>
                            @endif
                        </div>
                    </div>
                    <div class="table-responsive ">
                        <table class="table table-striped" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th>Kode Kredit</th>
                                    <th>Pembeli</th>
                                    <th>Paket</th>
                                    <th>Mobil</th>
                                    <th>Tanggal</th>
                                    <th>Petugas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kredit as $k)
                                    <tr>
                                        <td>{{ $k->Kode_kredit }}</td>
                                        <td>{{ $k->pembeli->Nama_pembeli ?? '-' }}</td>
                                        <td>{{ $k->paket->Kode_paket}}</td>
                                        <td>{{ $k->paket->mobil->Merk }} {{ $k->paket->mobil->Type }}</td>
                                        <td>{{ $k->Tgl_kredit }}</td>
                                        <td>{{ $k->petugas->nama_petugas }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalEditKredit{{ $k->Kode_kredit }}">Edit</button>

                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalDeleteKredit{{ $k->Kode_kredit }}">Hapus</button>

                                            <a href="{{ route('detail.index', $k->Kode_kredit) }}" class="btn btn-info btn-sm">
                                                Detail
                                            </a>

                                            <a href="{{ route('kredit.akta', $k->Kode_kredit) }}" class="btn btn-primary btn-sm"
                                                target="_blank">
                                                Akta
                                            </a>

                                            <a href="{{ route('kredit.invoice', $k->Kode_kredit) }}"
                                                class="btn btn-secondary btn-sm" target="_blank">
                                                Invoice
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEditKredit{{ $k->Kode_kredit }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <form action="{{ route('kredit.update', $k->Kode_kredit) }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Edit Kredit</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <div class="mb-3">
                                                            <label>Pembeli</label>
                                                            <select name="KTP" class="form-control">
                                                                @foreach ($pembeli as $p)
                                                                    <option value="{{ $p->KTP }}" {{ $k->KTP == $p->KTP ? 'selected' : '' }}>{{ $p->Nama_pembeli }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Paket Kredit</label>
                                                            <select name="Kode_paket" class="form-control" required>
                                                                <option value="">Pilih Paket</option>
                                                                @foreach ($paket as $p)
                                                                    <option value="{{ $p->Kode_paket }}" {{ $k->Kode_paket == $p->Kode_paket ? 'selected' : '' }}>
                                                                        {{ $p->Kode_paket }} -
                                                                        {{ $p->mobil->Merk }} {{ $p->mobil->Type }} -
                                                                        Rp {{ number_format($p->mobil->Harga_mobil, 0, ',', '.') }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Tanggal Kredit</label>
                                                            <input type="date" name="Tgl_kredit" class="form-control"
                                                                value="{{ $k->Tgl_kredit }}" required>
                                                        </div>

                                                        {{-- File upload tetap seperti milikmu --}}
                                                        ...
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button class="btn btn-warning">Update</button>
                                                    </div>

                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Modal Delete -->
                                    <div class="modal fade" id="modalDeleteKredit{{ $k->Kode_kredit }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('kredit.destroy', $k->Kode_kredit) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Hapus Kredit</h5>
                                                    </div>

                                                    <div class="modal-body">
                                                        Apakah yakin ingin menghapus kredit <b>{{ $k->Kode_kredit }}</b>?
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button class="btn btn-danger">Hapus</button>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ basic-table ] end -->
    </div>

    <!-- Modal Create Kredit -->
    <div class="modal fade" id="modalCreateKredit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('kredit.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Transaksi Kredit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label>Kode Kredit</label>
                            <input type="text" name="Kode_kredit" class="form-control" value="{{ $nextKodeKredit }}"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label>KTP Pembeli</label>
                            <select name="KTP" class="form-control" data-trigger name="KTP" id="choices-pembeli">
                                <option value="">Pilih Pembeli</option>
                                @foreach ($pembeli as $beli)
                                    <option value="{{ $beli->KTP }}">
                                        {{ $beli->Nama_pembeli }} - {{ $beli->KTP }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Pilih Paket Kredit</label>
                            <select name="Kode_paket" class="form-control" data-trigger name="Kode_paket"
                                id="choices-paket">
                                <option value="">Pilih Paket</option>
                                @foreach ($paket as $p)
                                    <option value="{{ $p->Kode_paket }}" {{ $p->mobil->status == 'terjual' ? 'disabled' : '' }}>
                                        {{ $p->Kode_paket }} -
                                        {{ $p->mobil->Merk }} {{ $p->mobil->Type }} -
                                        Rp {{ number_format($p->mobil->Harga_mobil, 0, ',', '.') }}
                                        {{ $p->mobil->status == 'terjual' ? '(Tidak Tersedia)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Tanggal Kredit</label>
                            <input type="date" name="Tgl_kredit" value="{{ now()->toDateString() }}" readonly
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Upload Fotokopi KTP</label>
                            <input type="file" name="Fotokopi_KTP" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Upload Fotokopi KK</label>
                            <input type="file" name="Fotokopi_KK" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Upload Slip Gaji</label>
                            <input type="file" name="Fotokopi_slip_gaji" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Petugas Input</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->nama_petugas }}" disabled>
                            <input type="hidden" name="ID_petugas" value="{{ Auth::user()->id }}">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button class="btn btn-success">Simpan</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const table = new simpleDatatables.DataTable("#pc-dt-simple");

            // Inisialisasi Choices untuk select elements
            var genericExamples = document.querySelectorAll('[data-trigger]');
            for (i = 0; i < genericExamples.length; ++i) {
                var element = genericExamples[i];
                new Choices(element, {
                    placeholderValue: 'Pilih opsi...',
                    searchPlaceholderValue: 'Cari...',
                    shouldSort: false,
                    itemSelectText: '' // Hilangkan teks "Press to select"
                });
            }

            // Inisialisasi khusus untuk setiap select
            const choicesPembeli = new Choices('#choices-pembeli', {
                placeholderValue: 'Pilih pembeli...',
                searchPlaceholderValue: 'Cari nama atau KTP pembeli...',
                shouldSort: false,
                itemSelectText: ''
            });

            const choicesPaket = new Choices('#choices-paket', {
                placeholderValue: 'Pilih paket kredit...',
                searchPlaceholderValue: 'Cari merk, type, atau kode paket...',
                shouldSort: false,
                itemSelectText: ''
            });
        });
    </script>

    <script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>

    @if (session('open_invoice'))
        <script>
            window.open("{{ route('kredit.invoice', session('open_invoice')) }}", "_blank");
        </script>
    @endif

    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
@endsection
