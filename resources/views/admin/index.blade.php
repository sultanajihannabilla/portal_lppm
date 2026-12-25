@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-3">Data Hibah</h1>
<a href="{{ route('admin.hibah.create') }}" class="bg-blue-900 text-white px-3 py-2 inline-block">Tambah</a>
<form method="POST" action="{{ route('logout') }}" class="inline">
    @csrf
    <button class="underline ml-3">Logout</button>
</form>

<div class="overflow-x-auto mt-3">
    <table class="w-full bg-white">
        <tr><th>Judul</th><th>Jenis</th><th>Batas</th><th>Aksi</th></tr>
        @foreach ($grants as $g)
        <tr class="border-t">
            <td class="p-2">{{ $g->title }}</td>
            <td class="p-2">{{ $g->type }}</td>
            <td class="p-2">{{ $g->deadline }}</td>
            <td class="p-2">
                <a href="{{ route('admin.hibah.edit', $g) }}" class="text-blue-700">Ubah</a>
                <form method="POST" action="{{ route('admin.hibah.destroy', $g) }}" onsubmit="return confirm('Hapus?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection