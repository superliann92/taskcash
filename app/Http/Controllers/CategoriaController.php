<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    $categorias = Categoria::all();

    $usuarios = DB::table('usuario')
        ->select('id_usuario', 'nombre', 'apellido')
        ->get()
        ->keyBy('id_usuario')
        ->map(function ($usuario) {
            return $usuario->nombre . ' ' . $usuario->apellido;
        })
        ->toArray();

    return view('categorias.index', compact('categorias', 'usuarios'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //

        
    }
}
