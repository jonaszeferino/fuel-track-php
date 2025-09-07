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
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Lista de Veículos</h2>
                    <p class="mt-2 text-gray-600">Gerencie seus veículos e acompanhe os abastecimentos</p>
                </div>
                <button id="add-vehicle-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Adicionar Veículo
                </button>
            </div>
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
                        Tem certeza que deseja excluir este veículo? Esta ação não pode ser desfeita.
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

    <!-- Modal para Adicionar Veículo -->
    <div id="add-vehicle-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Adicionar Veículo</h3>
                    <button id="close-vehicle-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <form id="add-vehicle-form" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nome do Veículo -->
                        <div>
                            <label for="vehicle_name" class="block text-sm font-medium text-gray-700">Nome do Veículo *</label>
                            <input type="text" id="vehicle_name" name="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Ex: Honda Civic">
                        </div>

                        <!-- Ano -->
                        <div>
                            <label for="vehicle_year" class="block text-sm font-medium text-gray-700">Ano *</label>
                            <input type="number" id="vehicle_year" name="year" required min="1900" max="2030" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="2020">
                        </div>

                        <!-- Capacidade do Tanque -->
                        <div>
                            <label for="vehicle_tank_capacity" class="block text-sm font-medium text-gray-700">Capacidade do Tanque (L) *</label>
                            <input type="number" id="vehicle_tank_capacity" name="tank_capacity" required min="1" max="1000" step="0.1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="50">
                        </div>

                        <!-- Subtítulo -->
                        <div>
                            <label for="vehicle_subtitle" class="block text-sm font-medium text-gray-700">Subtítulo</label>
                            <input type="text" id="vehicle_subtitle" name="subtitle" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Ex: Carro da família">
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancel-add-vehicle" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Adicionar Veículo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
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
                                <button onclick="goToFuelRecords()" class="flex-1 bg-green-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-green-700 transition-colors duration-200 flex items-center justify-center">
                                    <i class="fas fa-gas-pump mr-1"></i>
                                    Abastecer
                                </button>
                                <button onclick="deleteVehicle(${vehicle.id})" class="bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-red-700 transition-colors duration-200 flex items-center justify-center" title="Excluir veículo">
                                    <i class="fas fa-trash"></i>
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

        // Função para redirecionar para página de abastecimentos
        function goToFuelRecords() {
            window.location.href = '/abastecidas';
        }

        // Variável para armazenar o ID do veículo a ser excluído
        let vehicleToDelete = null;

        // Função para excluir veículo
        function deleteVehicle(id) {
            vehicleToDelete = id;
            document.getElementById('delete-confirm-modal').classList.remove('hidden');
        }

        // Função para confirmar exclusão
        async function confirmDelete() {
            if (!vehicleToDelete) return;

            try {
                const response = await fetch(`/api/vehicles/${vehicleToDelete}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || `Erro HTTP: ${response.status}`);
                }

                loadVehicles(); // Recarregar a lista
                showToast('Veículo excluído com sucesso!', 'success');
                
            } catch (err) {
                console.error('Erro ao excluir veículo:', err);
                showToast('Erro ao excluir veículo: ' + err.message, 'error');
            } finally {
                // Fechar modal e limpar variável
                document.getElementById('delete-confirm-modal').classList.add('hidden');
                vehicleToDelete = null;
            }
        }

        // Função para cancelar exclusão
        function cancelDelete() {
            document.getElementById('delete-confirm-modal').classList.add('hidden');
            vehicleToDelete = null;
        }

        // Função para abrir modal de adicionar veículo
        function openAddVehicleModal() {
            document.getElementById('add-vehicle-modal').classList.remove('hidden');
        }

        // Função para fechar modal de adicionar veículo
        function closeAddVehicleModal() {
            document.getElementById('add-vehicle-modal').classList.add('hidden');
            document.getElementById('add-vehicle-form').reset();
        }

        // Função para adicionar veículo
        async function addVehicle(formData) {
            try {
                const response = await fetch('/api/vehicles', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || `Erro HTTP: ${response.status}`);
                }

                closeAddVehicleModal();
                loadVehicles(); // Recarregar a lista
                
                // Mostrar mensagem de sucesso
                showToast('Veículo adicionado com sucesso!', 'success');
                
            } catch (err) {
                console.error('Erro ao adicionar veículo:', err);
                showToast('Erro ao adicionar veículo: ' + err.message, 'error');
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            loadVehicles();
            
            // Botão para abrir modal de adicionar veículo
            document.getElementById('add-vehicle-btn').addEventListener('click', openAddVehicleModal);
            
            // Botões para fechar modal de adicionar veículo
            document.getElementById('close-vehicle-modal').addEventListener('click', closeAddVehicleModal);
            document.getElementById('cancel-add-vehicle').addEventListener('click', closeAddVehicleModal);
            
            // Fechar modal clicando fora dele
            document.getElementById('add-vehicle-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeAddVehicleModal();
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
            
            // Submit do formulário de adicionar veículo
            document.getElementById('add-vehicle-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    name: document.getElementById('vehicle_name').value,
                    year: parseInt(document.getElementById('vehicle_year').value),
                    tank_capacity: parseFloat(document.getElementById('vehicle_tank_capacity').value),
                    subtitle: document.getElementById('vehicle_subtitle').value
                };
                
                addVehicle(formData);
            });
        });
    </script>
</body>
</html>
