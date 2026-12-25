@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-3">Info Hibah</h1>
    <a href="{{ route('hibah') }}" class="mr-3 underline">Semua</a>
    <a href="{{ route('hibah', ['type' => 'penelitian']) }}" class="mr-3 underline">Penelitian</a>
    <a href="{{ route('hibah', ['type' => 'pengabdian']) }}" class="underline">Pengabdian</a>

    <div class="grid md:grid-cols-3 gap-4 mt-4">
        @forelse ($grants as $g)
            <div class="border rounded p-4">
                <h2 class="font-bold">{{ $g->title }}</h2>
                <p>{{ $g->type }} | {{ $g->funder }}</p>
                <p>Rp {{ number_format($g->amount, 0, ',', '.') }}</p>
                <p>Batas: {{ $g->deadline }}</p>
                <p class="text-sm">{{ $g->description }}</p>
            </div>
        @empty
            <p>Belum ada data.</p>
        @endforelse
    </div>
</div>
@endsection