@extends('temp')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Kelola Pembeli</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Master</a></li>
                        <li class="breadcrumb-item" aria-current="page">Pembeli</li>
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
                        <h4>Data Pembeli</h4>
                        <span class="d-block m-t-5">Berikut adalah daftar data pembeli yang tercatat</span>
                    </div>
                    <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                        data-bs-target="#modalTambah">
                        Tambah Pembeli
                    </button>
                </div>
                <div class="card-body table-border-style">
                    <div class="table-responsive ">
                        <table class="table table-striped" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pembeli as $p)
                                    <tr>
                                        <td>{{ $p->Nama_pembeli }}</td>
                                        <td>{{ $p->Alamat_pembeli }}</td>
                                        <td>{{ $p->Telp_pembeli }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalEdit{{ $p->KTP }}">
                                                Edit
                                            </button>

                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalDelete{{ $p->KTP }}">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit{{ $p->KTP }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5>Edit Mobil</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <form action="{{ route('kelola-pembeli.update', $p->KTP) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label>No KTP</label>
                                                            <input type="text" name="KTP" class="form-control" maxlength="16"
                                                                min="0" value="{{ $p->KTP }}" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Nama Pembeli</label>
                                                            <input type="text" name="Nama_pembeli" value="{{ $p->Nama_pembeli }}" class="form-control"
                                                                required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Alamat</label>
                                                            <input type="text" name="Alamat_pembeli" class="form-control" value="{{ $p->Alamat_pembeli }}"
                                                                required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Telepon</label>
                                                            <input type="number" name="Telp_pembeli" class="form-control" value="{{ $p->Telp_pembeli }}"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Delete -->
                                    <div class="modal fade" id="modalDelete{{ $p->KTP }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('kelola-pembeli.destroy', $p->KTP) }}" method="POST">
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
                    <h5>Tambah Pembeli</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('kelola-pembeli.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>No KTP</label>
                            <input type="text" name="KTP" class="form-control" maxlength="16" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="Nama_pembeli" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <input type="text" name="Alamat_pembeli" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Telepon</label>
                            <input type="number" name="Telp_pembeli" class="form-control" min="0" required>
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
        });
    </script>

    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
@endsection
