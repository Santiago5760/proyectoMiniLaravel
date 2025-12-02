<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="text-center">
                        <h2 class="mb-4">Mi proyecto</h2>

                        <div class="d-flex justify-content-center gap-3">
                            <a href="/productos" class="btn btn-lg btn-primary" style="min-width:220px; padding:24px; font-size:18px;">Productos</a>
                            <a href="/categorias" class="btn btn-lg btn-secondary" style="min-width:220px; padding:24px; font-size:18px;">Categorías</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
