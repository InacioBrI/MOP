<div class="w-64 bg-white shadow-md border-r min-h-screen fixed left-0 top-0">

    <div class="p-6 border-b">
        <h1 class="text-xl font-bold">Belas Artes</h1>
    </div>

    <nav class="p-4 space-y-2">
        <a href="{{ route('home') }}"
           class="block px-4 py-2 rounded-lg hover:bg-gray-200">
            Home
        </a>

        <a href="{{ route('mop') }}"
           class="block px-4 py-2 rounded-lg hover:bg-gray-200">
            MOP – Movimentação
        </a>

        <div class="text-gray-400 px-4 pt-4 text-sm">Em breve</div>

        <div class="px-4 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
            Documentos
        </div>

        <div class="px-4 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
            Relatórios
        </div>

        <div class="px-4 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
            Configurações
        </div>
    </nav>

</div>
