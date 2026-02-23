<?php

namespace App\Http\Controllers;

use App\Models\Student; // Importar el modelo
use Inertia\Inertia;    // Importar Inertia
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        // Obtenemos todos los alumnos
        $students = Student::paginate(5);

        // Renderizamos un componente de Vue llamado 'Students/Index'
        // y le pasamos los alumnos como una variable (prop)
        return Inertia::render('Students/Index', [
            'students' => $students
        ]);
    }

    public function create()
    {
        // Se envía la orden de renderizar el componente Vue 'Students/Create'
        return Inertia::render('Students/Create');
    }

    public function store(Request $request)
    {
        // 1. El sistema valida que los datos cumplen los requisitos
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        // 2. El sistema guarda el alumno en la base de datos
        Student::create($request->all());

        // 3. El sistema redirige al usuario de vuelta a la lista
        return redirect()->route('students.index')->with('success', 'Alumno creado con éxito.');
    }

    public function edit(Student $student)
    {
        // Se envía la orden de renderizar el componente 'Students/Edit'
        // y se le pasa el alumno seleccionado como variable
        return Inertia::render('Students/Edit', [
            'student' => $student
        ]);
    }

    public function update(Request $request, Student $student)
    {
        // 1. Validamos los nuevos datos
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        // 2. Actualizamos el registro del alumno
        $student->update($request->all());

        // 3. Redirigimos de vuelta a la lista principal
        return redirect()->route('students.index')->with('success', 'Alumno actualizado correctamente.');
    }
    public function destroy(Student $student)
    {
        // 1. El sistema elimina el alumno de la base de datos
        $student->delete();

        // 2. El sistema redirige a la vista principal
        return redirect()->route('students.index')->with('success', 'Alumno eliminado de la lista.');
    }
    // ... deja el resto de métodos vacíos por ahora

}
