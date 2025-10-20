
@include('layouts.flowbite')
<x-app-layout>
    <style>
        .reset-form {
  all: unset;
  display: block; /* ou flex, grid, etc., se necessário depois do reset */
}
    </style>
    <div class="">
        <div class="max-w mt-5 mx-auto sm:px-6 lg:px-8">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate__animated animate__fadeInUp animate__delay-2s">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-blue-500 transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900 mr-4">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Total de Solicitações</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ count($solicitacoes) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-green-500 transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 dark:bg-green-900 mr-4">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Novas Hoje</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">
                                {{ $solicitacoes->where('DT_REGISTRO', '>=', \Carbon\Carbon::today())->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-purple-500 transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 dark:bg-purple-900 mr-4">
                            <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Cidadãos Atendidos</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ count($cidadoes) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4 animate__animated animate__fadeIn">
                <!-- Search Form -->
                <div class="w-full md:w-1/2">
                    <form action="{{route('solicitacao.search')}}" method="POST" class="relative">
                        @csrf
                        @method('POST')
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                </svg>
                            </div>
                            <input type="search" id="default-search" name="search-input" class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-300 focus:shadow-lg" placeholder="Procurar por ID, nome do cidadão, área..." />
                            <div class="absolute right-2.5 bottom-2.5 flex space-x-2">
                                <a href="{{ route('solicitacao') }}" class="text-gray-700 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-3 py-2 dark:bg-gray-600 dark:hover:bg-gray-500 dark:focus:ring-gray-700 dark:text-white transition-all duration-300">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Limpar
                                    </div>
                                </a>
                                <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-500 dark:hover:bg-blue-600 dark:focus:ring-blue-700 transition-all duration-300">
                                    Pesquisar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- New Request Button -->
                <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" class="flex items-center text-white bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3.5 text-center dark:from-blue-600 dark:to-blue-800 dark:hover:from-blue-700 dark:hover:to-blue-900 dark:focus:ring-blue-800 transition-all duration-300 transform hover:scale-105 shadow-md">
                    <svg class="w-5 h-5 mr-2 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5"/>
                    </svg>
                    <span>Novo Atendimento</span>
                </button>
            </div>

            <!-- Success Alert -->
            @if (session('success'))
            <div id="success-alert" class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border-l-4 border-green-500 animate__animated animate__fadeInDown" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="font-medium">Sucesso!</span> {{ session('success') }}
                </div>
            </div>
            <script>
                setTimeout(function() {
                    const alert = document.getElementById('success-alert');
                    alert.classList.add('animate__fadeOutUp');
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500);
                }, 3000);
            </script>
            @endif

            <!-- Main Content Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg animate__animated animate__fadeIn">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold">Lista de Atendimentos</h2>

                    </div>

                    <!-- Table with hover effects -->
                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">ID</th>
                                    <th scope="col" class="px-6 py-3">Cidadão</th>
                                    <th scope="col" class="px-6 py-3">Data</th>
                                    <th scope="col" class="px-6 py-3">Solicitante</th>
                                    <th scope="col" class="px-6 py-3">Área</th>
                                    <th scope="col" class="px-6 py-3">Tipo de Pedido</th>
                                    <th scope="col" class="px-6 py-3">Status Inicial</th>
                                    <th scope="col" class="px-6 py-3">Último Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($solicitacoes as $solicitacao)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $solicitacao->CD_REGISTRO }}</td>
                                    <td class="px-6 py-4">{{ $solicitacao->NM_CIDADAO }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($solicitacao->DT_REGISTRO)->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4">{{ $solicitacao->NM_SOLICITANTE }}</td>
                                    <td class="px-6 py-4">
                                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                                            {{ $solicitacao->DS_AREA }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $solicitacao->DS_TIP_PED }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusColors = [
                                                'S' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                                'A' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                                'G' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
                                                'T' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                                'C' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                                                'N' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300'
                                            ];
                                        @endphp
                                        <span class="text-xs font-medium px-2.5 py-0.5 rounded {{ $statusColors[$solicitacao->STATUS_REGISTRO] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $solicitacao->STATUS_REGISTRO_DESCRICAO }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($solicitacao->ULTIMO_STATUS)
                                            <span class="text-xs font-medium px-2.5 py-0.5 rounded {{ $statusColors[$solicitacao->ULTIMO_STATUS] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $solicitacao->ULTIMO_STATUS_DESCRICAO }}
                                            </span>
                                        @else
                                            <span class="text-xs font-medium px-2.5 py-0.5 rounded bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                                Sem histórico
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end items-center gap-2">
                                            <a href="{{route('solicitacao.consulta', ['CD_REGISTRO' => $solicitacao->CD_REGISTRO]) }}" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 dark:bg-blue-500 dark:hover:bg-blue-600 focus:outline-none dark:focus:ring-blue-800 transition-all duration-300 flex items-center h-9 !h-9">
                                                <svg class="w-4 h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
                                                    <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                        <path d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                                                        <path d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z"/>
                                                    </g>
                                                </svg>
                                                Ver
                                            </a>

                                            <form action="{{ route('solicitacao.destroy', $solicitacao->CD_REGISTRO) }}" method="POST" class="reset-form" onsubmit="return confirm('Tem certeza que deseja excluir esta solicitação?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 dark:bg-red-500 dark:hover:bg-red-600 focus:outline-none dark:focus:ring-red-800 transition-all duration-300 flex items-center h-9 !h-9">
                                                    <svg class="w-4 h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
                                                    </svg>
                                                    Excluir
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6 flex justify-center">
                        <nav aria-label="Page navigation">
                            <ul class="inline-flex -space-x-px text-sm">
                                <li>
                                    <a href="#" class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        <svg class="w-3.5 h-3.5 me-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                                        </svg>
                                        Anterior
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-current="page" class="flex items-center justify-center px-3 h-8 text-blue-600 border border-gray-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white">1</a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">2</a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">3</a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        Próximo
                                        <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for New Request - Improved Style -->
    <div id="crud-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-2xl dark:bg-gray-700 animate__animated animate__fadeInUp">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-5 border-b rounded-t dark:border-gray-600 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-gray-700 dark:to-gray-800">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Registrar Novo Atendimento
                    </h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white transition-colors duration-200" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Fechar modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <form class="p-5" action="{{route('solicitacao.store')}}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="grid gap-5 mb-5 grid-cols-2">
                        <div class="col-span-2">
                            <label for="CD_CIDADAO" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Cidadão:</label>
                            <div class="relative">
                                <input type="text" id="cidadao-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-300 shadow-sm hover:shadow-md" placeholder="Digite para pesquisar cidadão...">
                                <select name="CD_CIDADAO" id="CD_CIDADAO" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 mt-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-300 shadow-sm hover:shadow-md" required>
                                    @foreach($cidadoes as $cidadao)
                                    <option value={{$cidadao->CD_CIDADAO}} data-nome="{{$cidadao->NM_CIDADAO}}">{{$cidadao->NM_CIDADAO}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label for="CD_SOLICITANTE" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Solicitante:</label>
                            <select name="CD_SOLICITANTE" id="CD_SOLICITANTE" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-300 shadow-sm hover:shadow-md" required>
                                <option value="" selected disabled>Selecione um Solicitante...</option>
                                @foreach($solicitantes as $solicitante)
                                <option value={{$solicitante->CD_SOLICITANTE}}>{{$solicitante->NM_SOLICITANTE}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label for="CD_AREA" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Área:</label>
                            <select name="CD_AREA" id="CD_AREA" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-300 shadow-sm hover:shadow-md" required>
                                <option value="" selected disabled>Selecione uma Área...</option>
                                @foreach($areas as $area)
                                <option value={{$area->CD_AREA}}>{{$area->DS_AREA}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label for="CD_TIP_PED" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipo de Pedido:</label>
                            <select name="CD_TIP_PED" id="CD_TIP_PED" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-300 shadow-sm hover:shadow-md" required>
                                <option value="" selected disabled>Selecione o tipo de Pedido...</option>
                                @foreach($order_type as $pedido)
                                <option value={{$pedido->CD_TIP_PED}}>{{$pedido->DS_TIP_PED}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2">
                            <label for="DS_DESCRICAO" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Descrição:</label>
                            <textarea id="DS_DESCRICAO" name="DS_DESCRICAO" rows="4" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-300 shadow-sm hover:shadow-md" placeholder="Descreva brevemente a solicitação..."></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end items-center border-t pt-4 dark:border-gray-600">
                        <button type="button" class="mr-3 text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600 transition-all duration-300" data-modal-toggle="crud-modal">
                            Cancelar
                        </button>
                        <button type="submit" class="text-white inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:from-blue-600 dark:to-blue-800 dark:hover:from-blue-700 dark:hover:to-blue-900 dark:focus:ring-blue-800 transition-all duration-300 shadow-md hover:shadow-lg">
                            <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path>
                            </svg>
                            Salvar Solicitação
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add CSS for animations -->
    <style>
        .animate__animated {
            animation-duration: 0.8s;
        }

        .animate__fadeIn {
            animation-name: fadeIn;
        }

        .animate__fadeInUp {
            animation-name: fadeInUp;
        }

        .animate__fadeInDown {
            animation-name: fadeInDown;
        }

        .animate__fadeOutUp {
            animation-name: fadeOutUp;
        }

        .animate__delay-1s {
            animation-delay: 0.2s;
        }

        .animate__delay-2s {
            animation-delay: 0.4s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 30px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translate3d(0, -30px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes fadeOutUp {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
                transform: translate3d(0, -30px, 0);
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('cidadao-search');
            const selectCidadao = document.getElementById('CD_CIDADAO');
            const originalOptions = Array.from(selectCidadao.options);

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                // Limpar select
                selectCidadao.innerHTML = '';

                // Adicionar opção padrão
                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.disabled = true;
                defaultOption.textContent = 'Selecione um Cidadão...';
                selectCidadao.appendChild(defaultOption);

                // Filtrar e adicionar opções que correspondem à pesquisa
                const filteredOptions = originalOptions.filter(option => {
                    if (option.value === '') return true; // Manter a opção padrão
                    const nome = option.getAttribute('data-nome') || option.textContent;
                    return nome.toLowerCase().includes(searchTerm);
                });

                filteredOptions.forEach(option => {
                    selectCidadao.appendChild(option.cloneNode(true));
                });

                // Se houver apenas uma opção além da padrão, selecione-a automaticamente
                if (filteredOptions.length === 2) {
                    selectCidadao.selectedIndex = 1;
                }
            });
        });
    </script>
</x-app-layout>
