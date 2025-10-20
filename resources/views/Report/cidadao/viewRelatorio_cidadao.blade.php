<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Cidadão</title>
    <!-- Flowbite CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.css" rel="stylesheet" />
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
            padding: 20px;
        }

        .report-container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 1.5rem;
        }

        .report-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .report-title {
            color: #1e40af;
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .report-subtitle {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .empty-message {
            text-align: center;
            padding: 2rem 1rem;
            color: #6b7280;
            font-size: 1rem;
            background-color: #f9fafb;
            border-radius: 0.375rem;
            font-weight: 300;
        }

        .footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #6b7280;
            font-weight: 300;
            border-top: 1px solid #e5e7eb;
            padding-top: 1rem;
        }

        table thead th {
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        table tbody td {
            font-weight: 400;
        }

        .table-container {
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f3f4f6;
        }

        .table-striped tbody tr:nth-child(even) {
            background-color: #ffffff;
        }

        .table-header {
            background: linear-gradient(90deg, #1e40af, #3b82f6);
        }

        .info-card {
            border-left: 4px solid #3b82f6;
        }

        @media print {
            body {
                background-color: white;
                padding: 0;
            }

            .report-container {
                box-shadow: none;
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="report-container">
        <div class="report-header">
            <h1 class="report-title">
                <i class="fas fa-users mr-2"></i>
                Relatório de Cidadão
            </h1>
            <p class="report-subtitle">
                Sistema de Gestão Municipal
            </p>
        </div>

        <div class="report-content">
            @if(count($cidadaos) > 0)
                <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 info-card flex items-center" role="alert">
                    <i class="fas fa-info-circle text-xl mr-3"></i>
                    <div>
                        <span class="font-medium">Informação:</span> Total de cidadãos encontrados:
                        <strong>{{ count($cidadaos) }}</strong>
                    </div>
                </div>

                <div class="relative overflow-x-auto shadow-md sm:rounded-lg table-container">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 table-striped">
                        <thead class="text-xs text-white uppercase table-header">
                            <tr>
                                <th scope="col" class="px-4 py-3">Cidadão</th>
                                <th scope="col" class="px-4 py-3">E-mail</th>
                                <th scope="col" class="px-4 py-3">Data de Nascimento</th>
                                <th scope="col" class="px-4 py-3">CPF</th>
                                <th scope="col" class="px-4 py-3">Telefone</th>
                                <th scope="col" class="px-4 py-3">Endereço</th>
                                <th scope="col" class="px-4 py-3">Bairro</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cidadaos as $cidadao)
                                <tr class="border-b hover:bg-gray-100 transition-colors duration-200">
                                    <td class="px-4 py-3 font-medium text-gray-900">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-blue-500"></i>
                                            </div>
                                            {{ $cidadao->NM_CIDADAO }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                            {{ $cidadao->EMAIL }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <i class="far fa-calendar-alt text-gray-400 mr-2"></i>
                                            {{ \Carbon\Carbon::parse($cidadao->DT_NASCIMENTO)->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-id-card text-gray-400 mr-2"></i>
                                            {{ Str::of($cidadao->NR_CPF)->replaceMatches('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-phone text-gray-400 mr-2"></i>
                                            {{ Str::of($cidadao->NR_TELEFONE)->replaceMatches('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                            {{ $cidadao->DS_ENDERECO }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-map text-gray-400 mr-2"></i>
                                            {{ $cidadao->DS_BAIRRO }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-message">
                    <div class="p-6 text-center">
                        <i class="fas fa-users-slash text-4xl text-gray-400 mb-4 block"></i>
                        <h3 class="text-lg font-medium text-gray-700 mb-1">Nenhum registro encontrado</h3>
                        <p class="text-gray-500">Não há cidadãos registrados no sistema.</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="footer">
            <div class="flex justify-between items-center text-gray-500">
                <div>
                    <i class="far fa-calendar-alt mr-1"></i> Gerado em: {{ date('d/m/Y') }}
                </div>
                <div>
                    <i class="far fa-clock mr-1"></i> Horário: {{ date('H:i:s') }}
                </div>
                <div>
                    <i class="fas fa-user-shield mr-1"></i> Sistema de Gestão Municipal
                </div>
            </div>
        </div>
    </div>

    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>
</body>

</html>
