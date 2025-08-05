<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\PostStatus;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Cviebrock\EloquentSluggable\Services\SlugService;

class AdminBeritaController extends Controller
{
    public function index()
    {
        return view('admin.berita.index', [
            'beritas'     => Berita::where('status_id', 2)->with(['user', 'status'])->orderBy('id', 'DESC')->get(),
            'beritaDraft' => Berita::where('status_id', 1)->with(['user', 'status'])->orderBy('id', 'DESC')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.berita.create', [
            'postStatus' => PostStatus::all()
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'gambar'    => 'required|mimes:jpeg,jpg,png,webp',
            'judul'     => 'required|max:255',
            'slug'      => 'required|unique:beritas',
            'body'      => 'required',
            'kategori'  => 'required|string|max:100',
            'status_id' => 'required'
        ], [
            'gambar.required'       => 'Wajib menambahkan gambar !',
            'gambar.mimes'          => 'Format gambar yang diizinkan: jpeg, jpg, png, webp',
            'judul.required'        => 'Wajib menambahkan judul !',
            'slug.required'         => 'Wajib menambahkan slug !',
            'slug.unique'           => 'Slug sudah digunakan',
            'body.required'         => 'Wajib menambahkan isi berita !',
            'kategori.required'     => 'Wajib menambahkan kategori !',
            'status_id.required'    => 'Wajib memilih status berita !'
        ]);

        if ($validator->fails()) {
            return redirect('/admin/berita/create')->withErrors($validator)->withInput();
        }

        $kategori = Kategori::firstOrCreate(
            ['kategori' => $request->kategori],
            ['slug' => Str::slug($request->kategori), 'user_id' => auth()->user()->id]
        );

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $path = 'img-berita/';
            $file = $request->file('gambar');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $gambar = $file->storeAs($path, $fileName, 'public');
        }

        Berita::create([
            'judul'       => $request->judul,
            'slug'        => $request->slug,
            'body'        => $request->body,
            'gambar'      => $gambar,
            'excerpt'     => Str::limit(strip_tags($request->body), 100),
            'user_id'     => auth()->user()->id,
            'status_id'   => $request->status_id,
            'kategori_id' => $kategori->id
        ]);

        return redirect('/admin/berita')->with('success', 'Berhasil menambahkan data berita');
    }

    public function edit($id)
    {
        $berita = Berita::find($id);
        return view('admin.berita.edit', [
            'berita'     => $berita,
            'postStatus' => PostStatus::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::find($id);

        $validator = Validator::make($request->all(), [
            'judul'     => 'required|max:255',
            'slug'      => 'required|unique:beritas,slug,' . $berita->id,
            'body'      => 'required',
            'kategori'  => 'required|string|max:100',
            'status_id' => 'required'
        ], [
            'judul.required'        => 'Wajib menambahkan judul !',
            'slug.required'         => 'Wajib menambahkan slug !',
            'body.required'         => 'Wajib menambahkan isi berita !',
            'kategori.required'     => 'Wajib menambahkan kategori !',
            'status_id.required'    => 'Wajib memilih status berita !'
        ]);

        if ($validator->fails()) {
            return redirect("/admin/berita/{$berita->id}/edit")->withErrors($validator)->withInput();
        }

        $kategori = Kategori::firstOrCreate(
            ['kategori' => $request->kategori],
            ['slug' => Str::slug($request->kategori), 'user_id' => auth()->user()->id]
        );

        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                @unlink(public_path('storage/' . $berita->gambar));
            }
            $path = 'img-berita/';
            $file = $request->file('gambar');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $gambar = $file->storeAs($path, $fileName, 'public');
        } else {
            $gambar = $berita->gambar;
        }

        $berita->update([
            'judul'       => $request->judul,
            'slug'        => $request->slug,
            'body'        => $request->body,
            'gambar'      => $gambar,
            'excerpt'     => Str::limit(strip_tags($request->body), 100),
            'user_id'     => auth()->user()->id,
            'status_id'   => $request->status_id,
            'kategori_id' => $kategori->id
        ]);

        return redirect('/admin/berita')->with('success', 'Berhasil memperbarui berita');
    }

    public function destroy($id)
{
    $berita = Berita::findOrFail($id);
    $kategoriId = $berita->kategori_id;

    // Hapus gambar jika ada
    if ($berita->gambar) {
        @unlink(public_path('storage/' . $berita->gambar));
    }

    // Hapus berita
    $berita->delete();

    // Cek apakah kategori masih digunakan berita lain
    $masihDipakai = Berita::where('kategori_id', $kategoriId)->exists();

    // Jika tidak ada berita lain yang memakai kategori ini, hapus kategorinya
    if (!$masihDipakai) {
        Kategori::destroy($kategoriId);
    }

    return redirect('/admin/berita')->with('success', 'Berhasil menghapus berita dan kategori jika tidak terpakai lagi.');
}


    public function slug(Request $request)
    {
        $slug = SlugService::createSlug(Berita::class, 'slug', $request->judul);
        return response()->json(['slug' => $slug]);
    }
}
