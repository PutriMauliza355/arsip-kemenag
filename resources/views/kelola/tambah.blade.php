
@extends('layouts.main')

@section('content')

{{-- <div class="content-wrapper"> --}}
    <div class="page-header">
        <h3 class="page-title">  </h3>
        <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kelola.lihat')}}">Dokumen</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
        </nav>
    </div>
    @if (session('success'))
        <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }} Data berhasil ditambahkan
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex flex-column justify-content-center mb-0">
                        <h4 class="card-title mb-2">Tambah Dokumen Baru</h4>
                        <p class="card-description mb-0"> Formulir untuk menambahkan dokumen pegawai </p>
                    </div>
                </div>
                <div class="mb-4 mt-4 border-bottom"></div>
                <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data" class="forms-sample">
                @csrf
                    {{-- NIP --}}
                    <div class="form-group row">
                        <label for="nip" class="col-sm-3 col-form-label">NIP</label>
                        <div class="col-sm-9">
                            <input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip') }}" placeholder="Masukkan NIP" required>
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
                            <input type="text" name="nama_pegawai" id="nama_pegawai" class="form-control" value="{{ old('nama_pegawai') }}" placeholder="Masukkan Nama Pegawai" required>
                        </div>
                    </div>
                    {{-- Unit Kerja --}}
                    <div class="form-group row">
                        <label for="unit_kerja" class="col-sm-3 col-form-label">Unit Kerja</label>
                        <div class="col-sm-9">
                            <input type="text" name="unit_kerja" id="unit_kerja" class="form-control" value="{{ old('unit_kerja') }}" placeholder="Masukkan Unit Kerja" required>
                        </div>
                    </div>
                    {{-- Tahun --}}
                    <div class="form-group row">
                        <label for="tahun" class="col-sm-3 col-form-label">Tahun</label>
                        <div class="col-sm-9">
                            <input type="text" name="tahun" class="form-control date-own"  value="{{ old('tahun') }}" placeholder="Pilih Tahun" required>
                        </div>
                    </div>
                    {{-- Kategori --}}
                    <div class="form-group row">
                        <label for="kategori_id" class="col-sm-3 col-form-label">Kategori</label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <select name="kategori_id" id="kategori_id" class="form-control" required>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- File Dokumen --}}
                    <div class="form-group row">
                        <label for="file" class="col-sm-3 col-form-label">File Dokumen (PDF)</label>
                        <div class="col-sm-9">
                            <input type="file" name="file" id="file" class="form-control" accept="application/pdf,image/jpeg,image/png" required>
                        </div>
                    </div>
                    {{-- Tombol --}}
                   <div class="form-group row justify-content-end"> 
                        <div class="col-auto">
                            <a href="{{ route('kelola.lihat')}}" class="btn btn-light mb-1 me-2">Kembali</a>
                            <button type="submit" class="btn btn-simpan me-2">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    
<style>

/* override bootstrap .active */
.datepicker table tr td.active,
.datepicker table tr td.active:hover,
.datepicker table tr td.active:focus,
.datepicker table tr td.active.active {
    background-color: #51B56D !important;
    color: #fff !important;
    border-radius: 6px;
    box-shadow: none !important;
}

.datepicker .datepicker-years .year.active,
.datepicker .datepicker-years .year.active:hover,
.datepicker .datepicker-years .year.active:focus,
.datepicker .datepicker-years .year.active.active {
    background-color: #51B56D !important;
    color: #fff !important;
}

.datepicker .datepicker-years .year.focused {
    background-color: #51B56D !important;
    color: #fff !important;
}

    /* Warna hover saat pilih tahun */
    .datepicker-years .year:hover {
        background-color: #e6f4ea; /* hijau muda */
        color: #000;
    }

    /* Warna teks default tahun */
    .datepicker-years .year {
        color: #333;
    }
</style>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script>
    $('.date-own').datepicker({
        minViewMode: 2,
        format: 'yyyy',
        autoclose: true
    });
</script>

<script>
        // Tunggu 3 detik (3000ms), lalu hilangkan alert
        setTimeout(function() {
            let alert = document.getElementById('success-alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                alert.style.display = 'none';
            }
        }, 20000); // 3 detik
    </script>

@endsection



 