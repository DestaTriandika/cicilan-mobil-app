@extends('temp')
@section('content')

    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Kelola Mobil</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Master</a></li>
                        <li class="breadcrumb-item">Mobil</li>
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
                        <h4>Data Mobil</h4>
                        <span class="d-block m-t-5">Berikut adalah daftar mobil yang tersedia</span>
                    </div>
                    @if (auth()->user()->hak === 'admin')
                        <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                            data-bs-target="#modalTambah">
                            Tambah Mobil
                        </button>
                    @endif
                </div>

                <div class="card-body table-border-style">
                    <div class="table-responsive ">
                        <table class="table table-striped" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th>Kode Mobil</th>
                                    <th>Merk</th>
                                    <th>Type</th>
                                    <th>Warna</th>
                                    <th>Harga Mobil</th>
                                    <th>Gambar</th>
                                    <th>Status</th>
                                    @if (auth()->user()->hak === 'admin')
                                        <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($mobil as $m)
                                    <tr>
                                        <td>{{ $m->Kode_mobil }}</td>
                                        <td>{{ $m->Merk }}</td>
                                        <td>{{ $m->Type }}</td>
                                        <td>{{ $m->Warna }}</td>
                                        <td>Rp{{ number_format($m->Harga_mobil, 0, ',', '.') }}</td>

                                        <td>
                                            @if($m->Gambar)
                                                <img src="{{ asset('gambar_mobil/' . $m->Gambar) }}" width="80" class="rounded">
                                            @else
                                                <span class="text-muted">Tidak ada</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($m->status == 'tersedia')
                                                <span class="badge bg-light-success">Tersedia</span>
                                            @else
                                                <span class="badge bg-light-danger">Tidak Tersedia</span>
                                            @endif
                                        </td>
                                        @if (auth()->user()->hak === 'admin')
                                            <td>
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#modalEdit{{ $m->Kode_mobil }}">
                                                    Edit
                                                </button>

                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#modalDelete{{ $m->Kode_mobil }}">
                                                    Hapus
                                                </button>
                                            </td>
                                        @endif
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit{{ $m->Kode_mobil }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5>Edit Mobil</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <form action="{{ route('kelola-mobil.update', $m->Kode_mobil) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-body">

                                                        <div class="mb-3">
                                                            <label>Kode Mobil</label>
                                                            <input type="text" value="{{ $m->Kode_mobil }}" class="form-control"
                                                                disabled>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Merk</label>
                                                            <input type="text" name="Merk" value="{{ $m->Merk }}"
                                                                class="form-control" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Type</label>
                                                            <input type="text" name="Type" value="{{ $m->Type }}"
                                                                class="form-control" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Warna</label>
                                                            <input type="text" name="Warna" value="{{ $m->Warna }}"
                                                                class="form-control" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Harga Mobil</label>
                                                            <input type="number" name="Harga_mobil"
                                                                value="{{ $m->Harga_mobil }}" class="form-control" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Gambar</label>
                                                            <input type="file" name="Gambar" class="form-control">
                                                            <small class="text-muted">Kosongkan jika tidak ingin
                                                                mengganti</small><br>

                                                            <img src="{{ asset('gambar_mobil/' . $m->Gambar) }}" width="150"
                                                                class="mt-2 rounded">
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
                                    <div class="modal fade" id="modalDelete{{ $m->Kode_mobil }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('kelola-mobil.destroy', $m->Kode_mobil) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Hapus Mobil</h5>
                                                    </div>

                                                    <div class="modal-body">
                                                        Yakin ingin menghapus mobil <b>{{ $m->Merk }}</b>?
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
    </div>

    <!-- Modal Tambah Mobil -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5>Tambah Mobil</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('kelola-mobil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <div class="mb-3">
                            <label>Kode Mobil</label>
                            <input type="text" name="Kode_mobil" class="form-control" value="{{ $kode_mobil }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label>Merk</label>
                            <input type="text" name="Merk" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Type</label>
                            <input type="text" name="Type" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Warna</label>
                            <input type="text" name="Warna" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Harga Mobil</label>
                            <input type="number" name="Harga_mobil" class="form-control" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label>Gambar Mobil</label>
                            <input type="file" name="Gambar" class="form-control" required>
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
            new simpleDatatables.DataTable("#pc-dt-simple");
        });
    </script>

    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>

@endsection
