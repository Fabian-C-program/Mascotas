<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nueva Mascota</title>
        <!-- Se importa la CDN oficial de Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-50 p-6">
        
        <div class="max-w-md mx-auto">
            <div class="mb-6 text-center">
                <h1 class="text-3xl font-bold text-slate-800 tracking-tight">Registrar Nueva Mascota</h1>
            </div>
            <div class="bg-white rounded-xl shadow p-6 mb-4">
                <form action="{{ route('pets.store') }}" method="POST" class="space-y-5">
                    @csrf 
                    <div>
                        <label class="block font-semibold text-slate-700 mb-2 text-sm">Nombre de la Mascota:</label>
                        <input 
                            type="text" 
                            name="name" 
                            required
                            placeholder="Ej. Toby"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                        >
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-2 text-sm">Especie:</label>
                        <input 
                            type="text" 
                            name="species" 
                            required
                            placeholder="Ej. Perro, Gato, Loro"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                        >
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-2 text-sm">Edad (en años):</label>
                        <input 
                            type="number" 
                            name="age" 
                            required
                            min="0"
                            placeholder="Ej. 3"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                        >
                    </div>
                    <div class="pt-2">
                        <button 
                            type="submit" 
                            class="w-full bg-slate-800 hover:bg-slate-700 text-white font-medium py-2.5 rounded-lg transition shadow-sm text-sm"
                        >
                            Guardar Mascota
                        </button>
                    </div>
                </form>
            </div>
            <div class="text-center">
                <a 
                    href="{{ route('pets.index') }}" 
                    class="inline-block text-sm text-gray-500 hover:text-slate-700 font-medium transition py-2"
                >
                    Volver al directorio
                </a>
            </div>

        </div>
    </body>
</html>