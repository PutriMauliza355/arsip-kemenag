<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Dokumen;

class DokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $dokumens = Dokumen::latest()->take(5)->get();
        return view('dashboard', compact('dokumens'));
    }

    public function lihat(Request $request)
    {

        // Ambil semua tahun unik untuk dropdown
        $years = Dokumen::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $kategoris = \App\Models\Kategori::orderBy('nama')->get();

        // Ambil filter tahun dari URL
        $tahunFilter = $request->input('tahun');
        $kategoriFilter = $request->input('kategori');

        // Query dasar: ambil dokumen + relasi kategori
        $query = Dokumen::with('kategori')->orderBy('tahun', 'desc');

        // Jika user pilih tahun, filter
        if ($tahunFilter) {
            $query->where('tahun', $tahunFilter);
        }

        if ($kategoriFilter) {
            $query->where('kategori_id', $kategoriFilter);
        }

        $dokumens = $query->paginate(10);
        // $dokumens = $query->paginate(10)->appends($request->query());
        return view('dokumen.lihat', compact('dokumens', 'years', 'kategoris', 'tahunFilter', 'kategoriFilter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('tambah', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'kategori_id'   => 'required|exists:kategoris,id',
            'nip'           => 'required|digits:18',
            'nama_pegawai'  => 'required|string',
            'unit_kerja'    => 'required|string',
            'tahun'         => 'required|digits:4|integer|min:2000',
            'file'          => 'required|file|mimes:pdf,jpeg,png,jpg|max:2048',
            ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName(); // nama asli
            $path = $file->store('dokumen', 'public'); // simpan di storage/app/public/dokumen

            Dokumen::create([
                'nip' => $request->nip,
                'nama_pegawai'  => $request->nama_pegawai,
                'unit_kerja'    => $request->unit_kerja,
                'tahun' => $request->tahun,
                'kategori_id' => $request->kategori_id,
                'file_path' => $path,
                'file_name' => $originalName,
                'tanggal_input' => now(),
            ]);
        }

        // return redirect()->route('dokumen.lihat')->with('success', 'Dokumen berhasil disimpan.');
        return redirect()->route('kelola.lihat')->with('success', 'Dokumen berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dokumen = Dokumen::findOrFail($id);
        $kategoris = Kategori::all();

        return view('kelola.edit', compact('dokumen', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $request->validate([
            'nip' => 'required|digits:18',
            'nama_pegawai' => 'required|string',
            'unit_kerja' => 'required|string',
            'tahun' => 'required|digits:4',
            'kategori_id' => 'required|exists:kategoris,id',
            'file' => 'nullable|mimes:pdf,jpeg,png,jpg|max:2048'
        ]);

        // Update data
        $dokumen->nip = $request->nip;
        $dokumen->nama_pegawai = $request->nama_pegawai;
        $dokumen->unit_kerja = $request->unit_kerja;
        $dokumen->tahun = $request->tahun;
        $dokumen->kategori_id = $request->kategori_id;

        // Update file jika ada
        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($dokumen->file_path && \Storage::exists('public/'.$dokumen->file_path)) {
                \Storage::delete('public/'.$dokumen->file_path);
            }

            // $path = $request->file('file')->store('dokumen', 'public');
            // $dokumen->file_path = $path;

            $file = $request->file('file');
            $path = $file->store('dokumen', 'public');
            $originalName = $file->getClientOriginalName();

            $dokumen->file_path = $path;
            $dokumen->file_name = $originalName;
        }

        $dokumen->save();
        return redirect()->route('kelola.lihat')->with('success', 'Dokumen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(string $id)
    // {
    //     //
    // }

    //Kelola dokumen 
    public function kelola_dokumen(Request $request)
    {
        $years = Dokumen::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $kategoris = \App\Models\Kategori::orderBy('nama')->get();

        $tahunFilter = $request->input('tahun');
        $kategoriFilter = $request->input('kategori');

        $query = Dokumen::with('kategori')->orderBy('tahun', 'desc');

        if ($tahunFilter) {
            $query->where('tahun', $tahunFilter);
        }
        if ($kategoriFilter) {
            $query->where('kategori_id', $kategoriFilter);
        }

        $dokumens = $query->paginate(10);

        return view('kelola.lihat', compact('dokumens', 'years', 'kategoris', 'tahunFilter', 'kategoriFilter'));
    }


    public function tambah_dokumen()
    {
        $kategoris = Kategori::orderBy('nama', 'asc')->get();
        return view('kelola.tambah', compact('kategoris'));
    }

    //Hapus dokumen
    public function hapus_dokumen($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        // Hapus file dari storage jika ada
        if ($dokumen->file_path && \Storage::exists('public/'.$dokumen->file_path)) {
            \Storage::delete('public/'.$dokumen->file_path);
        }

        // Hapus data dari database
        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }


}
