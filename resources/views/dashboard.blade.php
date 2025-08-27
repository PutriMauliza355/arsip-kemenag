@extends('layouts.main')

@section('content')

    <div class="page-header">
        <h3 class="page-title">
        <span class="page-title-icon  text-white me-2" 
        style="background: -webkit-gradient(linear, left top, right top, from(#6dad6b), to(#6dad6b));">
            <i class="mdi mdi-home"></i>
        </span> Dashboard
        </h3>
        <nav aria-label="breadcrumb">
        <ul class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
            <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
            </li>
        </ul>
        </nav>
    </div>

    <div class="d-flex flex-wrap" style="overflow-x: auto; margin: 0px;">
       <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="card-dashboard gradient-blue">
                <!-- Konten atas -->
                <div class="top-content">
                    <h4 class="mb-1 fw-bold">{{ $totalDokumen }}</h4>
                    <p class="mb-0">Total Dokumen</p>
                    <div class="icon-circle">
                        <i class="mdi mdi-file-document-box-multiple text-white fs-4"></i>
                    </div>
                </div>
                <!-- Bagian bawah -->
                <div class="bottom-bar">
                    <i class="mdi mdi-database text-white me-2"></i>
                    <span class="text-small">
                        Pada {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="card-dashboard gradient-green">
                <!-- Konten atas -->
                <div class="top-content">
                    <h4 class="mb-1 fw-bold">{{ $totalKategori }}</h4>
                    <p class="mb-0">Total Kategori</p>
                    <div class="icon-circle">
                        <i class="mdi mdi-folder-multiple text-white fs-4"></i>
                    </div>
                </div>

                <!-- Bagian bawah -->
                <div class="bottom-bar">
                    <i class="mdi mdi-shape text-white me-2"></i>
                    <span class="text-small">
                        Kategori digunakan
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="card-dashboard gradient-orange-pink">
                <div class="top-content">
                    <h4 class="mb-1 fw-bold">{{ $totalDokumenTahunIni }}</h4>
                    <p class="mb-0">Dokumen Tahun Ini</p>
                    <div class="icon-circle">
                        <i class="mdi mdi-calendar-text text-white fs-4"></i>
                    </div>
                </div>
                <div class="bottom-bar">
                    <i class="mdi mdi-calendar-star text-white me-2"></i>
                    <span class="text-small">{{ \Carbon\Carbon::now()->translatedFormat('Y') }}</span>
                </div>
            </div>
        </div>
   
        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="card-add">
                <!-- Kolom kiri -->
                <div class="left-content">
                    <h5>Tambah Arsip</h5>
                    <hr>
                    <p class="mb-0 text-muted mt-2">Tambah arsip dokumen digital</p>
                </div>
                <!-- Kolom kanan (ikon) -->
                <div class="right-icon">
                    <a href="{{ route('kelola.simpan_dokumen') }}">
                        <i class="mdi mdi-folder-plus-outline text-white fs-3"></i>
                    </a>
                </div>
            </div>
        </div>
        </div>
        <div class="row">
    <!-- Card Dokumen Terbaru -->
    
    <div class="row mt-4">

    </div>
    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mt-0">Dokumen Terbaru</h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th style="width: 15%;"> NIP</th>
                                <th style="width: 15%;"> Nama Pegawai </th>
                                <th> Unit Kerja</th>
                                <th> Nama Dokumen </th>
                                <th style="width: 5%;"> File </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dokumens as $d)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $d->nip }}</td>
                                <td>{{ $d->nama_pegawai }}</td>
                                <td>{{ $d->unit_kerja }}</td>
                                <td>{{ $d->file_name }}</td>
                                <td><a href="{{ asset('storage/'.$d->file_path) }}" target="_blank">Lihat</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body d-flex flex-column justify-content-center align-items-center" style="min-height: 200px;">
                    <h5>Jumlah Dokumen per Kategori</h5>
                    <div class="mb-4"></div>
                    <canvas id="kategoriChart" style="max-width: 200px; max-height: 200px;"></canvas>
                </div>
            </div>
        </div>
    </div>        

<script src="{{ asset('template/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

{{-- <script>
    var xValues = {!! json_encode($labels) !!}; // kategori dari controller
    var yValues = {!! json_encode($counts) !!}; // jumlah file
    var barColors = [
        'rgb(255, 99, 132)',
        'rgb(54, 162, 235)',
        'rgb(255, 205, 86)'
    ];

    new Chart("kategoriChart", {
        type: "doughnut",
        data: {
            labels: xValues,
            datasets: [{
                backgroundColor: barColors,
                borderColor: "#fff",
                borderWidth: 2,
                data: yValues
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'bottom',
                labels: {
                    fontColor: '#555',
                    fontSize: 12
                }
            },
        }
    });
</script> --}}

<script>
    var ctx = document.getElementById("kategoriChart").getContext("2d");

    // Gradient biru
    var gradientBlue = ctx.createLinearGradient(0, 0, 200, 0);
    gradientBlue.addColorStop(0, '#90caf9');
    gradientBlue.addColorStop(1, '#047edf');

    // Gradient hijau-toska
    var gradientGreen = ctx.createLinearGradient(0, 0, 200, 0);
    gradientGreen.addColorStop(0, '#84d9d2');
    gradientGreen.addColorStop(1, '#07cdae');

    // Gradient orange-pink
    var gradientOrangePink = ctx.createLinearGradient(0, 0, 200, 0);
    gradientOrangePink.addColorStop(0, '#ffbf96');
    gradientOrangePink.addColorStop(1, '#fe7096');

    var xValues = {!! json_encode($labels) !!};
    var yValues = {!! json_encode($counts) !!};

    new Chart(ctx, {
        type: "doughnut",
        data: {
            labels: xValues,
            datasets: [{
                backgroundColor: [
                    gradientGreen,
                    gradientBlue,
                    gradientOrangePink
                ],
                borderColor: "#fff",
                borderWidth: 2,
                data: yValues
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'bottom',
                labels: {
                    fontColor: '#555',
                    fontSize: 12
                }
            }
        }
    });
</script>
@endsection




