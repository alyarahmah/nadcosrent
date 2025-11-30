@extends('layouts.app')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-slate-100 pt-20">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl shadow-lg p-8 sm:p-10">
            <h2 class="text-center text-3xl font-bold text-slate-900 mb-2">Selamat Datang Kembali</h2>
            <p class="text-center text-slate-600 mb-8">Silakan login untuk melanjutkan.</p>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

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

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-600">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50" placeholder="you@example.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-600">Password</label>
                    <input type="password" name="password" id="password" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50" placeholder="••••••••">
                </div>

                <div>
                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 px-6 rounded-lg text-lg transition-colors duration-300">
                        Login
                    </button>
                </div>
            </form>
            <p class="text-center text-sm text-slate-600 mt-8">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-700">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
