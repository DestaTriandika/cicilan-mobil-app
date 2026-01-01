@extends('temp')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Kelola Petugas</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Master</a></li>
                        <li class="breadcrumb-item" aria-current="page">Petugas</li>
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
                        <h4>Data Petugas</h4>
                        <span class="d-block m-t-5">Berikut adalah daftar data petugas yang tercatat</span>
                    </div>

                    <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                        data-bs-target="#modalCreatePetugas">
                        Tambah Petugas
                    </button>
                </div>

                <div class="card-body table-border-style">
                    <div class="table-responsive ">
                        <table class="table table-striped" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Hak</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($petugas as $p)
                                    <tr>
                                        <td>{{ $p->nama_petugas }}</td>
                                        <td>{{ $p->username }}</td>
                                        <td>{{ $p->hak }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalEditPetugas{{ $p->id }}">
                                                Edit
                                            </button>

                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalPasswordPetugas{{ $p->id }}">
                                                Ganti Password
                                            </button>
                                            @if ($p->hak == 'petugas')
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#modalDeletePetugas{{ $p->id }}">
                                                    Hapus
                                                </button>
                                            @endif
                                        </td>

                                        </td>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="modalEditPetugas{{ $p->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <form action="{{ route('kelola-petugas.update', $p->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5>Edit Petugas</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label>Nama</label>
                                                                <input type="text" name="Nama_petugas" class="form-control"
                                                                    value="{{ $p->Nama_petugas }}" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label>Username</label>
                                                                <input type="text" name="Username" class="form-control"
                                                                    value="{{ $p->Username }}" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label>Hak</label>
                                                                <select name="Hak" class="form-control" required>
                                                                    <option value="admin" {{ $p->Hak == 'admin' ? 'selected' : '' }}>Admin</option>
                                                                    <option value="petugas" {{ $p->Hak == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn btn-warning">Update</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>


                                        {{-- Moda Ganti Password --}}
                                        <div class="modal fade" id="modalPasswordPetugas{{ $p->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <form action="{{ route('petugas.password', $p->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5>Ganti Password</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label>Password Baru</label>
                                                                <input type="password" name="Password" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn btn-info">Ganti</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>


                                        {{-- Modal Delete --}}
                                        <div class="modal fade" id="modalDeletePetugas{{ $p->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <form action="{{ route('kelola-petugas.destroy', $p->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5>Hapus Petugas</h5>
                                                        </div>

                                                        <div class="modal-body">
                                                            Apakah Anda yakin ingin menghapus petugas
                                                            <b>{{ $p->Nama_petugas }}</b>?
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
    <div class="modal fade" id="modalCreatePetugas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('kelola-petugas.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Petugas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="Nama_petugas" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="Username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="Password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Hak</label>
                            <select name="Hak" class="form-control" required>
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const table = new simpleDatatables.DataTable("#pc-dt-simple");
        });
    </script>

    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
@endsection
