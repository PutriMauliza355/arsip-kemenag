@extends('layouts.main')

@section('content')

{{-- <div class="content-wrapper"> --}}
        <div class="page-header">
            <h3 class="page-title"> Arsip Dokumen </h3>
            <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Arsip Dokumen</li>
            </ol>
            </nav>
        </div>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('dokumen.lihat') }}">
                            <div class="row pb-4 mb-4 border-bottom align-items-center">
                                
                                {{-- Filter Kategori (Kiri) --}}
                                <div class="col-sm-6">
                                    <div class="input-group">
                                        <span class="input-group-text">Kategori</span>
                                        <select name="kategori" class="form-select" style="font-size: 14px;" onchange="this.form.submit()">
                                            <option value="">Semua Kategori</option>
                                            @foreach ($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                                    {{ $kategori->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Filter Tahun (Kanan) --}}
                                <div class="col-sm-6">
                                    <div class="input-group justify-content-end">
                                        <span class="input-group-text">Tahun</span>
                                        <select name="tahun" class="form-select" style="font-size: 14px;" onchange="this.form.submit()">
                                            <option value="">Semua Tahun</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}" {{ (isset($tahunFilter) && $tahunFilter == $year) ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Daftar Dokumen</h4>
                            <input type="text" id="searchInput" class="form-control" placeholder="Search" style="max-width: 250px;">
                        </div>
                        <table id="dataTable" class="table table-bordered table-striped">
                            <thead style="background-color: #b6d6b5;">
                                <tr>
                                    <th style="width: 5%;"> No </th>
                                    <th style="width: 15%;"> NIP</th>
                                    <th style="width: 15%;"> Nama Pegawai </th>
                                    <th> Unit Kerja</th>
                                    <th style="width: 5%;"> Tahun </th>
                                    <th> Nama Dokumen </th>
                                    <th style="width: 5%;"> File </th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($dokumens as $d)
                            <tr>
                                <td> {{ $loop->iteration }} </td>
                                <td> {{ $d->nip }} </td>
                                <td> {{ $d->nama_pegawai }} </td>
                                <td>{{ $d->unit_kerja }}</td>
                                <td>{{ $d->tahun }}</td>
                                <td>{{ $d->file_name }}</td>
                                <td> 
                                    <a href="{{ asset('storage/'.$d->file_path) }}" target="_blank">Lihat</a>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="mt-3">
                        {{ $dokumens->links() }}
                    </div>
                    </div>
                </div>
            </div>
        </div>

    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif 

@endsection