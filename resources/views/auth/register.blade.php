@extends('layouts.app')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-slate-100 pt-28 pb-10">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl shadow-lg p-8 sm:p-10">
            <h2 class="text-center text-3xl font-bold text-slate-900 mb-2">Buat Akun Baru</h2>
            <p class="text-center text-slate-600 mb-8">Bergabunglah dengan kami untuk menyewa kostum impianmu.</p>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4">
                    <div class="font-medium text-red-600">Whoops! Ada yang salah.</div>
                    <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-600">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50" placeholder="John Doe">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-600">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50" placeholder="you@example.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-600">Password</label>
                    <input type="password" name="password" id="password" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50" placeholder="Minimal 8 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-600">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50" placeholder="Ulangi password">
                </div>

                <div>
                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 px-6 rounded-lg text-lg transition-colors duration-300">
                        Register
                    </button>
                </div>
            </form>
            <p class="text-center text-sm text-slate-600 mt-8">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:text-sky-700">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
