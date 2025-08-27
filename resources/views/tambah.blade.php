
    <div class="container">
        <h1>Input Dokumen Arsip</h1>

        {{-- Tampilkan error validasi jika ada --}}
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form input --}}
        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="kategori_id">Kategori</label>

                {{-- 👉 Tambahkan link di sini --}}
                <a href="{{ route('kategori.create') }}" target="_blank" style="margin-left: 10px; font-size: 0.9em;">+ Tambah Kategori</a>

                <select name="kategori_id" required>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="nip">NIP</label>
                <input type="text" name="nip" id="nip" value="{{ old('nip') }}" required>
            </div>

            <div>
                <label for="nama_pegawai">Nama Pegawai</label>
                <input type="text" name="nama_pegawai" id="nama_pegawai" value="{{ old('nama_pegawai') }}" required>
            </div>

            <div>
                <label for="unit_kerja">Unit Kerja</label>
                <input type="text" name="unit_kerja" id="unit_kerja" value="{{ old('unit_kerja') }}" required>
            </div>

            <div>
                <label for="tahun">Tahun</label>
                <input type="number" name="tahun" id="tahun" value="{{ old('tahun') }}" required>
            </div>

            <div>
                <label for="file">File Dokumen (PDF)</label>
                <input type="file" name="file" id="file" accept="application/pdf" required>
            </div>

            <div>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </div>

