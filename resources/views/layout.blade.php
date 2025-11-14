<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema Interno')</title>

    {{-- Tailwind CSS --}}
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    <!-- SIDEBAR (MENU LATERAL) -->
    @include('components.sidebar')

    <!-- CONTEÚDO PRINCIPAL -->
    <div class="ml-64 min-h-screen">

        <main class="p-8">
            @yield('content')
        </main>
    
    </div>

</body>
</html>
