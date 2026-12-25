@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-3">Form Hibah</h1>
<form method="POST" class="bg-white p-4 space-y-3"
      action="{{ $grant->exists ? route('admin.hibah.update', $grant) : route('admin.hibah.store') }}">
    @csrf
    @if ($grant->exists) @method('PUT') @endif

    <input name="title" placeholder="Judul" value="{{ old('title', $grant->title) }}" class="border p-2 w-full">
    <select name="type" class="border p-2 w-full">
        <option value="penelitian" @selected(old('type', $grant->type) == 'penelitian')>Penelitian</option>
        <option value="pengabdian" @selected(old('type', $grant->type) == 'pengabdian')>Pengabdian</option>
    </select>
    <input name="funder" placeholder="Pemberi dana" value="{{ old('funder', $grant->funder) }}" class="border p-2 w-full">
    <input type="number" name="amount" placeholder="Jumlah dana" value="{{ old('amount', $grant->amount) }}" class="border p-2 w-full">
    <input type="date" name="deadline" value="{{ old('deadline', $grant->deadline) }}" class="border p-2 w-full">
    <textarea name="description" placeholder="Deskripsi" class="border p-2 w-full">{{ old('description', $grant->description) }}</textarea>
    <button class="bg-blue-900 text-white px-4 py-2">Simpan</button>
</form>
@endsection