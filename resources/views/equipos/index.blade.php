<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Equipos de Laboratorio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <style>
                    table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
                    th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #eee; }
                    th { background-color: #f9fafb; font-weight: 600; color: #374151; }
                    .field { margin-bottom: 1.5rem; }
                    label { display: block; font-weight: 600; color: #374151; margin-bottom: 0.5rem; }
                    input[type="text"], textarea, select { width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375 disk; }
                    button.btn-primary { background: #2563eb; color: white; padding: 0.6rem 1.2rem; border: none; border-radius: 0.375rem; cursor: pointer; font-weight: 600; }
                    button.btn-primary:hover { background: #1d4ed8; }
                    .empty-msg { color: #6b7280; font-style: italic; text-align: center; padding: 2rem; }
                </style>

                <h3 class="text-lg font-medium text-gray-900 mb-4">Inventario Actual</h3>
                <div class="overflow-x-auto">
                    <table>
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Nº de Serie</th>
                                <th>Ubicación</th>
                                <th>Descripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($equipos as $equipo)
                                <tr>
                                    <td>
                                        @if($equipo->imagen_ruta)
                                            <img src="{{ asset($equipo->imagen_ruta) }}" alt="{{ $equipo->nombre }}" class="w-20 h-auto rounded shadow-sm">
                                        @else
                                            <span class="text-xs text-gray-400 italic">Sin imagen</span>
                                        @endif
                                    </td>
                                    <td class="font-medium text-gray-900">{{ $equipo->nombre }}</td>
                                    <td class="text-gray-600">{{ $equipo->numero_serie }}</td>
                                    <td>
                                        <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                            {{ $equipo->aula->nombre_sala ?? 'No asignada' }}
                                        </span>
                                    </td>
                                    <td class="text-gray-500 text-sm">{{ $equipo->descripcion }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-msg">No hay equipos registrados en el sistema.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <hr class="my-8">

                <h3 class="text-lg font-medium text-gray-900 mb-4">Registrar Nuevo Hardware</h3>
                <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl">
                    @csrf
                    <div class="field">
                        <label for="nombre">Nombre o Tipo:</label>
                        <input type="text" id="nombre" name="nombre" required maxlength="80" placeholder="Ej: Monitor LED 24">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="field">
                            <label for="numero_serie">Número de Serie Escolar:</label>
                            <input type="text" id="numero_serie" name="numero_serie" required placeholder="Ej: ABC-12345">
                        </div>
                        <div class="field">
                            <label for="aula_id">Ubicación (Aula/Sala):</label>
                            <select id="aula_id" name="aula_id" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Seleccionar Ubicación --</option>
                                @foreach($aulas as $aula)
                                    <option value="{{ $aula->id }}">{{ $aula->nombre_sala }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="descripcion">Observaciones de Hardware:</label>
                        <textarea id="descripcion" name="descripcion" rows="3" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-full" placeholder="Detalles del estado..."></textarea>
                    </div>

                    <div class="field">
                        <label for="imagen">Fotografía del Equipo:</label>
                        <input type="file" id="imagen" name="imagen" accept="image/png, image/jpeg" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="btn-primary">Guardar en Base de Datos</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
