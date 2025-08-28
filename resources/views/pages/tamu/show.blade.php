@extends('layouts.app')

@section('title', 'Detail Tamu')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h3 class="page-title">Detail Tamu</h3>
            <div class="card card-body p-0">
                <table class="table table-striped">
                    <tr>
                        <th width="25%">ID</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->id}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Nama</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->nama}}</td>
                    </tr>

                    <tr>
                        <th width="25%">No Telepon</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->telp}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Email</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->email}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Alamat</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->alamat}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Asal Instansi</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->asal_instansi}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Karyawan yang ditemui</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->karyawan->nama}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Keperluan</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->keperluan}}</td>
                    </tr>

                    <tr>
                        <th width="25%">Berkunjung Pada</th>
                        <th width="10px">:</th>
                        <td>{{ $tamu->created_at->isoFormat('DD MMM Y HH:mm')}}</td>
                    </tr>

                </table>

            </div>

            
                <a href="{{ route('tamu.index') }}" class="btn btn-secondary">
                    <span class="ti ti-arrow-left"></span>
                    Kembali
                </a>

                
           
        </div>
    </div>
@endsection