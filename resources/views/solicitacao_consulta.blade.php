@include('layouts.flowbite')

<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg transition-all duration-300 hover:shadow-xl">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Botão de voltar -->
                    <div class="mb-4">
                        <button onclick="history.back()" class="flex items-center text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200 group">
                            <svg class="w-5 h-5 mr-2 transform transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Voltar
                        </button>
                    </div>

                    <!-- Cabeçalho da solicitação com animação -->
                    <div class="flex justify-between items-center mb-6 border-b pb-4 dark:border-gray-700">
                        <div
                            class="text-3xl font-bold text-blue-600 dark:text-blue-400 transition-all duration-300 transform hover:scale-105">
                            Atendimento: Nº{{$solicitacao->CD_REGISTRO}}
                        </div>
                        <span
                            class="px-3 py-1 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 rounded-full text-sm font-medium animate-pulse">
                            Ativo
                        </span>
                    </div>

                    <!-- Card de informações do solicitante -->
                    <div
                        class="bg-gray-50 dark:bg-gray-700 rounded-lg p-5 mb-6 shadow-sm transition-all duration-300 hover:shadow-md">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">Informações do
                            Solicitante</h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-500 dark:text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Nome</p>
                                    <p class="font-medium">{{$solicitacao->NM_CIDADAO}}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-500 dark:text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Telefone</p>
                                    <p class="font-medium">
                                        {{ Str::of($solicitacao->NR_TELEFONE)->replaceMatches('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-500 dark:text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Data do Registro</p>
                                    <p class="font-medium">
                                        {{ \Carbon\Carbon::parse($solicitacao->DT_REGISTRO)->format('d/m/Y H:i:s') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-500 dark:text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Nome do Solicitante</p>
                                    <p class="font-medium">{{$solicitacao->NM_SOLICITANTE}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4 mt-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-500 dark:text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Área</p>
                                    <p class="font-medium">{{$solicitacao->DS_AREA}}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-500 dark:text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Tipo do Pedido</p>
                                    <p class="font-medium">{{$solicitacao->DS_TIP_PED}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Seção de histórico com botão animado -->
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Histórico</h2>
                        <button data-modal-target="crud-modal" data-modal-toggle="crud-modal"
                            class="flex items-center text-white bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:from-blue-600 dark:to-blue-800 dark:focus:ring-blue-800 transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Registrar Movimentação
                        </button>
                    </div>

                    <!-- Timeline de histórico -->
                    <div id="accordion-arrow-icon" data-accordion="open" class="space-y-4">
                        @foreach($historico as $item_historico)
                                            <div
                                                class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden transition-all duration-300 hover:shadow-md">
                                                <h2 id="accordion-arrow-icon-heading-{{$item_historico->CD_ITREGISTRO}}">
                                                    <button type="button"
                                                        class="flex items-center justify-between w-full p-5 font-medium text-left text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200"
                                                        data-accordion-target="#accordion-arrow-icon-body-{{$item_historico->CD_ITREGISTRO}}"
                                                        aria-expanded="false"
                                                        aria-controls="accordion-arrow-icon-body-{{$item_historico->CD_ITREGISTRO}}">
                                                        <div class="flex items-center">
                                                            <span
                                                                class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                                    </path>
                                                                </svg>
                                                            </span>
                                                            <span>Registro: <span
                                                                    class="font-semibold">{{$item_historico->CD_ITREGISTRO}}</span></span>
                                                        </div>
                                                        <div class="flex items-center">
                                                            <span
                                                                class="mr-4 text-sm text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($item_historico->DT_ITREGISTRO)->format('d/m/Y') }}</span>
                                                            <svg data-accordion-icon
                                                                class="w-3 h-3 rotate-180 shrink-0 transition-transform duration-300"
                                                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 10 6">
                                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M9 5 5 1 1 5" />
                                                            </svg>
                                                        </div>
                                                    </button>
                                                </h2>
                                                <div id="accordion-arrow-icon-body-{{$item_historico->CD_ITREGISTRO}}" class="hidden"
                                                    aria-labelledby="accordion-arrow-icon-heading-{{$item_historico->CD_ITREGISTRO}}">
                                                    <div
                                                        class="p-5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                                                            <div>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400">Data e Hora:</p>
                                                                <p class="font-medium text-gray-800 dark:text-gray-200">
                                                                    {{ \Carbon\Carbon::parse($item_historico->DT_ITREGISTRO)->format('d/m/Y H:i:s') }}
                                                                </p>
                                                            </div>
                                                            <div>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400">Status:</p>
                                                                <span
                                                                    class="px-2.5 py-0.5 rounded-full text-sm font-medium
                                                                    {{ $item_historico->STATUS == 'T' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' :
                            ($item_historico->STATUS == 'C' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' :
                                'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300') }}">
                                                                    {{$item_historico->STATUS_DESCRICAO}}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <div class="mb-4">
                                                            <p class="text-sm text-gray-500 dark:text-gray-400">Histórico:</p>
                                                            <div
                                                                class="mt-1 p-3 bg-white dark:bg-gray-800 rounded border border-gray-200 dark:border-gray-600">
                                                                {{$item_historico->HISTORICO}}
                                                            </div>
                                                        </div>

                                                        <div class="mb-4">
                                                            <p class="text-sm text-gray-500 dark:text-gray-400">Usuário:</p>
                                                            <div class="flex items-center mt-1">
                                                                <div
                                                                    class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-gray-600 dark:text-gray-300">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2"
                                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                        </path>
                                                                    </svg>
                                                                </div>
                                                                <span class="ml-2 font-medium">{{$item_historico->NAME}}</span>
                                                            </div>
                                                        </div>

                                                        <!-- Botões de ação com animação -->
                                                        <div class="flex space-x-2 mt-4">
                                                            <button data-modal-target="edit-modal-{{$item_historico->CD_ITREGISTRO}}"
                                                                data-modal-toggle="edit-modal-{{$item_historico->CD_ITREGISTRO}}"
                                                                class="flex items-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition-all duration-200 transform hover:scale-105">
                                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                    </path>
                                                                </svg>
                                                                Editar
                                                            </button>

                                                            <form
                                                                action="{{ route('solicitacao.itdestroy', $item_historico->CD_ITREGISTRO) }}"
                                                                method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    onclick="return confirm('Tem certeza que deseja excluir este registro?')"
                                                                    class="flex items-center text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800 transition-all duration-200 transform hover:scale-105">
                                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2"
                                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                        </path>
                                                                    </svg>
                                                                    Excluir
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal de Edição (com melhorias visuais) -->
                                            <div id="edit-modal-{{$item_historico->CD_ITREGISTRO}}" tabindex="-1" aria-hidden="true"
                                                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full backdrop-blur-sm transition-all duration-300">
                                                <div class="relative p-4 w-full max-w-md max-h-full">
                                                    <div
                                                        class="relative bg-white rounded-xl shadow-2xl dark:bg-gray-800 transform transition-all duration-300 scale-100 opacity-100 border border-gray-200 dark:border-gray-700">
                                                        <!-- Cabeçalho do modal -->
                                                        <div
                                                            class="flex items-center justify-between p-5 border-b rounded-t dark:border-gray-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700">
                                                            <h3
                                                                class="text-xl font-semibold text-gray-900 dark:text-white flex items-center">
                                                                <svg class="w-6 h-6 mr-2 text-blue-600 dark:text-blue-400" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                    </path>
                                                                </svg>
                                                                Editar Movimentação
                                                            </h3>
                                                            <button type="button"
                                                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white transition-all duration-200 transform hover:rotate-90"
                                                                data-modal-toggle="edit-modal-{{$item_historico->CD_ITREGISTRO}}">
                                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                                    fill="none" viewBox="0 0 14 14">
                                                                    <path stroke="currentColor" stroke-linecap="round"
                                                                        stroke-linejoin="round" stroke-width="2"
                                                                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                                                </svg>
                                                                <span class="sr-only">Fechar modal</span>
                                                            </button>
                                                        </div>

                                                        <!-- Formulário -->
                                                        <form class="p-5"
                                                            action="{{route('solicitacao.itupdate', $item_historico->CD_ITREGISTRO)}}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="ID_REGISTRO" value="{{$solicitacao->CD_REGISTRO}}">

                                                            <!-- Campo de histórico com contador de caracteres -->
                                                            <div class="mb-5">
                                                                <label for="edit-message-{{$item_historico->CD_ITREGISTRO}}"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white flex justify-between">
                                                                    <span>Histórico</span>
                                                                    <span class="text-xs text-gray-500 dark:text-gray-400"
                                                                        id="edit-char-count-{{$item_historico->CD_ITREGISTRO}}">{{strlen($item_historico->HISTORICO)}}/500
                                                                        caracteres</span>
                                                                </label>
                                                                <div class="relative">
                                                                    <textarea id="edit-message-{{$item_historico->CD_ITREGISTRO}}" rows="4"
                                                                        name="IT_HISTORICO" maxlength="500"
                                                                        class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200"
                                                                        onkeyup="document.getElementById('edit-char-count-{{$item_historico->CD_ITREGISTRO}}').textContent = this.value.length + '/500 caracteres'">{{$item_historico->HISTORICO}}</textarea>
                                                                    <div class="absolute bottom-2 right-2 text-gray-400 dark:text-gray-500">
                                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2"
                                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Data e hora com melhor visualização -->
                                                            <div class="mb-5">
                                                                <label
                                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Data
                                                                    e Hora</label>
                                                                <div class="grid grid-cols-2 gap-3">
                                                                    <div class="relative">
                                                                        <div
                                                                            class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                                                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400"
                                                                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                                                fill="currentColor" viewBox="0 0 20 20">
                                                                                <path
                                                                                    d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                                            </svg>
                                                                        </div>
                                                                        <input datepicker id="edit-date-{{$item_historico->CD_ITREGISTRO}}"
                                                                            datepicker-format="dd/mm/yyyy" name="IT_DATE" type="text"
                                                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200"
                                                                            placeholder="DD/MM/AAAA"
                                                                            value="{{ \Carbon\Carbon::parse($item_historico->DT_ITREGISTRO)->format('d/m/Y') }}">
                                                                    </div>
                                                                    <div class="relative">
                                                                        <div
                                                                            class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                                                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400"
                                                                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                                                fill="currentColor" viewBox="0 0 24 24">
                                                                                <path fill-rule="evenodd"
                                                                                    d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z"
                                                                                    clip-rule="evenodd" />
                                                                            </svg>
                                                                        </div>
                                                                        <input type="time" id="edit-time-{{$item_historico->CD_ITREGISTRO}}"
                                                                            name="IT_HOUR"
                                                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200"
                                                                            value="{{ \Carbon\Carbon::parse($item_historico->DT_ITREGISTRO)->format('H:i') }}"
                                                                            required />
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Status com ícones para cada opção -->
                                                            <div class="mb-5">
                                                                <label for="edit-status-{{$item_historico->CD_ITREGISTRO}}"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status</label>
                                                                <div class="relative">
                                                                    <select name="IT_STATUS"
                                                                        id="edit-status-{{$item_historico->CD_ITREGISTRO}}"
                                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 pl-10 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200 appearance-none">
                                                                        <option value="S" {{ $item_historico->STATUS == 'S' ? 'selected' : '' }}>SOLICITADO</option>
                                                                        <option value="A" {{ $item_historico->STATUS == 'A' ? 'selected' : '' }}>AGUARDANDO</option>
                                                                        <option value="G" {{ $item_historico->STATUS == 'G' ? 'selected' : '' }}>AGENDADO</option>
                                                                        <option value="T" {{ $item_historico->STATUS == 'T' ? 'selected' : '' }}>ATENDIDO</option>
                                                                        <option value="C" {{ $item_historico->STATUS == 'C' ? 'selected' : '' }}>CANCELADO</option>
                                                                        <option value="N" {{ $item_historico->STATUS == 'N' ? 'selected' : '' }}>NÃO ATENDIDO</option>
                                                                    </select>
                                                                    <div
                                                                        class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                                        <svg id="edit-status-icon-{{$item_historico->CD_ITREGISTRO}}"
                                                                            class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2"
                                                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                        </svg>
                                                                    </div>
                                                                    <div
                                                                        class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Botões de ação -->
                                                            <div
                                                                class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                                                                <button type="button"
                                                                    class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600 transition-all duration-300"
                                                                    data-modal-toggle="edit-modal-{{$item_historico->CD_ITREGISTRO}}">
                                                                    Cancelar
                                                                </button>
                                                                <button type="submit"
                                                                    class="text-white inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:from-blue-600 dark:to-blue-800 dark:focus:ring-blue-800 transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                                                    <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path fill-rule="evenodd"
                                                                            d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                                                            clip-rule="evenodd"></path>
                                                                    </svg>
                                                                    Salvar Alterações
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para adicionar nova movimentação (com melhorias visuais) -->
    <div id="crud-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full backdrop-blur-sm transition-all duration-300">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div
                class="relative bg-white rounded-xl shadow-2xl dark:bg-gray-800 transform transition-all duration-300 scale-100 opacity-100 border border-gray-200 dark:border-gray-700">
                <!-- Cabeçalho do modal -->
                <div
                    class="flex items-center justify-between p-5 border-b rounded-t dark:border-gray-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Nova Movimentação
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white transition-all duration-200 transform hover:rotate-90"
                        data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Fechar modal</span>
                    </button>
                </div>

                <!-- Formulário -->
                <form class="p-5" action="{{route('solicitacao.itstore')}}" method="POST">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="ID_REGISTRO" value="{{$solicitacao->CD_REGISTRO}}">

                    <!-- Campo de histórico com contador de caracteres -->
                    <div class="mb-5">
                        <label for="message"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white flex justify-between">
                            <span>Histórico</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400" id="char-count">0/500
                                caracteres</span>
                        </label>
                        <div class="relative">
                            <textarea id="message" rows="4" name="IT_HISTORICO" maxlength="500"
                                class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200"
                                placeholder="Descreva detalhes sobre esta movimentação..."
                                onkeyup="document.getElementById('char-count').textContent = this.value.length + '/500 caracteres'"></textarea>
                            <div class="absolute bottom-2 right-2 text-gray-400 dark:text-gray-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Data e hora com melhor visualização -->
                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Data e Hora</label>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="relative">
                                <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                    </svg>
                                </div>
                                <input datepicker id="default-datepicker" datepicker-format="dd/mm/yyyy" name="IT_DATE"
                                    type="text"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200"
                                    placeholder="DD/MM/AAAA" value="{{ \Carbon\Carbon::now()->format('d/m/Y') }}">
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd"
                                            d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="time" id="time" name="IT_HOUR"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200"
                                    value="{{ \Carbon\Carbon::now()->format('H:i') }}" required />
                            </div>
                        </div>
                    </div>

                    <!-- Status com ícones para cada opção -->
                    <div class="mb-5">
                        <label for="status"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status</label>
                        <div class="relative">
                            <select name="IT_STATUS" id="status"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 pl-10 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-all duration-200 appearance-none">
                                <option value="S">SOLICITADO</option>
                                <option value="A">AGUARDANDO</option>
                                <option value="G">AGENDADO</option>
                                <option value="T">ATENDIDO</option>
                                <option value="C">CANCELADO</option>
                                <option value="N">NÃO ATENDIDO</option>
                            </select>
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg id="status-icon" class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Botões de ação -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button"
                            class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600 transition-all duration-300"
                            data-modal-toggle="crud-modal">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="text-white inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:from-blue-600 dark:to-blue-800 dark:focus:ring-blue-800 transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                            <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Registrar Movimentação
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Adicione este script para animações adicionais -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.getElementById('status');
            const statusIcon = document.getElementById('status-icon');

            // Ícones para cada status
            const statusIcons = {
                'S': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>',
                'A': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                'G': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>',
                'T': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                'C': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                'N': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
            };

            // Atualiza o ícone quando o status muda
            function updateStatusIcon() {
                statusIcon.innerHTML = statusIcons[statusSelect.value];
            }

            // Define o ícone inicial
            updateStatusIcon();

            // Adiciona evento para atualizar o ícone quando o status mudar
            statusSelect.addEventListener('change', updateStatusIcon);

            // Efeito de entrada do modal
            const modalToggle = document.querySelectorAll('[data-modal-toggle="crud-modal"]');
            modalToggle.forEach(button => {
                button.addEventListener('click', function () {
                    const modal = document.getElementById('crud-modal');
                    if (modal.classList.contains('hidden')) {
                        // Abrindo o modal
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                        setTimeout(() => {
                            const modalContent = modal.querySelector('.relative.bg-white');
                            modalContent.classList.add('scale-100', 'opacity-100');
                            modalContent.classList.remove('scale-95', 'opacity-0');
                        }, 10);
                    } else {
                        // Fechando o modal
                        const modalContent = modal.querySelector('.relative.bg-white');
                        modalContent.classList.remove('scale-100', 'opacity-100');
                        modalContent.classList.add('scale-95', 'opacity-0');
                        setTimeout(() => {
                            modal.classList.add('hidden');
                            modal.classList.remove('flex');
                        }, 300);
                    }
                });
            });
        });
    </script>

    <style>
        /* Animação para o modal */
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Estilização para o select de status */
        #status option {
            padding: 10px;
        }

        /* Animação para o botão de salvar */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.5);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
            }
        }

        button[type="submit"]:hover {
            animation: pulse 1.5s infinite;
        }
    </style>
</x-app-layout>