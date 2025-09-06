<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abastecimentos - Sistema de Abastecimentos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <x-navbar current-page="abastecidas" />

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Histórico de Abastecimentos</h2>
            <p class="mt-2 text-gray-600">Acompanhe todos os seus abastecimentos e gastos com combustível</p>
        </div>

        <!-- Stats Cards -->
        <div id="stats-container" class="hidden grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-gas-pump text-green-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total de Abastecimentos</p>
                        <p class="text-2xl font-semibold text-gray-900" id="total-refuels">0</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-tint text-blue-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Litros Abastecidos</p>
                        <p class="text-2xl font-semibold text-gray-900" id="total-liters">0L</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-dollar-sign text-yellow-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Gasto Total</p>
                        <p class="text-2xl font-semibold text-gray-900" id="total-cost">R$ 0,00</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Preço Médio</p>
                        <p class="text-2xl font-semibold text-gray-900" id="avg-price">R$ 0,00</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div id="loading" class="flex justify-center items-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
            <span class="ml-3 text-gray-600">Carregando abastecimentos...</span>
        </div>

        <!-- Error State -->
        <div id="error" class="hidden bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <i class="fas fa-exclamation-triangle text-red-400 mt-0.5 mr-3"></i>
                <div>
                    <h3 class="text-sm font-medium text-red-800">Erro ao carregar abastecimentos</h3>
                    <p class="mt-1 text-sm text-red-700" id="error-message"></p>
                </div>
            </div>
        </div>

        <!-- Fuel Records Table -->
        <div id="fuel-records-container" class="hidden">
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Lista de Abastecimentos</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Veículo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Odômetro</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Litros</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preço/L</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody id="fuel-records-tbody" class="bg-white divide-y divide-gray-200">
                            <!-- Fuel records will be inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-12">
            <i class="fas fa-gas-pump text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhum abastecimento encontrado</h3>
            <p class="text-gray-500">Registre seu primeiro abastecimento para começar o controle.</p>
        </div>
    </main>

    <script>
        // Função para carregar abastecimentos da API
        async function loadFuelRecords() {
            const loading = document.getElementById('loading');
            const error = document.getElementById('error');
            const fuelRecordsContainer = document.getElementById('fuel-records-container');
            const emptyState = document.getElementById('empty-state');
            const statsContainer = document.getElementById('stats-container');
            const errorMessage = document.getElementById('error-message');

            try {
                loading.classList.remove('hidden');
                error.classList.add('hidden');
                fuelRecordsContainer.classList.add('hidden');
                emptyState.classList.add('hidden');
                statsContainer.classList.add('hidden');

                const response = await fetch('/api/fuel-records');
                
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }

                const fuelRecords = await response.json();
                
                loading.classList.add('hidden');

                // Filtrar apenas abastecimentos não deletados
                const activeFuelRecords = fuelRecords.filter(record => !record.is_deleted);
                
                if (activeFuelRecords.length === 0) {
                    emptyState.classList.remove('hidden');
                    return;
                }

                // Ordenar por data (mais recente primeiro)
                activeFuelRecords.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

                displayFuelRecords(activeFuelRecords);
                calculateStats(activeFuelRecords);
                
                fuelRecordsContainer.classList.remove('hidden');
                statsContainer.classList.remove('hidden');

            } catch (err) {
                console.error('Erro ao carregar abastecimentos:', err);
                loading.classList.add('hidden');
                error.classList.remove('hidden');
                errorMessage.textContent = err.message;
            }
        }

        // Função para exibir os abastecimentos
        function displayFuelRecords(fuelRecords) {
            const tbody = document.getElementById('fuel-records-tbody');

            tbody.innerHTML = fuelRecords.map(record => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${formatDate(record.created_at)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="flex items-center">
                            <i class="fas fa-car text-gray-400 mr-2"></i>
                            ${record.vehicle ? record.vehicle.name : 'Veículo não encontrado'}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${record.odometer} km
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${parseFloat(record.fuel_amount).toFixed(2)}L
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        R$ ${parseFloat(record.fuel_price_per_unit).toFixed(2)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        R$ ${parseFloat(record.total_cost).toFixed(2)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            ${record.fuel_type}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${record.full_tank ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">
                            ${record.full_tank ? 'Tanque Cheio' : 'Parcial'}
                        </span>
                    </td>
                </tr>
            `).join('');
        }

        // Função para calcular estatísticas
        function calculateStats(fuelRecords) {
            const totalRefuels = fuelRecords.length;
            const totalLiters = fuelRecords.reduce((sum, record) => sum + parseFloat(record.fuel_amount), 0);
            const totalCost = fuelRecords.reduce((sum, record) => sum + parseFloat(record.total_cost), 0);
            const avgPrice = totalLiters > 0 ? totalCost / totalLiters : 0;

            document.getElementById('total-refuels').textContent = totalRefuels;
            document.getElementById('total-liters').textContent = totalLiters.toFixed(2) + 'L';
            document.getElementById('total-cost').textContent = 'R$ ' + totalCost.toFixed(2);
            document.getElementById('avg-price').textContent = 'R$ ' + avgPrice.toFixed(2);
        }

        // Função para formatar data
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('pt-BR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Carregar abastecimentos quando a página carregar
        document.addEventListener('DOMContentLoaded', loadFuelRecords);
    </script>
</body>
</html>
