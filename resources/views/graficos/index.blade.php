<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráficos - Sistema de Abastecimentos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <x-navbar current-page="graficos" />

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Gráficos de Consumo</h2>
            <p class="mt-2 text-gray-600">Análise detalhada do consumo de combustível por veículo</p>
        </div>

        <!-- Loading State -->
        <div id="loading" class="flex justify-center items-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            <span class="ml-3 text-gray-600">Carregando dados...</span>
        </div>

        <!-- Error State -->
        <div id="error" class="hidden bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <i class="fas fa-exclamation-triangle text-red-400 mt-0.5 mr-3"></i>
                <div>
                    <h3 class="text-sm font-medium text-red-800">Erro ao carregar dados</h3>
                    <p class="mt-1 text-sm text-red-700" id="error-message"></p>
                </div>
            </div>
        </div>

        <!-- Charts Container -->
        <div id="charts-container" class="hidden">
            <!-- Vehicle Selection -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Selecionar Veículo</h3>
                <select id="vehicle-select" class="w-full max-w-xs px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Carregando veículos...</option>
                </select>
            </div>

            <!-- Consumption Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 relative group">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-tachometer-alt text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Consumo Médio</p>
                            <p class="text-2xl font-semibold text-gray-900" id="avg-consumption">0 km/L</p>
                        </div>
                    </div>
                    <!-- Tooltip -->
                    <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-gray-800 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap z-10">
                        Calculado entre os dois últimos tanques cheios
                        <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-800"></div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 relative group">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-route text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Distância Total</p>
                            <p class="text-2xl font-semibold text-gray-900" id="total-distance">0 km</p>
                        </div>
                    </div>
                    <!-- Tooltip -->
                    <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-gray-800 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap z-10">
                        Distância percorrida entre os dois últimos tanques cheios
                        <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-800"></div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 relative group">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-gas-pump text-orange-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Litros Consumidos</p>
                            <p class="text-2xl font-semibold text-gray-900" id="total-fuel">0 L</p>
                        </div>
                    </div>
                    <!-- Tooltip -->
                    <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-gray-800 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap z-10">
                        Total de litros abastecidos entre os dois últimos tanques cheios
                        <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-800"></div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Consumption Chart -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Litros por Mês</h3>
                    <canvas id="consumptionChart" width="400" height="200"></canvas>
                </div>

                <!-- Distance Chart -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Distância Percorrida</h3>
                    <canvas id="distanceChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Consumption History Table -->
            <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Histórico de Consumo</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Odômetro</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Distância</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Litros</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Consumo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody id="consumption-tbody" class="bg-white divide-y divide-gray-200">
                            <!-- Consumption records will be inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-12">
            <i class="fas fa-chart-line text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhum dado encontrado</h3>
            <p class="text-gray-500">Não há dados suficientes para gerar os gráficos.</p>
        </div>
    </main>

    <script>
        let vehicles = [];
        let fuelRecords = [];
        let consumptionData = [];
        let consumptionChart = null;
        let distanceChart = null;

        // Função para carregar dados
        async function loadData() {
            const loading = document.getElementById('loading');
            const error = document.getElementById('error');
            const chartsContainer = document.getElementById('charts-container');
            const emptyState = document.getElementById('empty-state');
            const errorMessage = document.getElementById('error-message');

            try {
                loading.classList.remove('hidden');
                error.classList.add('hidden');
                chartsContainer.classList.add('hidden');
                emptyState.classList.add('hidden');

                // Carregar veículos e abastecimentos
                const [vehiclesResponse, fuelRecordsResponse] = await Promise.all([
                    fetch('/api/vehicles'),
                    fetch('/api/fuel-records')
                ]);

                if (!vehiclesResponse.ok || !fuelRecordsResponse.ok) {
                    throw new Error('Erro ao carregar dados');
                }

                vehicles = await vehiclesResponse.json();
                fuelRecords = await fuelRecordsResponse.json();

                console.log('Veículos carregados:', vehicles);
                console.log('Registros de combustível carregados:', fuelRecords);

                loading.classList.add('hidden');

                if (vehicles.length === 0) {
                    emptyState.classList.remove('hidden');
                    return;
                }

                populateVehicleSelect();
                chartsContainer.classList.remove('hidden');
                emptyState.classList.add('hidden');

            } catch (err) {
                console.error('Erro ao carregar dados:', err);
                loading.classList.add('hidden');
                error.classList.remove('hidden');
                errorMessage.textContent = err.message;
            }
        }

        // Popular select de veículos
        function populateVehicleSelect() {
            const select = document.getElementById('vehicle-select');
            select.innerHTML = '<option value="">Selecione um veículo</option>';
            
            vehicles.forEach(vehicle => {
                if (!vehicle.is_deleted) {
                    const option = document.createElement('option');
                    option.value = vehicle.id;
                    option.textContent = vehicle.name;
                    select.appendChild(option);
                }
            });

            // Selecionar primeiro veículo automaticamente
            if (vehicles.length > 0) {
                select.value = vehicles[0].id;
                calculateConsumption(vehicles[0].id);
            }
        }

        // Calcular consumo de combustível
        function calculateConsumption(vehicleId) {
            console.log('Calculando consumo para veículo ID:', vehicleId);
            
            const vehicleRecords = fuelRecords
                .filter(record => record.vehicle_id == vehicleId && !record.is_deleted)
                .sort((a, b) => new Date(a.created_at) - new Date(b.created_at));

            console.log('Registros do veículo:', vehicleRecords);

            if (vehicleRecords.length < 2) {
                console.log('Menos de 2 registros, mostrando estado vazio');
                showEmptyState();
                return;
            }

            // Encontrar tanques cheios
            const fullTankRecords = vehicleRecords.filter(record => record.full_tank);
            
            if (fullTankRecords.length < 2) {
                console.log('Menos de 2 tanques cheios, mostrando estado vazio');
                showEmptyState();
                return;
            }

            // Pegar os dois últimos tanques cheios
            const lastFullTank = fullTankRecords[fullTankRecords.length - 1];
            const secondLastFullTank = fullTankRecords[fullTankRecords.length - 2];

            // Calcular distância total entre os dois últimos tanques cheios
            const totalDistance = parseFloat(lastFullTank.odometer) - parseFloat(secondLastFullTank.odometer);
            
            // Encontrar abastecimentos entre os dois tanques cheios (incluindo a última abastecida com tanque cheio)
            const startDate = new Date(secondLastFullTank.created_at);
            const endDate = new Date(lastFullTank.created_at);
            
            const consumptionRecords = vehicleRecords.filter(record => {
                const recordDate = new Date(record.created_at);
                return recordDate > startDate && recordDate <= endDate;
            });

            // Somar TODA a litragem do período:
            // - Abastecidas do meio (sem tanque cheio) - SOMA
            // - Última abastecida com tanque cheio - SOMA
            // - Penúltima abastecida com tanque cheio - IGNORA (só pega o odômetro)
            const totalFuel = consumptionRecords.reduce((sum, record) => sum + parseFloat(record.fuel_amount), 0);
            
            // Calcular consumo médio: distância total / litragem total do período
            const avgConsumption = totalDistance / totalFuel;

            // Calcular dados para os gráficos (todos os registros consecutivos)
            consumptionData = [];
            let chartTotalDistance = 0;
            let chartTotalFuel = 0;

            for (let i = 1; i < vehicleRecords.length; i++) {
                const currentRecord = vehicleRecords[i];
                const previousRecord = vehicleRecords[i - 1];
                
                const distance = parseFloat(currentRecord.odometer) - parseFloat(previousRecord.odometer);
                const fuel = parseFloat(currentRecord.fuel_amount);
                
                if (distance > 0 && fuel > 0) {
                    const consumption = distance / fuel;
                    
                    consumptionData.push({
                        date: currentRecord.created_at,
                        odometer: parseFloat(currentRecord.odometer),
                        distance: distance,
                        fuel: fuel,
                        consumption: consumption,
                        cumulativeConsumption: 0 // Será calculado depois
                    });
                    
                    chartTotalDistance += distance;
                    chartTotalFuel += fuel;
                }
            }

            console.log('Dados de consumo calculados:', consumptionData);

            if (consumptionData.length === 0) {
                console.log('Nenhum dado de consumo válido');
                clearCharts();
                return;
            }

            // Calcular consumo cumulativo
            let cumulativeDistance = 0;
            let cumulativeFuel = 0;
            consumptionData.forEach((item, index) => {
                cumulativeDistance += item.distance;
                cumulativeFuel += item.fuel;
                item.cumulativeConsumption = cumulativeDistance / cumulativeFuel;
            });

            // Atualizar estatísticas
            document.getElementById('avg-consumption').textContent = `${avgConsumption.toFixed(2)} km/L`;
            document.getElementById('total-distance').textContent = `${totalDistance.toLocaleString()} km`;
            document.getElementById('total-fuel').textContent = `${totalFuel.toFixed(2)} L`;

            updateCharts();
            updateConsumptionTable();
            
            // Garantir que a mensagem de erro seja escondida
            document.getElementById('empty-state').classList.add('hidden');
        }

        // Atualizar gráficos
        function updateCharts() {
            updateConsumptionChart();
            updateDistanceChart();
        }

        // Gráfico de consumo
        function updateConsumptionChart() {
            const ctx = document.getElementById('consumptionChart').getContext('2d');
            
            if (consumptionChart) {
                consumptionChart.destroy();
            }

            // Agrupar dados por mês
            const monthlyData = {};
            consumptionData.forEach(item => {
                const date = new Date(item.date);
                const monthKey = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
                const monthName = date.toLocaleDateString('pt-BR', { year: 'numeric', month: 'long' });
                
                if (!monthlyData[monthKey]) {
                    monthlyData[monthKey] = {
                        month: monthName,
                        totalFuel: 0
                    };
                }
                monthlyData[monthKey].totalFuel += item.fuel;
            });

            const sortedMonths = Object.keys(monthlyData).sort();
            const labels = sortedMonths.map(key => monthlyData[key].month);
            const data = sortedMonths.map(key => monthlyData[key].totalFuel);

            consumptionChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Litros por Mês',
                        data: data,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Litros'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Mês'
                            }
                        }
                    }
                }
            });
        }

        // Gráfico de distância
        function updateDistanceChart() {
            const ctx = document.getElementById('distanceChart').getContext('2d');
            
            if (distanceChart) {
                distanceChart.destroy();
            }

            distanceChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: consumptionData.map(item => formatDate(item.date)),
                    datasets: [{
                        label: 'Distância (km)',
                        data: consumptionData.map(item => item.distance),
                        backgroundColor: 'rgba(34, 197, 94, 0.8)',
                        borderColor: 'rgb(34, 197, 94)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Distância (km)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Data'
                            }
                        }
                    }
                }
            });
        }

        // Atualizar tabela de consumo
        function updateConsumptionTable() {
            const tbody = document.getElementById('consumption-tbody');
            
            tbody.innerHTML = consumptionData.map(item => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${formatDate(item.date)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${item.odometer.toLocaleString()} km
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${item.distance.toLocaleString()} km
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${item.fuel.toFixed(2)} L
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${item.consumption > 10 ? 'bg-green-100 text-green-800' : item.consumption > 8 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'}">
                            ${item.consumption.toFixed(2)} km/L
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            ${item.cumulativeConsumption.toFixed(2)} km/L
                        </span>
                    </td>
                </tr>
            `).join('');
        }

        // Limpar gráficos sem mostrar mensagem de erro
        function clearCharts() {
            // Limpar dados dos gráficos
            if (consumptionChart) {
                consumptionChart.destroy();
                consumptionChart = null;
            }
            if (distanceChart) {
                distanceChart.destroy();
                distanceChart = null;
            }
            
            // Limpar tabela
            document.getElementById('consumption-tbody').innerHTML = '';
            
            // Limpar estatísticas
            document.getElementById('avg-consumption').textContent = '0 km/L';
            document.getElementById('total-distance').textContent = '0 km';
            document.getElementById('total-fuel').textContent = '0 L';
        }

        // Mostrar estado vazio
        function showEmptyState() {
            document.getElementById('charts-container').classList.add('hidden');
            document.getElementById('empty-state').classList.remove('hidden');
        }

        // Formatar data
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('pt-BR');
        }

        // Event listeners
        document.getElementById('vehicle-select').addEventListener('change', function() {
            if (this.value) {
                calculateConsumption(this.value);
            }
        });

        // Carregar dados quando a página carregar
        document.addEventListener('DOMContentLoaded', loadData);
    </script>
</body>
</html>
