@extends('layouts.main')



@section('content')
<div class="page-header">
    <h3 class="page-title">  </h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kelola.lihat')}}">Dokumen</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ubah</li>
        </ol>
    </nav>
</div>
<div class="col-md-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <h4 class="card-title mb-2">Ubah Dokumen</h4>
            </div>
            <div class="mb-4 mt-4 border-bottom"></div>
            <form action="{{ route('kelola.update_dokumen', $dokumen->id) }}" method="POST" enctype="multipart/form-data" class="forms-sample">
                @csrf
                @method('PUT')

                {{-- NIP --}}
                <div class="form-group row">
                    <label for="nip" class="col-sm-3 col-form-label">NIP</label>
                    <div class="col-sm-9">
                        <input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $dokumen->nip) }}" required>
                        @error('nip')
                                <div class="invalid-feedback">
                                    Format NIP tidak sesuai
                                </div>
                            @enderror
                    </div>
                </div>

                {{-- Nama Pegawai --}}
                <div class="form-group row">
                    <label for="nama_pegawai" class="col-sm-3 col-form-label">Nama Pegawai</label>
                    <div class="col-sm-9">
                        <input type="text" name="nama_pegawai" id="nama_pegawai" class="form-control" value="{{ old('nama_pegawai', $dokumen->nama_pegawai) }}" required>
                    </div>
                </div>

                {{-- Unit Kerja --}}
                <div class="form-group row">
                    <label for="unit_kerja" class="col-sm-3 col-form-label">Unit Kerja</label>
                    <div class="col-sm-9">
                        <input type="text" name="unit_kerja" id="unit_kerja" class="form-control" value="{{ old('unit_kerja', $dokumen->unit_kerja) }}" required>
                    </div>
                </div>

                {{-- Tahun --}}
                <div class="form-group row">
                    <label for="tahun" class="col-sm-3 col-form-label">Tahun</label>
                    <div class="col-sm-9">
                        <input type="text" name="tahun" class="form-control date-own" value="{{ old('tahun', $dokumen->tahun) }}" required>
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="form-group row">
                    <label for="kategori_id" class="col-sm-3 col-form-label">Kategori</label>
                    <div class="col-sm-9">
                        <select name="kategori_id" id="kategori_id" class="form-control" required>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ $dokumen->kategori_id == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- File Dokumen --}}
                <div class="form-group row">
                    <label for="file" class="col-sm-3 col-form-label">File Dokumen (PDF)</label>
                    <div class="col-sm-9">
                        <input type="file" name="file" id="file" class="form-control" accept="application/pdf,image/jpeg,image/png">
                        <div class="mt-1"></div>
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti file</small><br>
                        <div class="mt-1"></div>
                        @if ($dokumen->file_path)
                            <a href="{{ asset('storage/'.$dokumen->file_path) }}" target="_blank" class="text-success text-medium"><span>Lihat File Lama</span></a>
                        @endif
                    </div>
                </div>

                <div class="form-group row justify-content-end">
                    <div class="col-auto">
                        <a href="{{ route('kelola.lihat')}}" class="btn btn-light mb-1 me-2">Kembali</a>
                        <button type="submit" class="btn btn-simpan me-2">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
