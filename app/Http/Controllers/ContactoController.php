<?php

namespace App\Http\Controllers;

use App\Actions\CreateContactoAction;
use App\Http\Requests\StoreContactoRequest;
use App\Models\Contacto;

class ContactoController extends Controller
{
    public function index()
    {
        $contactos = Contacto::paginate(10);
        return view('contactos.lista', compact('contactos'));
    }

    public function create()
    {
        return view('contactos.create');
    }

    public function store(StoreContactoRequest $request, CreateContactoAction $action)
    {
        $action->execute($request->validated());

        return to_route('contactos.index')->with('success', 'Contacto creado exitosamente');
    }

    public function show(Contacto $contacto)
    {
        return view('contactos.show', compact('contacto'));
    }

    public function edit(Contacto $contacto)
    {
        return view('contactos.edit', compact('contacto'));
    }

    public function update(StoreContactoRequest $request, Contacto $contacto)
    {
        $contacto->update($request->validated());

        return to_route('contactos.show', $contacto->id)->with('success', 'Contacto actualizado exitosamente');
    }

    public function destroy(Contacto $contacto)
    {
        $contacto->delete();

        return to_route('contactos.index')->with('success', 'Contacto eliminado exitosamente');
    }
}
