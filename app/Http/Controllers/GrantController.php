<?php

namespace App\Http\Controllers;

use App\Models\Grant;
use Illuminate\Http\Request;

class GrantController extends Controller
{
    // halaman beranda
    public function home()
    {
        $grants = Grant::latest()->take(3)->get();
        return view('home', compact('grants'));
    }

    // daftar hibah untuk pengunjung
    public function publik(Request $request)
    {
        $query = Grant::orderBy('deadline');
        if ($request->type) {
            $query->where('type', $request->type);
        }
        $grants = $query->get();
        return view('hibah', compact('grants'));
    }

    public function index()
    {
        $grants = Grant::latest()->get();
        return view('admin.index', compact('grants'));
    }

    public function create()
    {
        $grant = new Grant();
        return view('admin.form', compact('grant'));
    }

    public function store(Request $request)
    {
        Grant::create($this->cek($request));
        return redirect()->route('admin.hibah.index')->with('pesan', 'Data ditambahkan');
    }

    public function edit(Grant $grant)
    {
        return view('admin.form', compact('grant'));
    }

    public function update(Request $request, Grant $grant)
    {
        $grant->update($this->cek($request));
        return redirect()->route('admin.hibah.index')->with('pesan', 'Data diubah');
    }

    public function destroy(Grant $grant)
    {
        $grant->delete();
        return back()->with('pesan', 'Data dihapus');
    }

    // validasi untuk tambah dan ubah
    private function cek(Request $request)
    {
        return $request->validate([
            'title' => 'required|max:200',
            'type' => 'required|in:penelitian,pengabdian',
            'funder' => 'required|max:150',
            'amount' => 'required|integer|min:0',
            'deadline' => 'required|date',
            'description' => 'required',
        ]);
    }
}