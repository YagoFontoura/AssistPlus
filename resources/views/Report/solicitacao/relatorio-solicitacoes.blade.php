@include('layouts.flowbite')

<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
            <div class="p-8">
                <div class="flex items-center mb-8">
                    <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Relatório de Atendimento</h1>
                </div>

                <form id="relatorioForm" action="{{ route('relatorio.solicitacoes') }}" method="GET" class="space-y-6">
                    <div class="relative">
                        <label class="flex items-center text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            ÁREA
                        </label>
                        <select name="CD_AREA" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="" selected>Todos</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->CD_AREA }}">{{ $area->DS_AREA }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="relative">
                        <label class="flex items-center text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            TIPO DO PEDIDO
                        </label>
                        <div class="relative">
                            <select name="CD_TIP_PED" id="tipoSelect" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="">Todos</option>
                                @foreach($tipos_pedidos as $tipo)
                                    <option value="{{ $tipo->CD_TIP_PED }}">{{ $tipo->DS_TIP_PED }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="tipos[]" id="tiposHidden">
                        </div>
                    </div>

                    <div class="relative">
                        <label class="flex items-center text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            STATUS DO ATENDIMENTO
                        </label>
                        <select name="status" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="" selected>Todos</option>
                            <option value="S">Solicitado</option>
                            <option value="A">Aguardando</option>
                            <option value="G">Agendado</option>
                            <option value="T">Atendido</option>
                            <option value="C">Cancelado</option>
                            <option value="N">Não Atendido</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="relative">
                            <label class="flex items-center text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Data Início
                            </label>
                            <input id="datepicker-range-start" name="data_inicio" type="text" placeholder="dd/mm/yyyy" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div class="relative">
                            <label class="flex items-center text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Data Fim
                            </label>
                            <input id="datepicker-range-end" name="data_fim" type="text" placeholder="dd/mm/yyyy" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                    </div>

                    <button id="submitButton" type="submit" class="w-full md:w-auto px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center">
                        <svg id="spinner" class="hidden animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span id="buttonText">Gerar Relatório</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('relatorioForm');
            const button = document.getElementById('submitButton');
            const spinner = document.getElementById('spinner');
            const buttonText = document.getElementById('buttonText');

            const formatDate = (input) => {
                input.addEventListener('input', (e) => {
                    let value = e.target.value.replace(/\D/g, '');
                    let formatted = '';

                    if (value.length > 0) {
                        formatted += value.substring(0, 2);
                    }
                    if (value.length > 2) {
                        formatted += '/' + value.substring(2, 4);
                    }
                    if (value.length > 4) {
                        formatted += '/' + value.substring(4, 8);
                    }

                    e.target.value = formatted;
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && (input.value.endsWith('/') || input.value.length === 1)) {
                        input.value = input.value.slice(0, -1);
                        e.preventDefault();
                    }
                });
            };

            ['datepicker-range-start', 'datepicker-range-end'].forEach(id => {
                const input = document.getElementById(id);
                if (input) formatDate(input);
            });

            // Multiple select para tipos
            const tipoSelect = document.getElementById('tipoSelect');
            const tiposHidden = document.getElementById('tiposHidden');

            tipoSelect.addEventListener('change', () => {
                const selected = Array.from(tipoSelect.selectedOptions).map(option => option.value).filter(v => v);
                tiposHidden.value = selected.join(',');
            });

            form.addEventListener('submit', () => {
                spinner.classList.remove('hidden');
                buttonText.textContent = 'Processando...';
                button.disabled = true;
                setTimeout(() => {
                    spinner.classList.add('hidden');
                    buttonText.textContent = 'Gerar Relatório';
                    button.disabled = false;
                }, 5000);
            });
        });
    </script>
</x-app-layout>

