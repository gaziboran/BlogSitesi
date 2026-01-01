@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Giriş Yap</h2>

        @if(session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-800">E-Posta</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-black placeholder-gray-500" placeholder="E-posta adresinizi girin">
        </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-800">Şifre</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-black placeholder-gray-500" placeholder="Şifrenizi girin">
        </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500">
                    <span class="ml-2 text-sm text-gray-600">Beni Hatırla</span>
            </label>

            @if (Route::has('password.request'))
                    <a class="text-sm text-emerald-600 hover:text-emerald-900" href="{{ route('password.request') }}">
                        Şifremi Unuttum?
                </a>
            @endif
            </div>

            <button type="submit"
                    class="w-full bg-emerald-600 text-white font-semibold py-2 px-4 rounded hover:bg-emerald-700 transition">
                Giriş Yap
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('register') }}" class="text-sm text-emerald-600 hover:text-emerald-900">
                Hesabın yok mu? Kayıt Ol
            </a>
        </div>
    </div>
</div>
@endsection
