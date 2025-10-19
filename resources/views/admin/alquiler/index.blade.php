<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Bicicletas') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Botón para crear una nueva bicicleta -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('alquiler.created') }}"
                   class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    + Nueva Alquiler
                </a>
            </div>

            <!-- Tabla de bicicletas -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-100 text-gray-900 uppercase text-xs font-semibold">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Marca</th>    
                            <th class="px-6 py-3">Color</th>
                            <th class="px-6 py-3">Precio</th>
                            <th class="px-6 py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alquileres as $alquiler)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $alquiler->id }}</td>
                                <td class="px-6 py-3">{{ $alquiler->marca }}</td>
                                <td class="px-6 py-3">{{ $alquiler->color }}</td>
                                <td class="px-6 py-3">${{ number_format($alquiler->precio_alquiler, 0, ',', '.') }}</td>
                                <td class="px-6 py-3 flex gap-2">
                                    <a href="{{ route('bicicletas.edit', $alquiler) }}"
                                       class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                        Editar
                                    </a>

                                    <form action="{{ route('bicicletas.destroy', $alquiler) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este registro de alquiler?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-gray-500">
                                    No hay Alquiler registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
