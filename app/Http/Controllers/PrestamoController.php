<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestamo; // Importante añadir estos modelos
use App\Models\Libro;
use App\Models\User;

class PrestamoController extends Controller
{
    public function create() 
    {
        $libros = Libro::all();
        $usuarios = User::all();
        return view('prestamos.create', compact('libros', 'usuarios'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'libro_id' => 'required',
            'user_id' => 'required',
        ]);

        // 1. Buscamos el libro para saber de cuánto es su stock total
        $libro = Libro::findOrFail($request->libro_id);

        // 2. Contamos cuántos de esos libros están prestados AHORA MISMO
        $prestamosActivos = Prestamo::where('libro_id', $request->libro_id)
                        ->where('estado', 'prestado')
                        ->count(); // ¡Cambiamos exists() por count()!

        // 3. Verificamos si los préstamos ya alcanzaron el límite del stock total
        if ($prestamosActivos >= $libro->cantidad) {
            return back()->withErrors(['error' => '¡Lo sentimos! Ya no quedan copias disponibles de este libro.']);
        }

        // 4. Si la matemática nos da luz verde, creamos el préstamo
        Prestamo::create([
            'libro_id' => $request->libro_id,
            'user_id' => $request->user_id,
            'fecha_prestamo' => now(),
            'estado' => 'prestado',
        ]);

        return redirect()->route('libros.index')->with('success', 'Préstamo realizado con éxito.');
    }


    public function devolver($id)
    {
        // 1. Buscamos el préstamo
        $prestamo = \App\Models\Prestamo::findOrFail($id);

        // 2. Marcamos como devuelto
        $prestamo->update(['estado' => 'devuelto']);

        // 3. ¡Importante! Recuperamos el stock del libro
        $libro = $prestamo->libro;
        //$libro->increment('cantidad'); // Esto suma +1 automáticamente

        return back()->with('success', 'Libro devuelto. El stock se ha actualizado.');
    }
}