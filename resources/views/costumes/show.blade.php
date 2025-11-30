@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2">
                <img class="h-full w-full object-cover" src="{{ $costume->image ?? 'https://via.placeholder.com/800x600.png/e0f2fe/334155?text=No+Image' }}" alt="{{ $costume->name }}">
            </div>
            <div class="p-8 md:p-10 md:w-1/2 flex flex-col">
                <div>
                    <div class="uppercase tracking-wide text-sm text-sky-600 font-semibold">{{ $costume->category->name }}</div>
                    <h1 class="block mt-1 text-3xl leading-tight font-bold text-slate-900">{{ $costume->name }}</h1>
                    <p class="mt-4 text-slate-600 text-base">{{ $costume->description }}</p>

                    <div class="mt-6">
                        <div class="flex items-center">
                            <span class="text-slate-600 font-semibold">Status:</span>
                            <span class="ml-2 px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($costume->status == 'available') bg-green-100 text-green-800 @endif
                                @if($costume->status == 'rented') bg-red-100 text-red-800 @endif
                                @if($costume->status == 'maintenance') bg-yellow-100 text-yellow-800 @endif
                            ">
                                {{ ucfirst($costume->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex-grow flex flex-col justify-end">
                    <div class="mb-4">
                        <span class="font-bold text-slate-900 text-3xl">Rp {{ number_format($costume->rental_price, 0, ',', '.') }}</span>
                        <span class="text-slate-600 text-base">/ hari</span>
                    </div>

                    <button class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 px-6 rounded-lg text-lg transition-colors duration-300 disabled:bg-slate-400 disabled:cursor-not-allowed" @if($costume->status != 'available') disabled @endif>
                        Sewa Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-10 text-center">
        <a href="{{ route('costumes.index') }}" class="text-sky-600 font-semibold hover:text-sky-700 transition-colors">&larr; Kembali ke Daftar Kostum</a>
    </div>
</div>
@endsection