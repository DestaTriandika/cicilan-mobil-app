@extends('temp')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Bayar Kredit</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">Master</a></li>
                        <li class="breadcrumb-item" aria-current="page">Bayar Kredit</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- [ basic-table ] start -->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <form action="{{ route('trans.store') }}" method="POST">
                        @csrf
                        <div class="modal-content">
                            <h5 class="mb-3">Tambah Pembayaran Cicilan</h5>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Kode Cicilan</label>
                                    <input type="text" name="Kode_cicilan" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Pembeli</label>
                                    <input type="text" class="form-control" value="{{ $kredit->pembeli->Nama_pembeli }}" readonly>
                                    <input type="hiddnen" name="Kode_kredit" class="form-control" value="{{ $kredit->Kode_kredit}}">
                                </div>

                                <div class="mb-5">
                                    <label>Tanggal</label>
                                    <input type="date" name="Tgl_cicilan" class="form-control" value="{{ now()->toDateString() }}" readonly>
                                </div>

                                <div class="row mb-3">
                                    <div class="form-group col-4">
                                        <label>Cicilan ke</label>
                                        <input type="text" class="form-control" name="Cicilan_ke" value="{{ $cicilan_ke }}" readonly>
                                    </div>
                                    <div class="form-group col-4">
                                        <label>Cicilan sisa ke</label>
                                        <input type="text" class="form-control" name="Cicilan_sisa_ke" value="{{ $cicilan_sisa_ke }}" readonly>
                                    </div>
                                    <div class="form-group col-4">
                                        <label>Cicilan sisa harga</label>
                                        <input type="text" class="form-control" name="Cicilan_sisa_harga" value="{{ $cicilan_sisa_harga }}" readonly>
                                    </div>
                                </div>

                                <input type="hidden" name="Jumlah_cicilan" value="{{ $kredit->paket->Paket_jumlah_cicilan }}">

                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-success">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- [ basic-table ] end -->
    </div>
@endsection
