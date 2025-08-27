@extends('layouts.app') Kalau pakai layout, atau hapus baris ini kalau tidak pakai --}}

{{-- @section('content') --}}
    <h1>Daftar Dokumen</h1>

    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <a href="{{ route('dokumen.create') }}">Tambah Dokumen</a>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Unit Kerja</th>
                <th>Tahun</th>
                <th>File</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dokumens as $dokumen)
                <tr>
                    <td>{{ $dokumen->kategori->nama }}</td>
                    <td>{{ $dokumen->nip }}</td>
                    <td>{{ $dokumen->nama_pegawai }}</td>
                    <td>{{ $dokumen->unit_kerja }}</td>
                    <td>{{ $dokumen->tahun }}</td>
                    <td><a href="{{ asset('storage/' . $dokumen->file_path) }}" target="_blank">Lihat</a></td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada dokumen.</td></tr>
            @endforelse
        </tbody>
    </table>
{{-- @endsection