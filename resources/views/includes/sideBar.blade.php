    <aside class="w-64 bg-gray-800 text-white flex-shrink-0 flex flex-col">
    <div class="h-16 flex items-center justify-center px-4">
        <a class="flex items-center text-white" href="{{ route('admin.dashboard') }}">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                <i class="fas fa-bus text-white text-lg"></i>
            </div>
            <span class="font-semibold text-xl">Bus Connect</span>
        </a>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : '' }}">
            <i class="fas fa-tachometer-alt fa-fw w-6"></i>
            <span class="ml-3">Dashboard</span>
        </a>

        <a href="{{ route('admin.bus') }}" class="flex items-center px-4 py-2.5 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.bus') ? 'bg-gray-700 text-white' : '' }}">
            <i class="fas fa-bus fa-fw w-6"></i>
            <span class="ml-3">Transport</span>
        </a>

        <a href="{{ route('admin.lignes-list') }}" class="flex items-center px-4 py-2.5 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.lignes-list') ? 'bg-gray-700 text-white' : '' }}">
            <i class="fas fa-route fa-fw w-6"></i>
            <span class="ml-3">Lignes</span>
        </a>

        <div>
            <button id="employee-toggle" class="flex items-center justify-between w-full px-4 py-2.5 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200">
                <span class="flex items-center">
                    <i class="fas fa-users-cog fa-fw w-6"></i>
                    <span class="ml-3">Employés</span>
                </span>
                <i id="employee-chevron" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
            </button>
            <div id="employee-dropdown" class="hidden mt-2 ml-6 space-y-1">
                <a href="{{ route('admin.employe-list') }}" class="flex items-center px-4 py-2 text-sm text-gray-400 hover:bg-gray-700 hover:text-white rounded-md transition-colors duration-200 {{ request()->routeIs('admin.employe-list') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-list fa-fw w-5"></i>
                    <span class="ml-2">Liste des Employés</span>
                </a>
                <a href="{{ route('admin.employe-add') }}" class="flex items-center px-4 py-2 text-sm text-gray-400 hover:bg-gray-700 hover:text-white rounded-md transition-colors duration-200 {{ request()->routeIs('admin.employe-add') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-user-plus fa-fw w-5"></i>
                    <span class="ml-2">Ajouter un Employé</span>
                </a>
            </div>
        </div>

        <a href="{{ route('admin.client') }}" class="flex items-center px-4 py-2.5 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.client') ? 'bg-gray-700 text-white' : '' }}">
            <i class="fas fa-users fa-fw w-6"></i>
            <span class="ml-3">Clients</span>
        </a>

        <a href="{{ route('admin.finance') }}" class="flex items-center px-4 py-2.5 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.finance') ? 'bg-gray-700 text-white' : '' }}">
            <i class="fas fa-coins fa-fw w-6"></i>
            <span class="ml-3">Finance</span>
        </a>
    </nav>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleButton = document.getElementById('employee-toggle');
        const dropdown = document.getElementById('employee-dropdown');
        const chevron = document.getElementById('employee-chevron');

        if (toggleButton && dropdown && chevron) {
            const isEmployeeSectionActive = dropdown.querySelector('.bg-gray-700') !== null;
            if (isEmployeeSectionActive) {
                dropdown.classList.remove('hidden');
                chevron.classList.add('rotate-180');
            }

            toggleButton.addEventListener('click', function () {
                dropdown.classList.toggle('hidden');
                chevron.classList.toggle('rotate-180');
            });
        }
    });
</script>