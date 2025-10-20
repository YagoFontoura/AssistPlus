<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Aniversariantes</title>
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
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            padding: 1.5rem;
        }

        .report-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .report-title {
            color: #1e40af;
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .month-badge {
            background-color: #3b82f6;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            display: inline-block;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .birthday-icon {
            color: #ef4444;
            margin-right: 0.5rem;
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
        }

        table thead th {
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        table tbody td {
            font-weight: 400;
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
                <i class="fas fa-birthday-cake birthday-icon"></i>
                Relatório de Aniversariantes
            </h1>
            <div class="month-badge">
                Mês de {{ $mes }}
            </div>
        </div>

        <div class="report-content">
            @if($aniversariantes->isNotEmpty())
                <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50" role="alert">
                    <i class="fas fa-info-circle mr-1"></i>
                    Total de aniversariantes: {{ $aniversariantes->count() }}
                </div>

                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                        <thead class="text-xs text-white uppercase bg-blue-600">
                            <tr>
                                <th scope="col" class="px-6 py-3 w-2/3">Nome</th>
                                <th scope="col" class="px-6 py-3 w-1/3">Data de Aniversário</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aniversariantes as $aniversariante)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        <i class="fas fa-user birthday-icon"></i>
                                        {{ $aniversariante->NM_CIDADAO }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <i class="far fa-calendar-alt mr-2"></i>
                                        {{ $aniversariante->aniversario }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-message">
                    <i class="fas fa-calendar-times text-3xl mb-3 block"></i>
                    <p>Não há aniversariantes registrados para o mês de {{ $mes }}.</p>
                </div>
            @endif
        </div>

        <div class="footer">
            <p>Relatório gerado em {{ date('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>
</body>

</html>