@extends('layouts.layout')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-[#0f0f0f] px-4">
    
    <!-- Card -->
    <div class="w-full max-w-md bg-[#18181b] border border-purple-900/40 rounded-2xl shadow-2xl p-8">
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-bold text-white">
               {{ isset($usuario) ? 'Atualizar Usuário': 'Novo Usuário'}} 
            </h2>
            <p class="text-gray-400 mt-2">
                Preencha os dados para realizar o  {{ isset($usuario) ? 'atualizar': 'cadastro'}}
            </p>
        </div>

        <form method="POST" action="" class="space-y-5">
            @csrf
            @if(isset($usuario)) 
                @method('PUT')
            @endif
            <!-- Nome -->
            <div>
                <label for="nome" class="block text-sm font-semibold text-purple-400 mb-2">
                    Nome
                </label>
                <input 
                    value="{{ isset($usuario) ? $usuario->name: '' }}"
                    type="text" 
                    id="nome" 
                    name="nome" 
                    required
                    class="w-full px-4 py-3 rounded-lg bg-black border border-purple-900/50 
                           focus:border-purple-600 focus:ring-2 focus:ring-purple-700 
                           outline-none text-gray-200 transition"
                    placeholder="Digite o nome">
            </div>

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
                <label for="senha" class="block text-sm font-semibold text-purple-400 mb-2">
                    Senha
                </label>
                <input 
                    type="password" 
                    id="senha" 
                    name="senha" 
                    required
                    class="w-full px-4 py-3 rounded-lg bg-black border border-purple-900/50 
                           focus:border-purple-600 focus:ring-2 focus:ring-purple-700 
                           outline-none text-gray-200 transition"
                    placeholder="Digite a senha">
            </div>

            <!-- Botão -->
            <button 
                type="submit"
                class="w-full py-3 mt-4 bg-purple-600 hover:bg-purple-700 
                       rounded-lg font-semibold text-white shadow-lg 
                       transition duration-300">
                {{ isset($usuario) ? 'atualizar': 'cadastro' }}
            </button>

        </form>
    </div>
</div>

@endsection
