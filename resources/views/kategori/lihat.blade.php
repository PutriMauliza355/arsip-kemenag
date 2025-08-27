
@extends('layouts.main')

@section('content')

<div class="page-header">
    <h3 class="page-title"> Kelola Kategori </h3>
    <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"> Kategori</li>
    </ol>
    </nav>
</div>
@if (session('success'))
    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="row d-flex"> 
    <div class="col-sm-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tambah Kategori</h5>
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf 
                    <div class="form-group row mt-4">
                        <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama kategori" required>
                        </div>
                    </div>
                    <div class="form-group row justify-content-end"> 
                        <div class="col-auto">
                            <button type="submit" class="btn btn-simpan me-2">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card">
            <div class="card-body">
                <div>
                    <div class="row align-items-center mb-3">
                        <div class="col-md-6">
                            <h4 class="title-card mb-0">Daftar Kategori</h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <input type="text" id="searchInput" class="form-control w-80 d-inline-block" placeholder="Search">
                        </div>
                    </div>
                    <table id="dataTable"  class="table table-bordered mt-3">
                        <thead style="background-color: #b6d6b5;">
                            <tr>
                                <th width="10%">No</th>
                                <th width="90%">Nama Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategori as $i => $k)
                                <tr>
                                    <td>{{ $kategori->firstItem() + $i }}</td>
                                    <td>{{ $k->nama }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">Belum ada kategori</td></tr>
                            @endforelse
                        </tbody>
                    </table>    
                    <div class="mt-4">
                        {{ $kategori->links() }}
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        let alert = document.getElementById('success-alert');
        if (alert) {
            alert.classList.remove('show');
        }
    }, 3000); // 3 detik
</script>

@endsection