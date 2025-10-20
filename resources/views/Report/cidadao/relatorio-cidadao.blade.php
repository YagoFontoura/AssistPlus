@include('layouts.flowbite')

<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 @class('text-4xl font-extrabold dark:text-white')>Relatório de Cidadão</h1>
                    <form action="{{ route('gerar.relatorio.cidadao') }}" method="GET">
                        <div class="col-span-2 mt-3">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">BAIRRO:</label>
                            <select type="text" name="CD_BAIRRO" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                                <option value="" selected disabled>Selecione um bairro...</option>
                                <option value="TODOS">TODOS</option>
                                @foreach($cidadaos as $cidadao)
                                    <option value={{$cidadao->DS_BAIRRO}}>{{$cidadao->DS_BAIRRO}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button @class('mt-3 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800') type="submit">Gerar Relatório</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>