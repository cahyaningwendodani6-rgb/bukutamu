@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Form Tamu</h3>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <form action="{{ route('form.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control">
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nomor Telepon</label>
                <input type="text" name="telp" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Karyawan yang Ditemui</label>
                <input type="text" name="karyawan_id" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Asal Instansi</label>
                <input type="text" name="asal_instansi" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label>Keperluan</label>
            <textarea name="keperluan" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
