@php
    use Illuminate\Support\Str;
@endphp
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Solicitações</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #1e40af;
            --accent-color: #dbeafe;
            --text-color: #1f2937;
            --light-gray: #f3f4f6;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
        }

        .report-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 1.5rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--light-gray);
        }

        .report-title {
            font-size: 1.875rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .report-date {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .table-responsive {
            overflow-x: auto;
            margin-bottom: 1.5rem;
        }

        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 0.375rem;
            overflow: hidden;
        }

        .data-table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            text-align: left;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
        }

        .data-table tbody tr {
            border-bottom: 1px solid var(--light-gray);
        }

        .data-table tbody tr:nth-child(even) {
            background-color: var(--light-gray);
        }

        .data-table tbody tr:hover {
            background-color: var(--accent-color);
        }

        .data-table td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
        }

        .report-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.75rem;
            color: #6b7280;
        }

        @media print {
            body {
                background-color: white;
            }

            .report-container {
                box-shadow: none;
                margin: 0;
                max-width: 100%;
            }

            .data-table thead th {
                background-color: #e5e7eb;
                color: black;
            }
        }
    </style>
</head>

<body>
    <div class="report-container">
        <div class="report-header">
            <div>
                <h1 class="report-title">Relatório de Atendimentos</h1>
                <p class="report-date">Gerado em: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
            </div>

        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cidadão</th>
                        <th>Data</th>
                        <th>Solicitante</th>
                        <th>Telefone</th>
                        <th>Área</th>
                        <th>Tipo de Pedido</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($solicitacoes as $solicitacao)
                        <tr>
                            <td>{{ $solicitacao->CD_REGISTRO }}</td>
                            <td>{{ $solicitacao->NM_CIDADAO }}</td>
                            <td>{{ \Carbon\Carbon::parse($solicitacao->DT_REGISTRO)->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $solicitacao->NM_SOLICITANTE }}</td>
                            <td>{{ Str::of($solicitacao->NR_TELEFONE)->replaceMatches('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3') }}
                            </td>
                            <td>{{ $solicitacao->DS_AREA }}</td>
                            <td>{{ $solicitacao->DS_TIP_PED }}</td>
                            <td>
                                @switch($solicitacao->STATUS)
                                    @case('S')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Solicitado</span>
                                        @break
                                    @case('A')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Aguardando</span>
                                        @break
                                    @case('G')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Agendado</span>
                                        @break
                                    @case('T')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                                        @break
                                    @case('C')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Cancelado</span>
                                        @break
                                    @case('N')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Não Atendido</span>
                                        @break
                                    @default
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $solicitacao->CD_STATUS }}</span>
                                @endswitch
                            </td>
                        </tr>
                    @endforeach

                    @if(count($solicitacoes) == 0)
                        <tr>
                            <td colspan="8" class="text-center py-4">Nenhuma solicitação encontrada</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-center mt-4">
            <div>
                <span class="text-sm text-gray-700">
                    Mostrando <span class="font-semibold">{{ count($solicitacoes) }}</span> solicitações
                </span>
            </div>
        </div>

        <div class="report-footer">
            <p>© {{ date('Y') }} - Sistema de Gestão de Solicitações</p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>
</body>

</html>
