<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nueva Bicicleta') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mt-4 bg-white p-6 shadow-md sm:rounded-lg">
                
                <!-- Mensajes de Error -->
                @if ($errors->any())
                    <div class="mb-4">
                        <ul class="text-red-500">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario -->
                <form action="{{ route('bicicletas.update', $bicicleta->id)}}" method="POST">
                    @method('PUT')
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="marca" :value="__('Marca')" />
                        <x-text-input id="marca" name="marca" type="text" class="mt-1 block w-full" value="{{ old('marca', $bicicleta->marca) }}" required autofocus />
                    </div>


                    <div class="mb-4">
                        <x-input-label for="color" :value="__('Color')" />
                        <select id="color" name="color" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="{{ old('color', $bicicleta->color) }}">{{ old('color', $bicicleta->color) }}</option>
                            <option value="Rojo">Rojo</option>
                            <option value="Azul">Azul</option>
                            <option value="Negro">Negro</option>
                            <option value="Blanco">Blanco</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="ubicacion" :value="__('Ubicacion')" />
                        <select class="mt-1 block w-full border-gray-300 rounded-md" name="ubicacion">
                            <option value="{{ old('ubicacion', $bicicleta->ubicacion) }}">{{ old('ubicacion', $bicicleta->ubicacion) }}</option>
                            <option value="Amazonas">Amazonas</option>
                            <option value="Antioquia">Antioquia</option>
                            <option value="ValledelCauca">Valle del Cauca</option>
                            <option value="NortedeSantander">Norte de Santander</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="precio" :value="__('Precio por hora ($)')" />
                        <x-text-input id="precio" name="precio_alquiler" type="number" step="0.01" class="mt-1 block w-full" :value="old('precio_alquiler', $bicicleta->precio_alquiler) " required />
                    </div>

                    <div class="flex justify-between mt-6">
                        <a href="{{ route('bicicletas.index') }}" class="text-gray-600 hover:text-gray-800">
                            ← Volver
                        </a>

                        <x-primary-button>
                            {{ __('Guardar') }}
                        </x-primary-button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
