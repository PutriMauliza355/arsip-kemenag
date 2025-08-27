@extends('layouts.main')

@section('content')
    <div class="page-header">
        <h3 class="page-title"> Kelola Dokumen </h3>
        <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dokumen</li>
        </ol>
        </nav>
    </div>
    <div class="d-flex mb-3">
        <a href="{{ route('kelola.tambah_dokumen') }}" class="btn btn-simpan">+ Dokumen Baru</a>
    </div>

    @if (session('success'))
        <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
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
                    <div class="table-responsive">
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
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($dokumens as $d)
                        <tr>
                            <td>{{ $dokumens->firstItem() + $loop->index }}</td>
                            <td> {{ $d->nip }} </td>
                            <td> {{ $d->nama_pegawai }} </td>
                            <td>{{ $d->unit_kerja }}</td>
                            <td>{{ $d->tahun }}</td>
                            <td>{{ $d->file_name }}</td>
                            <td> 
                                <a href="{{ asset('storage/'.$d->file_path) }}" target="_blank">Lihat</a>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <form action="{{route('kelola.hapus_dokumen', $d->id)}}" method="POST" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')
                                        <button type="submit" class="btn btn-inverse-danger btn-icon me-2">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </form>
                                    {{-- Disini fitur untuk ubah--}}
                                    <a href="{{ route('kelola.edit_dokumen', $d->id) }}" class="btn btn-inverse-warning btn-icon d-flex justify-content-center align-items-center">
                                        <i class="mdi mdi-border-color"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div class="mt-3">
                        {{ $dokumens->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Script auto-hide alert --}}
    <script>
        // Tunggu 3 detik (3000ms), lalu hilangkan alert
        setTimeout(function() {
            let alert = document.getElementById('success-alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                alert.style.display = 'none';
            }
        }, 3000); // 3 detik
    </script>

@endsection
