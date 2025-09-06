<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Histórico de Abastecimentos</h2>
                    <p class="mt-2 text-gray-600">Acompanhe todos os seus abastecimentos e gastos com combustível</p>
                </div>
                <button id="add-fuel-record-btn" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Adicionar Abastecimento
                </button>
            </div>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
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

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2">
        <!-- Toast notifications will be inserted here -->
    </div>

    <!-- Modal de Confirmação de Exclusão -->
    <div id="delete-confirm-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-4">Confirmar Exclusão</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Tem certeza que deseja excluir este abastecimento? Esta ação não pode ser desfeita.
                    </p>
                </div>
                <div class="flex justify-center space-x-3 px-4 py-3">
                    <button id="cancel-delete" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Cancelar
                    </button>
                    <button id="confirm-delete" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Excluir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Adicionar Abastecimento -->
    <div id="add-fuel-record-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Adicionar Abastecimento</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <form id="add-fuel-record-form" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Veículo -->
                        <div>
                            <label for="vehicle_id" class="block text-sm font-medium text-gray-700">Veículo *</label>
                            <select id="vehicle_id" name="vehicle_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" onchange="validateOdometer()">
                                <option value="">Selecione um veículo</option>
                            </select>
                        </div>

                        <!-- Odômetro -->
                        <div>
                            <label for="odometer" class="block text-sm font-medium text-gray-700">Odômetro (km) *</label>
                            <input type="number" id="odometer" name="odometer" required min="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" onblur="validateOdometer()">
                            <div id="odometer-error" class="mt-1 text-sm text-red-600 hidden"></div>
                            <div id="odometer-info" class="mt-1 text-sm text-blue-600 hidden"></div>
                        </div>

                        <!-- Litros -->
                        <div>
                            <label for="fuel_amount" class="block text-sm font-medium text-gray-700">Litros Abastecidos *</label>
                            <input type="number" id="fuel_amount" name="fuel_amount" required min="0.01" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" oninput="calculateTotal()">
                        </div>

                        <!-- Preço por Litro -->
                        <div>
                            <label for="fuel_price_per_unit" class="block text-sm font-medium text-gray-700">Preço por Litro (R$) *</label>
                            <input type="number" id="fuel_price_per_unit" name="fuel_price_per_unit" required min="0.01" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" oninput="calculateTotal()">
                        </div>

                        <!-- Valor Total -->
                        <div>
                            <label for="total_cost" class="block text-sm font-medium text-gray-700">Valor Total (R$) *</label>
                            <input type="number" id="total_cost" name="total_cost" required min="0.01" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 bg-gray-100" readonly>
                            <p class="mt-1 text-xs text-gray-500">Calculado automaticamente</p>
                        </div>

                        <!-- Tipo de Combustível -->
                        <div>
                            <label for="fuel_type" class="block text-sm font-medium text-gray-700">Tipo de Combustível *</label>
                            <select id="fuel_type" name="fuel_type" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                <option value="">Selecione o tipo</option>
                                <option value="Gasolina">Gasolina</option>
                                <option value="Etanol">Etanol</option>
                                <option value="Diesel">Diesel</option>
                                <option value="GNV">GNV</option>
                                <option value="Flex">Flex</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tanque Cheio -->
                    <div class="flex items-center">
                        <input type="checkbox" id="full_tank" name="full_tank" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="full_tank" class="ml-2 block text-sm text-gray-700">
                            Tanque foi abastecido até o fim
                        </label>
                    </div>

                    <!-- Observações -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Observações</label>
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" placeholder="Observações adicionais..."></textarea>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancel-add" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            Adicionar Abastecimento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="deleteFuelRecord(${record.id})" class="text-red-600 hover:text-red-900 mr-3" title="Excluir abastecimento">
                            <i class="fas fa-trash"></i>
                        </button>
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

        // Função para calcular valor total automaticamente
        function calculateTotal() {
            const fuelAmount = parseFloat(document.getElementById('fuel_amount').value) || 0;
            const fuelPricePerUnit = parseFloat(document.getElementById('fuel_price_per_unit').value) || 0;
            const totalCost = fuelAmount * fuelPricePerUnit;
            
            document.getElementById('total_cost').value = totalCost.toFixed(2);
        }

        // Função para validar odômetro
        async function validateOdometer() {
            const vehicleId = document.getElementById('vehicle_id').value;
            const odometer = parseInt(document.getElementById('odometer').value);
            const errorDiv = document.getElementById('odometer-error');
            const infoDiv = document.getElementById('odometer-info');
            const odometerInput = document.getElementById('odometer');

            // Limpar mensagens anteriores
            errorDiv.classList.add('hidden');
            infoDiv.classList.add('hidden');
            odometerInput.classList.remove('border-red-500', 'border-green-500');

            if (!vehicleId || !odometer) {
                return;
            }

            try {
                const response = await fetch(`/api/fuel-records/last-odometer/${vehicleId}`);
                const result = await response.json();

                if (result.success) {
                    const lastOdometer = result.last_odometer;
                    
                    if (lastOdometer > 0) {
                        if (odometer < lastOdometer) {
                            // Erro: odômetro menor que o último
                            errorDiv.textContent = `O odômetro deve ser maior ou igual ao último registrado (${lastOdometer} km)`;
                            errorDiv.classList.remove('hidden');
                            odometerInput.classList.add('border-red-500');
                        } else if (odometer === lastOdometer) {
                            // Aviso: mesmo valor
                            infoDiv.textContent = `Mesmo valor do último registro (${lastOdometer} km)`;
                            infoDiv.classList.remove('hidden');
                            odometerInput.classList.add('border-yellow-500');
                        } else {
                            // OK: valor maior
                            infoDiv.textContent = `OK! Último registro: ${lastOdometer} km`;
                            infoDiv.classList.remove('hidden');
                            odometerInput.classList.add('border-green-500');
                        }
                    } else {
                        // Primeiro registro para este veículo
                        infoDiv.textContent = 'Primeiro abastecimento para este veículo';
                        infoDiv.classList.remove('hidden');
                        odometerInput.classList.add('border-green-500');
                    }
                }
            } catch (err) {
                console.error('Erro ao validar odômetro:', err);
            }
        }

        // Função para mostrar notificações toast
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toast-container');
            const toastId = 'toast-' + Date.now();
            
            const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
            const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
            
            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = `${bgColor} text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 transform transition-all duration-300 ease-in-out translate-x-full`;
            
            toast.innerHTML = `
                <i class="fas ${icon} text-xl"></i>
                <span class="flex-1">${message}</span>
                <button onclick="closeToast('${toastId}')" class="text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            toastContainer.appendChild(toast);
            
            // Animar entrada
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);
            
            // Auto-remover após 5 segundos
            setTimeout(() => {
                closeToast(toastId);
            }, 5000);
        }

        // Função para fechar toast
        function closeToast(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }
        }

        // Função para carregar veículos para o select
        async function loadVehicles() {
            try {
                const response = await fetch('/api/vehicles');
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }
                const vehicles = await response.json();
                const vehicleSelect = document.getElementById('vehicle_id');
                
                vehicleSelect.innerHTML = '<option value="">Selecione um veículo</option>' +
                    vehicles.filter(vehicle => !vehicle.is_deleted).map(vehicle => 
                        `<option value="${vehicle.id}">${vehicle.name}</option>`
                    ).join('');
            } catch (err) {
                console.error('Erro ao carregar veículos:', err);
            }
        }

        // Função para abrir modal
        function openAddModal() {
            document.getElementById('add-fuel-record-modal').classList.remove('hidden');
            loadVehicles();
        }

        // Função para fechar modal
        function closeAddModal() {
            document.getElementById('add-fuel-record-modal').classList.add('hidden');
            document.getElementById('add-fuel-record-form').reset();
            // Limpar o campo de valor total
            document.getElementById('total_cost').value = '';
            // Limpar mensagens de validação
            document.getElementById('odometer-error').classList.add('hidden');
            document.getElementById('odometer-info').classList.add('hidden');
            document.getElementById('odometer').classList.remove('border-red-500', 'border-green-500', 'border-yellow-500');
        }

        // Função para adicionar abastecimento
        async function addFuelRecord(formData) {
            try {
                // Obter token CSRF
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const response = await fetch('/api/fuel-records', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || `Erro HTTP: ${response.status}`);
                }

                closeAddModal();
                loadFuelRecords(); // Recarregar a lista
                
                // Mostrar mensagem de sucesso
                showToast('Abastecimento adicionado com sucesso!', 'success');
                
            } catch (err) {
                console.error('Erro ao adicionar abastecimento:', err);
                showToast('Erro ao adicionar abastecimento: ' + err.message, 'error');
            }
        }

        // Variável para armazenar o ID do abastecimento a ser excluído
        let fuelRecordToDelete = null;

        // Função para excluir abastecimento
        function deleteFuelRecord(id) {
            fuelRecordToDelete = id;
            document.getElementById('delete-confirm-modal').classList.remove('hidden');
        }

        // Função para confirmar exclusão
        async function confirmDelete() {
            if (!fuelRecordToDelete) return;

            try {
                // Obter token CSRF
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const response = await fetch(`/api/fuel-records/${fuelRecordToDelete}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || `Erro HTTP: ${response.status}`);
                }

                loadFuelRecords(); // Recarregar a lista
                showToast('Abastecimento excluído com sucesso!', 'success');
                
            } catch (err) {
                console.error('Erro ao excluir abastecimento:', err);
                showToast('Erro ao excluir abastecimento: ' + err.message, 'error');
            } finally {
                // Fechar modal e limpar variável
                document.getElementById('delete-confirm-modal').classList.add('hidden');
                fuelRecordToDelete = null;
            }
        }

        // Função para cancelar exclusão
        function cancelDelete() {
            document.getElementById('delete-confirm-modal').classList.add('hidden');
            fuelRecordToDelete = null;
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            loadFuelRecords();
            
            // Botão para abrir modal
            document.getElementById('add-fuel-record-btn').addEventListener('click', openAddModal);
            
            // Botões para fechar modal
            document.getElementById('close-modal').addEventListener('click', closeAddModal);
            document.getElementById('cancel-add').addEventListener('click', closeAddModal);
            
            // Fechar modal clicando fora dele
            document.getElementById('add-fuel-record-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeAddModal();
                }
            });
            
            // Event listeners para modal de confirmação de exclusão
            document.getElementById('cancel-delete').addEventListener('click', cancelDelete);
            document.getElementById('confirm-delete').addEventListener('click', confirmDelete);
            
            // Fechar modal de confirmação clicando fora dele
            document.getElementById('delete-confirm-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    cancelDelete();
                }
            });
            
            // Submit do formulário
            document.getElementById('add-fuel-record-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Verificar se há erro de odômetro
                const odometerError = document.getElementById('odometer-error');
                if (!odometerError.classList.contains('hidden')) {
                    showToast('Corrija o erro no odômetro antes de continuar', 'error');
                    return;
                }
                
                const formData = {
                    vehicle_id: document.getElementById('vehicle_id').value,
                    odometer: parseInt(document.getElementById('odometer').value),
                    fuel_amount: parseFloat(document.getElementById('fuel_amount').value),
                    fuel_price_per_unit: parseFloat(document.getElementById('fuel_price_per_unit').value),
                    total_cost: parseFloat(document.getElementById('total_cost').value),
                    fuel_type: document.getElementById('fuel_type').value,
                    full_tank: document.getElementById('full_tank').checked,
                    notes: document.getElementById('notes').value
                };
                
                addFuelRecord(formData);
            });
        });
    </script>
</body>
</html>
