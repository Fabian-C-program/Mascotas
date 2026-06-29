<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    // método para obtener datos y paginarlos
    public function index()
    {
        $pets = pet::latest()->paginate(5);
        return view('pets.index', compact('pets'));
    }

    // método para mostrar el formulario de creación
    public function create()
    {
        return view('pets.create');
    }

    // método para guardar los datos
    public function store(Request $request)
    {
        $request->validate
        (
            [
                'name' => 'required'|'string'|'max:255',
                'species' => 'required'|'string'|'max:255',
                'age' => 'required'|'integer'|'min:0',
            ]
        );
        pet::create($request->all());
        return redirect()->route('pets.index')
                        ->with('success', 'Mascota registrada correctamente.');
    }
}
