@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-10">
    <h1 class="text-4xl font-bold text-slate-900 text-center mb-4">Temukan Kostum Impianmu</h1>
    <p class="text-center text-slate-600 mb-10">Jelajahi koleksi kami atau gunakan filter untuk menemukan yang Anda cari.</p>

    <!-- Filter and Search Form -->
    <form method="GET" action="{{ route('costumes.index') }}" class="mb-12 bg-white p-6 rounded-xl shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-slate-600">Cari Kostum</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50" placeholder="Contoh: Naruto, Iron Man...">
            </div>
            <div>
                <label for="category" class="block text-sm font-medium text-slate-600">Kategori</label>
                <select name="category" id="category" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4 flex items-center justify-end gap-x-4">
            <a href="{{ route('costumes.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-700">Reset Filter</a>
            <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">Cari</button>
        </div>
    </form>

    @if($costumes->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach ($costumes as $costume)
                <div class="group bg-white rounded-xl shadow-sm overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                    <a href="{{ route('costumes.show', $costume) }}">
                        <div class="overflow-hidden relative">
                            <img class="h-64 w-full object-cover transition-transform duration-300 group-hover:scale-105" src="{{ $costume->image ?? 'https://via.placeholder.com/400x300.png/e0f2fe/334155?text=No+Image' }}" alt="{{ $costume->name }}">
                            <div class="absolute top-2 right-2">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($costume->status == 'available') bg-green-100 text-green-800 @endif
                                    @if($costume->status == 'rented') bg-red-100 text-red-800 @endif
                                    @if($costume->status == 'maintenance') bg-yellow-100 text-yellow-800 @endif
                                ">
                                    {{ ucfirst($costume->status) }}
                                </span>
                            </div>
                        </div>
                    </a>
                    <div class="p-5">
                        <span class="inline-block bg-teal-100 text-teal-800 rounded-full px-3 py-1 text-xs font-semibold mr-2 mb-3">
                            {{ $costume->category->name }}
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mb-2 truncate" title="{{ $costume->name }}">
                            <a href="{{ route('costumes.show', $costume) }}" class="hover:text-sky-600 transition-colors">{{ $costume->name }}</a>
                        </h3>
                        <p class="font-semibold text-slate-700 text-lg">
                            Rp {{ number_format($costume->rental_price, 0, ',', '.') }} / hari
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{-- Menampilkan link paginasi --}}
            {{ $costumes->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <h2 class="text-2xl font-semibold text-slate-700">Belum Ada Kostum Tersedia</h2>
            <p class="text-slate-500 mt-2">Coba kata kunci lain atau reset filter.</p>
        </div>
    @endif
</div>
@endsection