@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Daftar Kostum</h1>

    @if($costumes->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($costumes as $costume)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <a href="{{ route('costumes.show', $costume) }}">
                        <img class="h-56 w-full object-cover" src="{{ $costume->image ?? 'https://via.placeholder.com/400x300.png/002244?text=No+Image' }}" alt="{{ $costume->name }}">
                    </a>
                    <div class="p-4">
                        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">
                            {{ $costume->category->name }}
                        </span>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 truncate">
                            <a href="{{ route('costumes.show', $costume) }}" class="hover:text-indigo-600">{{ $costume->name }}</a>
                        </h3>
                        <p class="text-gray-700 font-bold text-xl">
                            Rp {{ number_format($costume->rental_price, 0, ',', '.') }} / hari
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{-- Menampilkan link paginasi --}}
            {{ $costumes->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <h2 class="text-xl font-semibold text-gray-700">Belum ada kostum yang tersedia.</h2>
            <p class="text-gray-500 mt-2">Silakan cek kembali nanti.</p>
        </div>
    @endif
</div>
@endsection