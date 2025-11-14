@extends('layout')

@section('content')

<div class="ml-4 p-8"> {{-- margem por causa da sidebar --}}

    <!-- Cabeçalho -->
    <div class="bg-white shadow p-6 border">

        <div class="flex items-start justify-between">
            <img src="/logo.png" class="w-40" />

            <table class="text-sm border">
                <tr class="border">
                    <td class="px-3 py-1 font-semibold">Departamento</td>
                    <td class="px-3 py-1">Recursos Humanos</td>
                </tr>
                <tr class="border">
                    <td class="px-3 py-1 font-semibold">Página</td>
                    <td class="px-3 py-1">Página 1 de 2</td>
                </tr>
                <tr class="border">
                    <td class="px-3 py-1 font-semibold">Versão</td>
                    <td class="px-3 py-1">1.0</td>
                </tr>
                <tr>
                    <td class="px-3 py-1 font-semibold">Data</td>
                    <td class="px-3 py-1">03/11/2025</td>
                </tr>
            </table>
        </div>

        <h2 class="mt-6 text-center text-lg font-bold">
            MOP – MOVIMENTAÇÃO DE PESSOAL – REPOSIÇÃO
        </h2>
    </div>

    <!-- Formulário -->
    <form class="mt-6 space-y-6">

        <!-- Dados do Solicitante -->
        <div class="bg-white p-6 shadow border">
            <h3 class="font-semibold mb-3">Dados do Solicitante</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm">Solicitante</label>
                    <input class="w-full border p-2">
                </div>

                <div>
                    <label class="text-sm">Unidade</label>
                    <input class="w-full border p-2">
                </div>

                <div>
                    <label class="text-sm">Cargo</label>
                    <input class="w-full border p-2">
                </div>

                <div>
                    <label class="text-sm">Data da Solicitação</label>
                    <input type="date" class="w-full border p-2">
                </div>
            </div>
        </div>

        <!-- Dados da Movimentação -->
        <div class="bg-white p-6 shadow border">
            <h3 class="font-semibold mb-3">Dados da Movimentação</h3>

            <div class="flex space-x-6 text-sm mb-3">
                <label><input type="radio" name="mov" class="mr-1"> Promoção</label>
                <label><input type="radio" name="mov" class="mr-1"> Transferência</label>
                <label><input type="radio" name="mov" class="mr-1"> Afastamento</label>
                <label><input type="radio" name="mov" class="mr-1"> Desligamento</label>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm">Cargo</label>
                    <input class="w-full border p-2">
                </div>
                <div>
                    <label class="text-sm">Cargo Proposto</label>
                    <input class="w-full border p-2">
                </div>
                <div>
                    <label class="text-sm">Departamento Atual</label>
                    <input class="w-full border p-2">
                </div>
                <div>
                    <label class="text-sm">Departamento Destino</label>
                    <input class="w-full border p-2">
                </div>
            </div>

            <div class="mt-4 grid grid-cols-4 gap-3 text-sm">
                <label><input type="radio" name="carga" class="mr-1"> 220h mensais</label>
                <label><input type="radio" name="carga" class="mr-1"> 150h mensais</label>
                <label><input type="radio" name="carga" class="mr-1"> 180h mensais</label>
                <label><input type="radio" name="carga" class="mr-1"> 100h mensais</label>
            </div>
        </div>

        <!-- Justificativa -->
        <div class="bg-white p-6 shadow border">
            <label class="font-semibold">Justificativa da Contratação</label>
            <textarea class="w-full border p-2 mt-2" rows="3"></textarea>
        </div>

        <!-- Atribuições -->
        <div class="bg-white p-6 shadow border">
            <label class="font-semibold">Atribuições do Novo Cargo</label>
            <textarea class="w-full border p-2 mt-2" rows="3"></textarea>
        </div>

        <!-- Requisitos -->
        <div class="bg-white p-6 shadow border">
            <label class="font-semibold">Requisitos e conhecimentos técnicos</label>
            <textarea class="w-full border p-2 mt-2" rows="3"></textarea>
        </div>

        <!-- Assinaturas -->
        <div class="bg-white p-6 shadow border">
            <h3 class="font-semibold mb-3">Assinaturas</h3>

            <div class="text-sm">Movimentação prevista no Planejamento Orçamentário?</div>

            <div class="flex space-x-6 mb-4">
                <label><input type="radio" name="orc1" class="mr-1"> Sim</label>
                <label><input type="radio" name="orc1" class="mr-1"> Não</label>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>Gestor da Área</label>
                    <input class="w-full border p-2 mt-1">
                </div>
                <div>
                    <label>Diretor da Área</label>
                    <input class="w-full border p-2 mt-1">
                </div>
            </div>
        </div>

    </form>

    <div class="text-center text-xs text-gray-400 mt-10">
        © 2025 – Sistema RH – Belas Artes
    </div>

    <div class="flex gap-4 mb-6">

    <a href="{{ route('mop.print') }}"
       target="_blank"
       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
        Imprimir
    </a>

    <a href="{{ route('mop.pdf') }}"
       class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow">
        Baixar PDF
    </a>

    <button onclick="limparCampos()"
        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow">
        Limpar
    </button>

    </div>

    <script>
        function limparCampos() {
            const inputs = document.querySelectorAll('input, textarea, select');

            inputs.forEach(i => i.value = '');
        }
    </script>

</div>
@endsection
