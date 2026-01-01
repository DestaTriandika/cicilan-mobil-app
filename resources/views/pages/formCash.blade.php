@extends('temp')
@section('content')

    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Transaksi Cash</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Transaksi</a></li>
                        <li class="breadcrumb-item" aria-current="page">Cash</li>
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
                        <h4>Data Pembayaran Cash</h4>
                        <span class="d-block m-t-5">
                            Berikut adalah daftar pembelian cash langsung oleh pelanggan.
                        </span>
                    </div>

                    <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                        data-bs-target="#modalCreateCash">
                        Tambah Cash
                    </button>
                </div>

                <div class="card-body table-border-style">
                    <div class="row mb-3">
                        <div class="col-6">
                            <form method="GET" action="">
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
                                    <a href="{{ route('cash.cetak', [
        'dari' => request('dari'),
        'sampai' => request('sampai'),
        'petugas' => request('petugas')
    ]) }}" class="btn btn-success btn-sm" target="_blank">
                                        Cetak
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped" id="table-cash">
                            <thead>
                                <tr>
                                    <th>Kode Cash</th>
                                    <th>Nama Pembeli</th>
                                    <th>Mobil</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Jumlah Bayar</th>
                                    <th>Petugas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bayarCash as $c)
                                    <tr>
                                        <td>{{ $c->Kode_cash }}</td>
                                        <td>{{ $c->pembeli->Nama_pembeli }}</td>
                                        <td>{{ $c->mobil->Merk }} {{ $c->mobil->Type }}</td>
                                        <td>{{ $c->Cash_tgl }}</td>
                                        <td>Rp {{ number_format($c->Cash_bayar, 0, ',', '.') }}</td>
                                        <td>{{ $c->petugas->nama_petugas }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#editCash{{ $c->Kode_cash }}">
                                                Edit
                                            </button>
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#deleteCash{{ $c->Kode_cash }}">
                                                Hapus
                                            </button>
                                            <a href="{{ route('cash.invoice', $c->Kode_cash) }}" class="btn btn-info btn-sm"
                                                target="_blank">
                                                Invoice
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editCash{{ $c->Kode_cash }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <form action="{{ route('cash.update', $c->Kode_cash) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Pembelian Cash</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <!-- Pembeli -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Pembeli</label>
                                                            <select name="Kode_pembeli" class="form-select" required>
                                                                <option value="">-- Pilih Pembeli --</option>
                                                                @foreach ($pembeli as $p)
                                                                    <option value="{{ $p->Kode_pembeli }}" {{ $p->Kode_pembeli == $c->Kode_pembeli ? 'selected' : '' }}>
                                                                        {{ $p->Nama_pembeli }} ({{ $p->KTP }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <!-- Mobil -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Mobil</label>
                                                            <select name="Kode_mobil" class="form-select" required>
                                                                <option value="">-- Pilih Mobil --</option>
                                                                @foreach ($mobil as $m)
                                                                    <option value="{{ $m->Kode_mobil }}" {{ $m->Kode_mobil == $c->Kode_mobil ? 'selected' : '' }}{{ $m->status == 'terjual' && $m->Kode_mobil != $c->Kode_mobil ? 'disabled' : '' }}>{{ $m->Merk }} {{ $m->Type }} -Rp
                                                                        {{ number_format($m->Harga_mobil, 0, ',', '.') }}{{ $m->status == 'terjual' && $m->Kode_mobil != $c->Kode_mobil ? '(Tidak Tersedia)' : '' }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <!-- Tanggal Beli -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal Beli</label>
                                                            <input type="date" name="Tgl_beli" class="form-control"
                                                                value="{{ $c->Tgl_beli }}" required>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                    </div>

                                                </div>
                                            </form>
                                        </div>
                                    </div>


                                    <!-- Modal Delete -->
                                    <div class="modal fade" id="deleteCash{{ $c->Kode_cash }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('cash.destroy', $c->Kode_cash) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Hapus Pelunasan Cash</h5>
                                                    </div>

                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menghapus pelunasan cash
                                                        <b>{{ $c->pembeli->Nama_pembeli }}</b>?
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

    <!-- Modal Create Cash -->
    <div class="modal fade" id="modalCreateCash" tabindex="-1">
        <div class="modal-dialog modal-md">
            <form action="{{ route('cash.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pembelian Cash</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Pilih Pembeli</label>
                            <select name="KTP" class="form-control" data-trigger id="choices-pembeli" required>
                                <option value="">Pilih Pembeli</option>
                                @foreach ($pembeli as $p)
                                    <option value="{{ $p->KTP }}">
                                        {{ $p->KTP }} - {{ $p->Nama_pembeli }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Pilih Mobil</label>
                            <select name="Kode_mobil" class="form-control" data-trigger id="choices-mobil" required>
                                <option value="">Pilih Mobil</option>
                                @foreach ($mobil as $m)
                                    <option value="{{ $m->Kode_mobil }}" {{ $m->status == 'tersedia' ? 'selected' : '' }} {{ $m->status == 'terjual' ? 'disabled' : '' }}>
                                        {{ $m->Merk }} {{ $m->Type }} - Rp {{ number_format($m->Harga_mobil, 0, ',', '.') }}
                                        {{ $m->status == 'terjual' ? '(Tidak Tersedia)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Tanggal Bayar</label>
                            <input type="date" name="Cash_tgl" class="form-control" value="{{ now()->toDateString() }}"
                                required readonly>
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
            // Inisialisasi Choices untuk select elements di halaman cash
            var selectElements = document.querySelectorAll('[data-trigger]');
            for (let i = 0; i < selectElements.length; i++) {
                let element = selectElements[i];
                new Choices(element, {
                    placeholderValue: 'Pilih opsi...',
                    searchPlaceholderValue: 'Cari...',
                    shouldSort: false,
                    itemSelectText: ''
                });
            }

            // Jika ada datatable, inisialisasi juga
            if (document.querySelector("#pc-dt-simple")) {
                const table = new simpleDatatables.DataTable("#pc-dt-simple");
            }
        });
    </script>

    @if (session('print_invoice'))
        <script>
            window.open("{{ route('cash.invoice', session('print_invoice')) }}", "_blank");
        </script>
    @endif

    <!-- Pastikan script ini dimuat -->
    <script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>

@endsection
