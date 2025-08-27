@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h3 class="page-title">Detail Karyawan</h3>
            <div class="card card-body p-0">
                <table class="table table-striped">
                    <tr>
                        <th width="25%">ID</th>
                        <th width="10px">:</th>
                        <td>{{ $karyawan->id}}</td>
                    </tr>

                    <tr>
                        <th width="25%">NIP</th>
                        <th width="10px">:</th>
                        <td>{{ $karyawan->nip}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Nama</th>
                        <th width="10px">:</th>
                        <td>{{ $karyawan->nama}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Jabatan</th>
                        <th width="10px">:</th>
                        <td>{{ $karyawan->jabatan}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Terdaftar Pada</th>
                        <th width="10px">:</th>
                        <td>{{ $karyawan->created_at->isoFormat('DD MMM Y HH:mm')}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Diperbaharui Pada</th>
                        <th width="10px">:</th>
                        <td>{{ $karyawan->updated_at->isoFormat('DD MMM Y HH:mm')}}</td>
                    </tr>
                </table>

            </div>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">
                    <span class="ti ti-arrow-left me-1"></span>
                    Kembali
                </a>

                <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-primary">
                    <span class="ti ti-pencil me-1"></span>
                    Edit
                </a>
            </div>
        </div>
    </div>
@endsection