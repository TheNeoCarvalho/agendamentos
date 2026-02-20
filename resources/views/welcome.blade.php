<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#7c3aed", // purple
                        dark: "#0f0f0f"
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark min-h-screen text-gray-200">

    <div class="max-w-6xl mx-auto p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">
                Gerenciamento de Usuários
            </h1>

            <a href="{{ route('cadastro') }}"
               class="bg-primary hover:bg-purple-700 transition px-5 py-2 rounded-lg font-semibold shadow-lg">
                + Novo Usuário
            </a>
        </div>

        <!-- Card -->
        <div class="bg-[#18181b] rounded-2xl shadow-2xl border border-purple-900/40 overflow-hidden">

            <table class="w-full">
                <thead class="bg-black">
                    <tr class="text-purple-400 text-left">
                        <th class="p-4">ID</th>
                        <th class="p-4">Nome</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    
                        @foreach($usuarios as $usuario)
                    <tr class="border-t border-purple-900/20 hover:bg-purple-900/10 transition">
                        <td class="p-4">{{ $usuario->id }}</td>
                        <td class="p-4 font-medium">{{ $usuario->name }}</td>
                        <td class="p-4 text-gray-400">{{ $usuario->email }}</td>

                        <td class="p-4 flex gap-3">

                            <!-- Editar -->
                            <!-- <button class="bg-purple-600 hover:bg-purple-700 px-4 py-1 rounded-lg text-sm font-semibold transition"> -->
                                <a  href="/atualiza/{{$usuario->id}}" >
                                Editar
                                </a>
                            <!-- </button> -->

                            <!-- Excluir -->
                            <form action="{{route('delete', $usuario->id)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button 
                                    class="bg-red-600 hover:bg-red-700 px-4 py-1 rounded-lg text-sm font-semibold transition">
                                    Excluir
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</body>
</html>
