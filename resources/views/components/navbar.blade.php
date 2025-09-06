<header class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-6">
            <div class="flex items-center">
                <i class="fas fa-car text-blue-600 text-2xl mr-3"></i>
                <h1 class="text-2xl font-bold text-gray-900">Sistema de Abastecimentos</h1>
            </div>
            <nav class="flex space-x-4">
                <a href="/veiculos" class="{{ $currentPage === 'veiculos' ? 'text-blue-600 font-medium' : 'text-gray-500 hover:text-gray-700' }}">
                    Veículos
                </a>
                <a href="/abastecidas" class="{{ $currentPage === 'abastecidas' ? 'text-green-600 font-medium' : 'text-gray-500 hover:text-gray-700' }}">
                    Abastecimentos
                </a>
                <a href="/graficos" class="{{ $currentPage === 'graficos' ? 'text-green-600 font-medium' : 'text-gray-500 hover:text-gray-700' }}">
                    Graficos
                </a>
            </nav>
        </div>
    </div>
</header>
