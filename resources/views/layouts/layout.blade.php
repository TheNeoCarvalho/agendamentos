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
                        primary: "#7c3aed",
                        dark: "#0f0f0f"
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-dark min-h-screen text-gray-200">
    <div>
        @if (Auth::check())
        <form method="POST" action="{{ route('logout') }}" class="flex justify-end p-4">
            @csrf
            <div class="w-full flex items-center justify-between gap-4">
                <span>
                    <a href="{{ route('usuarios') }}" class="mr-4 text-2xl hover:text-purple-400 transition">
                        Sistema de Agendamentos
                    </a>
                </span>
                <div>

                    <span> @auth
                        Bem-vindo, {{ auth()->user()->name }}
                        @endauth
                    </span>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
                        Sair
                    </button>
                </div>
            </div>
        </form>
        @endif
    </div>
    @yield('content')
</body>

</html>