<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    <p>Bienvenido, {{ $user->name }}</p>

                    @can('acceder-panel-admin')
                        <div class="mt-4">
                            <a href="{{ route('admin.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                Panel de Administración
                            </a>
                        </div>
                    @endcan

                    @isset($publicacion)
                        @can('editar-publicacion', $publicacion)
                            <div class="mt-4">
                                <a href="{{ route('publicaciones.edit', $publicacion) }}"
                                   class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                    Editar publicación
                                </a>
                            </div>
                        @endcan
                    @endisset

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
