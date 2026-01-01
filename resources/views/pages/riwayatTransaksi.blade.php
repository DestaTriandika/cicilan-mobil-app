@extends('temp')
@section('content')
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Riwayat</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0)">Master</a></li>
                            <li class="breadcrumb-item" aria-current="page">Riwayat</li>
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
                            <h4>Riwayat Pembayaran Kredit</h4>
                            <span class="d-block m-t-5">Berikut adalah daftar data pembayar kredit yang tercatat</span>
                        </div>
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
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('riwayat.cetak', [
        'dari' => request('dari'),
        'sampai' => request('sampai'),
        'petugas' => request('petugas')
    ]) }}" class="btn btn-success btn-sm" target="_blank">
                                        Cetak
                                    </a>

                                </div>
                            </div>
                        </div>
                        <div class="table-responsive ">
                            <table class="table table-striped" id="pc-dt-simple">
                                <thead>
                                    <tr>
                                        <th>Kode Kredit</th>
                                        <th>Nama</th>
                                        <th>Tanggal</th>
                                        <th>Jumlah Cicilan</th>
                                        <th>Cicilan ke</th>
                                        <th>Cicilan Sisa Ke</th>
                                        <th>Cicilan Sisa Harga</th>
                                        <th>Petugas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bayarCicilan as $data)
                                        <tr>
                                            <td>{{ $data->kredit->Kode_kredit }}</td>
                                            <td>{{ $data->kredit->pembeli->Nama_pembeli }}</td>
                                            <td>{{ $data->Tgl_cicilan }}</td>
                                            <td>Rp{{ number_format($data->Jumlah_cicilan, 0, '.', '.') }}</td>
                                            <td>{{ $data->Cicilan_ke }}</td>
                                            <td>{{ $data->Cicilan_sisa_ke }}</td>
                                            <td>Rp{{ number_format($data->Cicilan_sisa_harga, 0, '.', '.') }}</td>
                                            <td>{{ $data->petugas->nama_petugas }}</td>
                                            <td>
                                                <a href="{{ route('detail.index', $data->Kode_kredit) }}"
                                                    class="btn btn-info btn-sm">
                                                    Detail
                                                </a>
                                                <a href="{{ route('invoice.cicilan', $data->Kode_cicilan) }}" target="_blank"
                                                    class="btn btn-sm btn-success">
                                                    <i class="fas fa-file-invoice"></i> Invoice
                                                </a>
                                            </td>

                                            </td>
                                            <!-- Modal Edit -->
                                            <div class="modal fade" id="modalEditPetugas{{ $data->Kode_cicilan }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('trans.update', $data->Kode_cicilan) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5>Edit Cicilan</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label>Nama</label>
                                                                    <input type="text" name="Nama_petugas" class="form-control"
                                                                        value="" required>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label>Username</label>
                                                                    <input type="text" name="Username" class="form-control" value=""
                                                                        required>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button class="btn btn-warning">Update</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>


                                            {{-- Modal Delete --}}
                                            <div class="modal fade" id="modalDeletePetugas" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <form action="" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5>Hapus Petugas</h5>
                                                            </div>

                                                            <div class="modal-body">
                                                                Apakah Anda yakin ingin menghapus petugas
                                                                <b></b>?
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button class="btn btn-danger">Hapus</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ basic-table ] end -->
        </div>

        <!-- Modal Create -->
        <!-- <div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md">
                        <form action="{{ route('trans.store') }}" method="POST">
                            @csrf
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Pembayaran Cicilan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Kode Cicilan</label>
                                        <input type="text" name="Kode_cicilan" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Pembeli</label>
                                        <select name="Kode_kredit" class="form-control">
                                            @foreach ($kredit as $k)
                                                <option value="{{ $k->Kode_kredit }}">{{ $k->Kode_kredit }} -
                                                    {{ $k->pembeli->Nama_pembeli }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label>Tanggal</label>
                                        <input type="date" name="Tgl_cicilan" class="form-control" required>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-success">Simpan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> -->
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const table = new simpleDatatables.DataTable("#pc-dt-simple");
            });
        </script>

        <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
@endsection
