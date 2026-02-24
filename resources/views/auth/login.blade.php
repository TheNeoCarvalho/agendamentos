@extends('layouts.layout')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#0f0f0f] px-4">

    <!-- Card -->
    <div class="w-full max-w-md bg-[#18181b] border border-purple-900/40 rounded-2xl shadow-2xl p-8">
        <h1 class="text-2xl font-bold text-purple-400 text-center">Login</h1>
        <form method="POST" action="/login">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-purple-400 mb-2">
                    E-mail
                </label>
                <input
                    value="{{ isset($usuario) ? $usuario->email: '' }}"
                    type="email"
                    id="email"
                    name="email"
                    required
                    class="w-full px-4 py-3 rounded-lg bg-black border border-purple-900/50 
                           focus:border-purple-600 focus:ring-2 focus:ring-purple-700 
                           outline-none text-gray-200 transition"
                    placeholder="Digite o e-mail">
            </div>

            <!-- Senha -->
            <div>
                <label for="password" class="block text-sm font-semibold text-purple-400 mb-2">
                    Senha
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full px-4 py-3 rounded-lg bg-black border border-purple-900/50 
                           focus:border-purple-600 focus:ring-2 focus:ring-purple-700 
                           outline-none text-gray-200 transition"
                    placeholder="Digite a senha">
            </div>
            <div class="m-4 text-center">
                 @error('email')
                <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" type="submit"
                class="w-full py-3 mt-4 bg-purple-600 hover:bg-purple-700 
                       rounded-lg font-semibold text-white shadow-lg 
                       transition duration-300">Entrar</button>
        </form>
    </div>
</div>
@endsection