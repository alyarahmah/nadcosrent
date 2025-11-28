@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="md:flex">
            <div class="md:shrink-0">
                <img class="h-full w-full object-cover md:w-96" src="{{ $costume->image ?? 'https://via.placeholder.com/800x600.png/002244?text=No+Image' }}" alt="{{ $costume->name }}">
            <div class="md:w-1/2">
                <img class="h-full w-full object-cover" src="{{ $costume->image ?? 'https://via.placeholder.com/800x600.png/213555/F5EFE7?text=No+Image' }}" alt="{{ $costume->name }}">
            </div>
            <div class="p-8">
                <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">{{ $costume->category->name }}</div>
                <h1 class="block mt-1 text-4xl leading-tight font-bold text-black">{{ $costume->name }}</h1>
                <p class="mt-4 text-gray-600 text-lg">{{ $costume->description }}</p>
            <div class="p-8 md:p-12 md:w-1/2 flex flex-col justify-between">
                <div>
                    <div class="uppercase tracking-wide text-sm text-[#3E5879] font-bold">{{ $costume->category->name }}</div>
                    <h1 class="block mt-1 text-4xl lg:text-5xl leading-tight font-extrabold text-[#213555]">{{ $costume->name }}</h1>
                    <p class="mt-4 text-slate-600 text-base">{{ $costume->description }}</p>

                <div class="mt-6">
                    <div class="flex items-center">
                        <span class="text-gray-600">Status:</span>
                        <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($costume->status == 'available') bg-green-100 text-green-800 @endif
                            @if($costume->status == 'rented') bg-red-100 text-red-800 @endif
                            @if($costume->status == 'maintenance') bg-yellow-100 text-yellow-800 @endif
                        ">
                            {{ ucfirst($costume->status) }}
                        </span>
                    <div class="mt-6">
                        <div class="flex items-center">
                            <span class="text-slate-600 font-semibold">Status:</span>
                            <span class="ml-3 px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                @if($costume->status == 'available') bg-green-100 text-green-800 @endif
                                @if($costume->status == 'rented') bg-red-100 text-red-800 @endif
                                @if($costume->status == 'maintenance') bg-yellow-100 text-yellow-800 @endif
                            ">
                                {{ ucfirst($costume->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <span class="text-gray-900 font-bold text-3xl">Rp {{ number_format($costume->rental_price, 0, ',', '.') }}</span>
                    <span class="text-gray-600 text-sm">/ hari</span>
                </div>
                <div class="mt-8">
                    <div class="mb-4">
                        <span class="text-[#213555] font-bold text-4xl">Rp {{ number_format($costume->rental_price, 0, ',', '.') }}</span>
                        <span class="text-slate-500 text-lg">/ hari</span>
                    </div>

                <div class="mt-8">
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg text-lg" @if($costume->status != 'available') disabled @endif>
                    <button class="w-full bg-[#213555] hover:bg-[#3E5879] text-white font-bold py-3 px-6 rounded-lg text-lg transition-colors duration-300 disabled:bg-slate-400 disabled:cursor-not-allowed" @if($costume->status != 'available') disabled @endif>
                        Sewa Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-8">
        <a href="{{ route('costumes.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Kembali ke daftar kostum</a>
    <div class="mt-10 text-center">
        <a href="{{ route('costumes.index') }}" class="text-[#3E5879] font-semibold hover:text-[#213555] transition-colors">&larr; Kembali ke daftar kostum</a>
    </div>
</div>
@endsection