@extends('temp')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Kelola Paket Kredit</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Master</a></li>
                        <li class="breadcrumb-item" aria-current="page">Paket</li>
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
                        <h4>Data Paket Kredit</h4>
                        <span class="d-block m-t-5">Berikut adalah daftar paket kredit yang tersedia</span>
                    </div>

                    <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                        data-bs-target="#modalTambah">
                        Tambah Paket
                    </button>
                </div>
                <div class="card-body table-border-style">
                    <div class="table-responsive ">
                        <table class="table table-striped" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th>Kode Paket</th>
                                    <th>Mobil</th>
                                    <th>Uang Muka</th>
                                    <th>Jumlah Cicilan</th>
                                    <th>Bunga</th>
                                    <th>Nilai Cicilan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($paket as $p)
                                    <tr>
                                        <td>{{ $p->Kode_paket }}</td>
                                        <td>{{ $p->mobil->Merk }} {{ $p->mobil->Type }}
                                        <td>Rp{{ number_format($p->Uang_muka, 0, '.', '.') }}</td>
                                        <td>{{ $p->Paket_jumlah_cicilan }}</td>
                                        <td>{{ $p->Bunga }}%</td>
                                        <td>Rp{{ number_format($p->Nilai_cicilan, 0, '.', '.') }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalEdit{{ $p->Kode_paket }}">
                                                Edit
                                            </button>

                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalDelete{{ $p->Kode_paket }}">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit{{ $p->Kode_paket }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5>Edit Paket</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <form action="{{ route('kelola-paket.update', $p->Kode_paket) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label>Kode Paket</label>
                                                            <input type="text" value="{{ $p->Kode_paket }}" class="form-control"
                                                                disabled>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Mobil</label>
                                                            <select class="form-select" name="Kode_mobil">
                                                                @foreach ($mobil as $m)
                                                                    <option value="{{ $m->Kode_mobil }}" {{ $p->Kode_mobil == $m->Kode_mobil ? 'selected' : '' }}>
                                                                        {{ $m->Merk }} {{ $m->Type }} {{ $m->Harga_mobil }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Uang Muka</label>
                                                            <input type="number" name="Uang_muka" class="form-control"
                                                                value="{{ $p->Uang_muka }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Jumlah Cicilan</label>
                                                            <select name="Jumlah_cicilan" class="form-control">
                                                                <option value="12" {{ $p->Paket_jumlah_cicilan == '12' ? 'selected' : '' }}>1 Tahun</option>
                                                                <option value="24" {{ $p->Paket_jumlah_cicilan == '24' ? 'selected' : '' }}>2 Tahun</option>
                                                                <option value="36" {{ $p->Paket_jumlah_cicilan == '36' ? 'selected' : '' }}>3 Tahun</option>
                                                                <option value="48" {{ $p->Paket_jumlah_cicilan == '48' ? 'selected' : '' }}>4 Tahun</option>
                                                                <option value="60" {{ $p->Paket_jumlah_cicilan == '60' ? 'selected' : '' }}>5 Tahun</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Bunga</label>
                                                            <input type="number" name="Bunga" class="form-control"
                                                                value="{{ $p->Bunga }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        <button class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Delete -->
                                    <div class="modal fade" id="modalDelete{{ $p->Kode_paket }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('kelola-paket.destroy', $p->Kode_paket) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Hapus Paket Kredit</h5>
                                                    </div>

                                                    <div class="modal-body">
                                                        Yakin ingin menghapus Paket <b>{{ $p->Kode_paket }}</b>?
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


    {{-- Modal Tambah --}}
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5>Tambah Paket Kredit</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('kelola-paket.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Kode Paket</label>
                            <input type="text" name="Kode_paket" class="form-control" value="{{ $kodePaket }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label">Mobil</label>
                                <select class="form-control" data-trigger name="Kode_mobil" id="choices-single-default">
                                    @foreach ($mobil as $m)
                                        <option value="{{ $m->Kode_mobil }}">{{ $m->Merk . " " }}{{ $m->Type . " "}}{{ "Rp" . number_format($m->Harga_mobil, 0, ',', '.') }}</option>
                                    @endforeach
                                </select>
                        </div>

                        <div class="mb-3">
                            <label>Uang Muka</label>
                            <input type="number" name="Uang_muka" class="form-control" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label>Jumlah Cicilan</label>
                            <select name="Jumlah_cicilan" class="form-control">
                                <option value="12">1 Tahun</option>
                                <option value="24">2 Tahun</option>
                                <option value="36">3 Tahun</option>
                                <option value="48">4 Tahun</option>
                                <option value="60">5 Tahun</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Bunga</label>
                            <input type="number" name="Bunga" class="form-control" min="0" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button class="btn btn-primary">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const table = new simpleDatatables.DataTable("#pc-dt-simple");

            var genericExamples = document.querySelectorAll('[data-trigger]');
            for (i = 0; i < genericExamples.length; ++i) {
                var element = genericExamples[i];
                new Choices(element, {
                    placeholderValue: '',
                    searchPlaceholderValue: 'Cari Mobil'
                });
            }
        });
    </script>

    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
@endsection
