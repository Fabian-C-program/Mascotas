<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Listas de Mascotas</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-50 p-6">
        <div class="max-w-5xl mx-auto">
            <div class="mb-6 text-center">
                <h1 class="text-3xl font-bold text-slate-800 tracking-tight">Directorio de Mascotas</h1>
    
                @if(session('success'))
                    <div class="inline-block mt-4 bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm font-medium shadow-sm"> 
                        {{ session('success') }} 
                    </div>
                @endif
            </div>


            
            <div class="bg-white rounded-xl shadow p-4 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
                
               
                <a href="{{ route('pets.create') }}" class="w-full md:w-auto bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg font-medium transition text-center shadow-sm whitespace-nowrap">
                    Registrar nueva mascota
                </a>

                <!-- Formulario de Filtrado -->
                <form method="GET" action="{{ route('pets.index') }}" class="w-full flex flex-1 gap-3 items-center">
                    <label class="font-semibold text-slate-700 hidden sm:inline">Filtrar:</label>
                    <input
                        type="text"
                        name="buscar"
                        placeholder="Especie (Ej. Gato)"
                        value="{{ request('buscar') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm"
                    >
                    <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg font-medium transition text-sm shadow-sm">
                        Buscar
                    </button>
                    <a href="{{ route('pets.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition text-sm shadow-sm">
                        Limpiar
                    </a>
                </form>
            </div>

            <!-- Contenedor de la Tabla con esquinas redondeadas corregido (overflow-hidden) -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white text-sm">
                            <th class="px-6 py-3.5 text-left">ID</th>
                            <th class="px-6 py-3.5 text-left">Nombre</th>
                            <th class="px-6 py-3.5 text-left">Especie</th>
                            <th class="px-6 py-3.5 text-left">Edad</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-slate-700">
                        @foreach($pets as $pet)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $pet->id }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $pet->name }}</td>
                                <td class="px-6 py-4"><span class="bg-slate-100 text-slate-700 px-2 py-1 rounded text-xs capitalize">{{ $pet->species }}</span></td>
                                <td class="px-6 py-4 text-sm">{{ $pet->age }} años</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación Centrada -->
            <div class="mt-6 flex justify-center">
                <div class="w-full text-sm text-gray-600">
                    {{ $pets->links() }}
                </div>
            </div>

        </div>
    </body>
</html>
