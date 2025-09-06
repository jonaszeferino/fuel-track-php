<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veículos - Sistema de Abastecimentos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <x-navbar current-page="veiculos" />

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Lista de Veículos</h2>
            <p class="mt-2 text-gray-600">Gerencie seus veículos e acompanhe os abastecimentos</p>
        </div>

        <!-- Loading State -->
        <div id="loading" class="flex justify-center items-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            <span class="ml-3 text-gray-600">Carregando veículos...</span>
        </div>

        <!-- Error State -->
        <div id="error" class="hidden bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <i class="fas fa-exclamation-triangle text-red-400 mt-0.5 mr-3"></i>
                <div>
                    <h3 class="text-sm font-medium text-red-800">Erro ao carregar veículos</h3>
                    <p class="mt-1 text-sm text-red-700" id="error-message"></p>
                </div>
            </div>
        </div>

        <!-- Vehicles Grid -->
        <div id="vehicles-container" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Vehicle cards will be inserted here -->
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-12">
            <i class="fas fa-car text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhum veículo encontrado</h3>
            <p class="text-gray-500">Adicione seu primeiro veículo para começar a controlar os abastecimentos.</p>
        </div>
    </main>

    <script>
        // Função para carregar veículos da API
        async function loadVehicles() {
            const loading = document.getElementById('loading');
            const error = document.getElementById('error');
            const vehiclesContainer = document.getElementById('vehicles-container');
            const emptyState = document.getElementById('empty-state');
            const errorMessage = document.getElementById('error-message');

            try {
                loading.classList.remove('hidden');
                error.classList.add('hidden');
                vehiclesContainer.classList.add('hidden');
                emptyState.classList.add('hidden');

                const response = await fetch('/api/vehicles');
                
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }

                const vehicles = await response.json();
                
                loading.classList.add('hidden');

                if (vehicles.length === 0) {
                    emptyState.classList.remove('hidden');
                    return;
                }

                // Filtrar apenas veículos não deletados
                const activeVehicles = vehicles.filter(vehicle => !vehicle.is_deleted);
                
                if (activeVehicles.length === 0) {
                    emptyState.classList.remove('hidden');
                    return;
                }

                displayVehicles(activeVehicles);
                vehiclesContainer.classList.remove('hidden');

            } catch (err) {
                console.error('Erro ao carregar veículos:', err);
                loading.classList.add('hidden');
                error.classList.remove('hidden');
                errorMessage.textContent = err.message;
            }
        }

        // Função para exibir os veículos
        function displayVehicles(vehicles) {
            const container = document.getElementById('vehicles-container');
            const vehiclesGrid = container.querySelector('.grid');

            vehiclesGrid.innerHTML = vehicles.map(vehicle => `
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">${vehicle.name}</h3>
                                ${vehicle.subtitle ? `<p class="text-sm text-gray-600 mb-3">${vehicle.subtitle}</p>` : ''}
                                
                                <div class="space-y-2">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-calendar-alt w-4 mr-2"></i>
                                        <span>Ano: ${vehicle.year}</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-gas-pump w-4 mr-2"></i>
                                        <span>Capacidade: ${vehicle.tank_capacity}L</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <i class="fas fa-clock w-4 mr-2"></i>
                                        <span>Cadastrado em: ${formatDate(vehicle.created_at)}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="ml-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-car text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <div class="flex space-x-2">
                                <button class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors duration-200">
                                    <i class="fas fa-eye mr-1"></i>
                                    Ver Detalhes
                                </button>
                                <button class="flex-1 bg-green-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-green-700 transition-colors duration-200">
                                    <i class="fas fa-plus mr-1"></i>
                                    Abastecer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Função para formatar data
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('pt-BR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        // Carregar veículos quando a página carregar
        document.addEventListener('DOMContentLoaded', loadVehicles);
    </script>
</body>
</html>
