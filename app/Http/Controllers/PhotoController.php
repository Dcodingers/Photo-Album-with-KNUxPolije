<?php

namespace App\Http\Controllers;

use App\Models\Photo; // Kita butuh "perantara" ke database
use Illuminate\Http\Request; // Kita butuh ini untuk mengambil data dari form

class PhotoController extends Controller
{
    /**
     * Method ini akan menampilkan halaman utama galeri.
     */
    public function index()
    {
        // 1. Ambil semua data foto dari database
        $photos = Photo::all();

        // 2. Tampilkan file view bernama 'galeri.blade.php' dan kirim data foto ke sana
        return view('galeri', ['photos' => $photos]);
    }

    /**
     * Method ini akan memproses foto yang di-upload.
     */
    public function store(Request $request)
    {
        // 1. Validasi input (pastikan judul dan file diisi)
        $request->validate([
            'title' => 'required',
            'photo_file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Simpan file gambar ke dalam folder storage
        // Nama file akan di-generate unik berdasarkan waktu
        $path = $request->file('photo_file')->store('public/images');

        // 3. Simpan informasi foto ke database
        $photo = new Photo;
        $photo->title = $request->title;
        $photo->path_file = $path;
        $photo->save();

        // 4. Setelah selesai, kembalikan pengguna ke halaman utama
        return redirect('/')->with('success', 'Foto berhasil di-upload!');
    }
}