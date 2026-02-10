<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;



class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Siswa::all();
        return view('siswa.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $kelas = Kelas::all(); // ambil semua data kelas

    return view('siswa.create', compact('kelas'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'nama_siswa' => 'required',
            'jurusan' => 'required',
        ]);

        Siswa::create([
        'kelas_id' => $request->kelas_id,
        'nis' => $request->nis,
        'nama_siswa' => $request->nama_siswa,
        'jenis_kelamin' => $request->jenis_kelamin,
        'jurusan' => $request->jurusan,
        'tanggal_lahir' =>$request->tanggal_lahir,
        'alamat' =>$request->alamat,
        'email' =>$request->email,
        'no_telepon' =>$request->no_telepon,

        ]);
        return redirect()->route('siswa.index')->with('success', 'Siswa Berhasil Ditambahkan.');
    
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
    $siswa = Siswa::findOrFail($id); // ← INI YANG KURANG
    $kelas = Kelas::all();

    return view('siswa.edit', compact('siswa', 'kelas'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'jurusan' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'kelas_id' => $request->kelas_id,
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jurusan' => $request->jurusan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'no_telepon' =>$request->no_telepon,
        ]);
        return redirect()->route('siswa.index')->with('success', 'Siswa Berhasil Diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa Berhasil Dihapus.');    
    }
}
