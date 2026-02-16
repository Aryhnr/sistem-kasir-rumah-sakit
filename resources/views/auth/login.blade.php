@extends('layouts.auth')

@section('content')
<div class="min-h-screen flex flex-col justify-center py-12 px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="flex justify-center mb-6">
            <div class="border border-gray-200 p-3 rounded-2xl">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>
        <h2 class="text-center text-xl font-bold text-gray-900 tracking-tight">
            Kasir RS Delta Surya
        </h2>
        <p class="mt-1 text-center text-sm text-gray-500">
            Masuk untuk mengakses dasbor manajemen
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-[400px]">
        <div class="bg-white border border-gray-200 rounded-2xl px-8 py-10">
            
            @if($errors->any())
                <div class="mb-6 p-3 rounded-lg bg-red-50 border border-red-100">
                    <ul class="text-xs text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Alamat Email</label>
                    <input 
                        id="email" name="email" type="email" required autofocus
                        class="block w-full px-4 py-2.5 rounded-xl border-gray-200 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-all border text-sm placeholder-gray-400"
                        placeholder="admin@rumahsakit.com"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider">Password</label>
                    </div>
                    <input 
                        id="password" name="password" type="password" required
                        class="block w-full px-4 py-2.5 rounded-xl border-gray-200 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-all border text-sm placeholder-gray-400"
                        placeholder="••••••••"
                    >
                </div>

                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                    <label for="remember" class="ml-2 block text-sm text-gray-600 cursor-pointer">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="w-full flex justify-center py-2.5 px-4 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-colors duration-200">
                    Sign In
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100">
                <p class="text-center text-[10px] text-gray-400 uppercase tracking-[0.2em] font-bold">
                    Akses Sistem Terenkripsi
                </p>
            </div>
        </div>
        
        <p class="mt-8 text-center text-xs text-gray-400">
            &copy; 2026 Kasir RS Delta Surya. All rights reserved.
        </p>
    </div>
</div>
@endsection