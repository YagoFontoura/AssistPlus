@include('layouts.flowbite')
@if (session('success'))
    <div class="alert alert-success">
        <script>
            alert('{{ session('success') }}');
        </script>
    </div>
@endif
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div @class("flex justify-end mb-3")>
                <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" class="flex text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">
                    <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                    Adicionar Cidadão

                </button>
            </div>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">


                <div class="p-6 text-gray-900 dark:text-gray-100">
                <form class="max-w-md mx-auto" action="{{route('cidadao.search')}}" method="POST">
                    @csrf
                    @method('POST')
                    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Pesquisar</label>
                    <div class="relative">
                        <div class="absolute mr-3 inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="search" style="padding-left: 40px" id="default-search" name="search-input" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Procurar ID, Nomes..." required />
                        <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Pesquisar</button>
                    </div>
                </form>
                    <div @class("text-2xl mb-3")>Lista de Cidadãos</div>
                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">ID</th>
                                <th scope="col" class="px-6 py-3">NOME</th>
                                <th scope="col" class="px-6 py-3">DATA DE NASCIMENTO</th>
                                <th scope="col" class="px-6 py-3">TELEFONE</th>
                                <th scope="col" class="px-6 py-3">ENDEREÇO</th>
                                <th scope="col" class="px-6 py-3">BAIRRO</th>

                                <th scope="col" class="px-6 py-3"></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($cidadoes as $cidadao)
                                <tr class="bg-white text-black border-b dark:text-white dark:bg-gray-800 dark:border-gray-700">
                                    <td scope="col" class="px-6 py-3">{{ $cidadao->CD_CIDADAO }}</td>
                                    <td scope="col" class="px-6 py-3">{{ $cidadao->NM_CIDADAO }}</td>
                                    <td scope="col" class="px-6 py-3">{{ $cidadao->DT_NASCIMENTO }}</td>
                                    <td scope="col" class="px-6 py-3">{{ $cidadao->NR_TELEFONE }}</td>
                                    <td scope="col" class="px-6 py-3">{{ $cidadao->DS_ENDERECO }}</td>
                                    <td scope="col" class="px-6 py-3">{{ $cidadao->DS_BAIRRO }}</td>
                                    <td scope="col" class="px-6 py-3">
                                        <div class="flex gap-2" style="margin:auto;">
                                            <button
                                                    data-cidadao-id="{{$cidadao->CD_CIDADAO}}"
                                                    data-cidadao-name="{{$cidadao->NM_CIDADAO}}"
                                                    onclick="openHistoryModal({{$cidadao->CD_CIDADAO}}, '{{$cidadao->NM_CIDADAO}}')"
                                                    class="flex items-center text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:bg-green-500 dark:hover:bg-green-600 dark:focus:ring-green-800"
                                                    type="button">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Histórico
                                            </button>
                                            <form  style="margin:auto;">
                                                <button
                                                        data-id="{{$cidadao->CD_CIDADAO}}"
                                                        data-nm_cidadao="{{$cidadao->NM_CIDADAO}}"
                                                        data-nm_mae="{{$cidadao->NM_MAE}}"
                                                        data-email="{{$cidadao->EMAIL}}"
                                                        data-dt_nascimento="{{$cidadao->DT_NASCIMENTO}}"
                                                        data-nr_telefone="{{$cidadao->NR_TELEFONE}}"
                                                        data-nr_identidade="{{$cidadao->NR_IDENTIDADE}}"
                                                        data-nr_cpf="{{$cidadao->NR_CPF}}"
                                                        data-zona_eleitoral="{{$cidadao->ZONA_ELEITORAL}}"
                                                        data-secao_eleitoral="{{$cidadao->SECAO_ELEITORAL}}"
                                                        data-cep="{{$cidadao->CEP}}"
                                                        data-cidade="{{$cidadao->DS_CIDADE}}"
                                                        data-ds_endereco="{{$cidadao->DS_ENDERECO}}"
                                                        data-nr_endereco="{{$cidadao->NR_ENDERECO}}"
                                                        data-ds_bairro="{{$cidadao->DS_BAIRRO}}"
                                                        data-complemento="{{$cidadao->DS_COMPLEMENTO}}"

                                                        data-modal-target="update-modal"
                                                        data-modal-toggle="update-modal"
                                                        class="flex text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">
                                                    Editar
                                                </button>
                                            </form>
                                            <form style="margin:auto;" action="{{ route('cidadao.destroy', $cidadao['CD_CIDADAO']) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este Cidadão?');"  >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="margin:auto;" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">
                                                    Excluir
                                                </button>
                                            </form>
                                        </div>



                                    </td>
                                <tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-6 flex justify-center">
                        <nav aria-label="Page navigation">
                            @if($cidadoes->hasPages())
                                <ul class="inline-flex -space-x-px text-sm">
                                    {{-- Previous Page Link --}}
                                    @if ($cidadoes->onFirstPage())
                                        <li>
                                            <span class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-300 bg-white border border-e-0 border-gray-300 rounded-s-lg cursor-not-allowed dark:bg-gray-800 dark:border-gray-700 dark:text-gray-600">
                                                <svg class="w-3.5 h-3.5 me-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                                                </svg>
                                                Anterior
                                            </span>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ $cidadoes->previousPageUrl() }}" class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                                <svg class="w-3.5 h-3.5 me-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                                                </svg>
                                                Anterior
                                            </a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @php
                                        $currentPage = $cidadoes->currentPage();
                                        $lastPage = $cidadoes->lastPage();
                                        $startPage = max(1, $currentPage - 2);
                                        $endPage = min($lastPage, $currentPage + 2);
                                        
                                        // Ajustar para sempre mostrar 5 páginas quando possível
                                        if ($endPage - $startPage < 4) {
                                            if ($startPage == 1) {
                                                $endPage = min($lastPage, 5);
                                            } else {
                                                $startPage = max(1, $lastPage - 4);
                                            }
                                        }
                                    @endphp

                                    @for ($page = $startPage; $page <= $endPage; $page++)
                                        @if ($page == $currentPage)
                                            <li>
                                                <span aria-current="page" class="flex items-center justify-center px-3 h-8 text-blue-600 border border-gray-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $cidadoes->url($page) }}" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if ($cidadoes->hasMorePages())
                                        <li>
                                            <a href="{{ $cidadoes->nextPageUrl() }}" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                                Próximo
                                                <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                                                </svg>
                                            </a>
                                        </li>
                                    @else
                                        <li>
                                            <span class="flex items-center justify-center px-3 h-8 leading-tight text-gray-300 bg-white border border-gray-300 rounded-e-lg cursor-not-allowed dark:bg-gray-800 dark:border-gray-700 dark:text-gray-600">
                                                Próximo
                                                <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                                                </svg>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            @endif
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--INICIO MODAL DE ADICIONAR CIDADÃO--}}
    <div id="crud-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Cadastro de Cidadão
                    </h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <form class="p-4 md:p-5" action="{{route('cidadao.store')}}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NOME: <span class="text-red-400"> * </span></label>
                            <input type="text" name="NM_CIDADAO" id="NM_CIDADAO" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="JOAQUIN SILVA PEREIRA"  required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">MÃE: <span class="text-red-400"> * </span></label>
                            <input type="text" name="NM_MAE" id="NM_MAE" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="EX: ADRIANA SILVA PEREIRA"  required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">E-MAIL:</label>
                            <input type="email" name="EMAIL" id="EMAIL" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="teste@teste.com" >
                        </div>
                        <div class="col-span-2 flex gap-3 justify-center">
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">DATA DE NASCIMENTO: <span class="text-red-400"> * </span></label>
                                <input type="date" name="DT_NASCIMENTO" id="DT_NASCIMENTO" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                            </div>
                            <div class="w-full">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">TELEFONE: <span class="text-red-400"> * </span></label>
                                <input type="text" name="NR_TELEFONE" id="NR_TELEFONE" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  placeholder="Ex: (21) 9 9999-9999" required="">
                            </div>
                        </div>
                        <div class="col-span-2 flex gap-3 justify-center">
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">IDENTIDADE:</label>
                                <input type="text" name="NR_IDENTIDADE" id="NR_IDENTIDADE" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" >
                            </div>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">CPF: <span class="text-red-400"> * </span></label>
                                <input type="text" name="NR_CPF" id="NR_CPF" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  placeholder="Ex: 123.456.789-00"  required="">
                            </div>
                        </div>
                        <div class="col-span-2 flex gap-3 justify-center">
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ZONA ELEITORAL:</label>
                                <input type="number" name="ZONA_ELEITORAL" id="ZONA_ELEITORAL" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SEÇÃO ELEITORAL:</label>
                                <input type="number" name="SECAO_ELEITORAL" id="SECAO_ELEITORAL" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">CEP:</label>
                            <input type="text" name="CEP" id="CEP" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  placeholder="Ex: 20061-000" required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">CIDADE: <span class="text-red-400"> * </span></label>
                            <input type="text"  name="DS_CIDADE" id="DS_CIDADE" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ENDEREÇO: <span class="text-red-400"> * </span></label>
                            <input type="text"  name="DS_ENDERECO" id="DS_ENDERECO" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                        </div>

                        <div @class("col-span-2 flex gap-3 justify-center")>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NUMERO: <span class="text-red-400"> * </span></label>
                                <input type="number"  name="NR_ENDERECO" id="NR_ENDERECO" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                            </div>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">BAIRRO: <span class="text-red-400"> * </span></label>
                                <input type="text"  name="DS_BAIRRO" id="DS_BAIRRO" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">COMPLEMENTO:</label>
                            <input type="text" name="DS_COMPLEMENTO" id="DS_COMPLEMENTO" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="" >
                        </div>
                    </div>
                    <div @class(" flex justify-end")>
                        <button type="submit" class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">

                            <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                            Salvar Cidadão
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{--SCRIPT DE BUSCA POR CEP--}}
    <script>
        document.getElementById('CEP').addEventListener('input', function () {
            let cep = this.value.replace(/\D/g, '');
            if (cep.length === 8) {
                fetch(`/buscar-endereco/${cep}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.logradouro) {
                            document.getElementById('DS_CIDADE').value = data.localidade;
                            document.getElementById('DS_ENDERECO').value = data.logradouro;
                            document.getElementById('DS_BAIRRO').value = data.bairro;
                        } else {
                            document.getElementById('DS_CIDADE').value = "";
                            document.getElementById('DS_ENDERECO').value = "";
                            document.getElementById('DS_BAIRRO').value = "";
                        }
                    })
                    .catch(error => console.error('Erro:', error));
            }
        });
    </script>

    {{--FIM MODAL DE ADICIONAR CIDADÃO--}}

    {{--INICIO MODAL DE EDITAR CIDADÃO--}}
    <div id="update-modal" tabindex="-1"  class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Atualizar Cidadão
                    </h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="update-modal">
                        <svg class="w-3 h-3"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <form class="p-4 md:p-5" action="{{route('cidadao.update')}}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="id">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                         <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NOME: <span class="text-red-400"> * </span></label>
                            <input type="text" name="NM_CIDADAO" id="NM_CIDADAO" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="JOAQUIN SILVA PEREIRA"  required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">MÃE: <span class="text-red-400"> * </span></label>
                            <input type="text" name="NM_MAE" id="NM_MAE" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="EX: ADRIANA SILVA PEREIRA"  required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">E-MAIL:</label>
                            <input type="email" name="EMAIL" id="EMAIL" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="teste@teste.com" >
                        </div>
                        <div class="col-span-2 flex gap-3 justify-center">
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">DATA DE NASCIMENTO: <span class="text-red-400"> * </span></label>
                                <input type="date" name="DT_NASCIMENTO" id="DT_NASCIMENTO" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                            </div>
                            <div class="w-full">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">TELEFONE: <span class="text-red-400"> * </span></label>
                                <input type="text" name="NR_TELEFONE" id="NR_TELEFONE" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  placeholder="Ex: (21) 9 9999-9999" required="">
                            </div>
                        </div>
                        <div class="col-span-2 flex gap-3 justify-center">
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">IDENTIDADE:</label>
                                <input type="text" name="NR_IDENTIDADE" id="NR_IDENTIDADE" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" >
                            </div>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">CPF: <span class="text-red-400"> * </span></label>
                                <input type="text" name="NR_CPF" id="NR_CPF" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  placeholder="Ex: 123.456.789-00"  required="">
                            </div>
                        </div>
                        <div class="col-span-2 flex gap-3 justify-center">
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ZONA ELEITORAL:</label>
                                <input type="number" name="ZONA_ELEITORAL" id="ZONA_ELEITORAL" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SEÇÃO ELEITORAL:</label>
                                <input type="number" name="SECAO_ELEITORAL" id="SECAO_ELEITORAL" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">CEP:</label>
                            <input type="text" name="CEP" id="CEP" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  placeholder="Ex: 20061-000" required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">CIDADE: <span class="text-red-400"> * </span></label>
                            <input type="text"  name="DS_CIDADE" id="DS_CIDADE" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ENDEREÇO: <span class="text-red-400"> * </span></label>
                            <input type="text"  name="DS_ENDERECO" id="DS_ENDERECO" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                        </div>

                        <div @class("col-span-2 flex gap-3 justify-center")>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NUMERO: <span class="text-red-400"> * </span></label>
                                <input type="number"  name="NR_ENDERECO" id="NR_ENDERECO" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                            </div>
                            <div @class("w-full")>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">BAIRRO: <span class="text-red-400"> * </span></label>
                                <input type="text"  name="DS_BAIRRO" id="DS_BAIRRO" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"  required="">
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">COMPLEMENTO:</label>
                            <input type="text" name="DS_COMPLEMENTO" id="DS_COMPLEMENTO_UPDATE" class="bg-gray-50 uppercase border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="" >
                        </div>
                    </div>
                    <div @class(" flex justify-end")>
                        <button type="submit" class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        {{--SCRIPT PARA PUXAR INFORMAÇÕES DOS CIDADÃOS--}}
        document.addEventListener('DOMContentLoaded', function () {
            const updateButtons = document.querySelectorAll('[data-modal-target="update-modal"]');

            updateButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    const nm_cidadao = this.getAttribute('data-nm_cidadao');
                    const dt_nascimento = this.getAttribute('data-dt_nascimento');
                    const cep = this.getAttribute('data-cep');
                    const email = this.getAttribute('data-email');
                    const cidade = this.getAttribute('data-cidade');
                    const ds_bairro = this.getAttribute('data-ds_bairro');
                    const ds_endereco = this.getAttribute('data-ds_endereco');
                    const nr_endereco = this.getAttribute('data-nr_endereco');
                    const nr_identidade = this.getAttribute('data-nr_identidade');
                    const nr_cpf = this.getAttribute('data-nr_cpf');
                    const nr_telefone = this.getAttribute('data-nr_telefone');
                    const secao_eleitoral = this.getAttribute('data-secao_eleitoral');
                    const zona_eleitoral = this.getAttribute('data-zona_eleitoral');
                    const nm_mae = this.getAttribute('data-nm_mae');
                    const complemento = this.getAttribute('data-complemento');

                    const modal = document.getElementById('update-modal');

                    modal.querySelector('input[name="id"]').value = id;
                    modal.querySelector('input[name="NM_CIDADAO"]').value = nm_cidadao;
                    modal.querySelector('input[name="EMAIL"]').value = email;
                    modal.querySelector('input[name="DT_NASCIMENTO"]').value = dt_nascimento;
                    modal.querySelector('input[name="CEP"]').value = cep;
                    modal.querySelector('input[name="DS_CIDADE"]').value = cidade;
                    modal.querySelector('input[name="DS_BAIRRO"]').value = ds_bairro;
                    modal.querySelector('input[name="DS_ENDERECO"]').value = ds_endereco;
                    modal.querySelector('input[name="NR_IDENTIDADE"]').value = nr_identidade;
                    modal.querySelector('input[name="NR_CPF"]').value = nr_cpf;
                    modal.querySelector('input[name="NR_TELEFONE"]').value = nr_telefone;
                    modal.querySelector('input[name="SECAO_ELEITORAL"]').value = secao_eleitoral;
                    modal.querySelector('input[name="ZONA_ELEITORAL"]').value = zona_eleitoral;
                    modal.querySelector('input[name="NR_ENDERECO"]').value = nr_endereco;
                    modal.querySelector('input[name="NM_MAE"]').value = nm_mae;
                    modal.querySelector('input[name="DS_COMPLEMENTO"]').value = complemento;
                });
            });
        });
    </script>
    {{--FIM MODAL DE EDITAR CIDADÃO--}}

    {{--INICIO MODAL DE HISTÓRICO--}}
    <div id="history-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-4xl max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Histórico de Solicitações - <span id="citizen-name"></span>
                    </h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="history-modal">
                        <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Fechar modal</span>
                    </button>
                </div>
                
                <!-- Modal body -->
                <div class="p-4 md:p-5">
                    <div id="history-loading" class="flex justify-center items-center py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
                        <span class="ml-3 text-gray-700 dark:text-gray-300">Carregando histórico...</span>
                    </div>
                    
                    <div id="history-content" class="hidden">
                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-4 py-3">ID</th>
                                        <th scope="col" class="px-4 py-3">Data</th>
                                        <th scope="col" class="px-4 py-3">Área</th>
                                        <th scope="col" class="px-4 py-3">Tipo</th>
                                        <th scope="col" class="px-4 py-3">Status</th>
                                        <th scope="col" class="px-4 py-3">Descrição</th>
                                    </tr>
                                </thead>
                                <tbody id="history-table-body">
                                    <!-- Dados serão inseridos aqui via JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div id="no-history" class="hidden text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400">Nenhuma solicitação encontrada para este cidadão.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--FIM MODAL DE HISTÓRICO--}}

    <script>
        function openHistoryModal(cidadaoId, cidadaoName) {
            document.getElementById('citizen-name').textContent = cidadaoName;
            
            // Mostrar modal
            const modal = document.getElementById('history-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Mostrar loading
            document.getElementById('history-loading').classList.remove('hidden');
            document.getElementById('history-content').classList.add('hidden');
            document.getElementById('no-history').classList.add('hidden');
            
            // Fazer requisição AJAX
            fetch(`/cadastro/cidadao/history/${cidadaoId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('history-loading').classList.add('hidden');
                    
                    if (data.length === 0) {
                        document.getElementById('no-history').classList.remove('hidden');
                    } else {
                        document.getElementById('history-content').classList.remove('hidden');
                        populateHistoryTable(data);
                    }
                })
                .catch(error => {
                    console.error('Erro ao carregar histórico:', error);
                    document.getElementById('history-loading').classList.add('hidden');
                    document.getElementById('no-history').classList.remove('hidden');
                    document.getElementById('no-history').innerHTML = `
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-red-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-red-500 dark:text-red-400">Erro ao carregar histórico. Tente novamente.</p>
                        </div>
                    `;
                });
        }

        function populateHistoryTable(data) {
            const tbody = document.getElementById('history-table-body');
            tbody.innerHTML = '';
            
            data.forEach(item => {
                const statusBadge = getStatusBadge(item.STATUS);
                const date = new Date(item.DT_REGISTRO).toLocaleString('pt-BR');
                
                const row = `
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">${item.CD_REGISTRO}</td>
                        <td class="px-4 py-3">${date}</td>
                        <td class="px-4 py-3">
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                                ${item.DS_AREA || 'N/A'}
                            </span>
                        </td>
                        <td class="px-4 py-3">${item.DS_TIP_PED || 'N/A'}</td>
                        <td class="px-4 py-3">${statusBadge}</td>
                        <td class="px-4 py-3 max-w-xs truncate" title="${item.DS_DESCRICAO || 'Sem descrição'}">${item.DS_DESCRICAO || 'Sem descrição'}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        function getStatusBadge(status) {
            const statusMap = {
                'S': { text: 'Solicitado', color: 'blue' },
                'A': { text: 'Aguardando', color: 'yellow' },
                'G': { text: 'Agendado', color: 'purple' },
                'T': { text: 'Atendido', color: 'green' },
                'C': { text: 'Cancelado', color: 'gray' },
                'N': { text: 'Não Atendido', color: 'red' }
            };
            
            const statusInfo = statusMap[status] || { text: status || 'N/A', color: 'gray' };
            
            return `<span class="px-2 py-1 text-xs font-semibold rounded-full bg-${statusInfo.color}-100 text-${statusInfo.color}-800 dark:bg-${statusInfo.color}-900 dark:text-${statusInfo.color}-300">${statusInfo.text}</span>`;
        }

        // Fechar modal ao clicar no botão de fechar
        document.addEventListener('DOMContentLoaded', function() {
            const closeButtons = document.querySelectorAll('[data-modal-toggle="history-modal"]');
            closeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const modal = document.getElementById('history-modal');
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });
            });
            
            // Fechar modal ao clicar no backdrop
            document.getElementById('history-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                    this.classList.remove('flex');
                }
            });
        });
    </script>
</x-app-layout>

