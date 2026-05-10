<x-layout title="Listado de contactos">
    <div>
        <h1>Mis Contactos</h1>
        
        <a href="{{ route('contactos.create') }}">
            Nuevo Contacto
        </a>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Dirección</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contactos as $contacto)
                    <tr>
                        <td>{{ $contacto->nombre }}</td>
                        <td>{{ $contacto->apellidos }}</td>
                        <td>{{ $contacto->direccion }}</td>
                        <td>{{ $contacto->correo }}</td>
                        <td>{{ $contacto->telefono }}</td>
                        <td>
                            <a href="{{ route('contactos.show', $contacto->id) }}">
                                Ver
                            </a>
                            <a href="{{ route('contactos.edit', $contacto->id) }}">
                                Editar
                            </a>
                            <form action="{{ route('contactos.destroy', $contacto->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Eliminar contacto?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            No hay contactos registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div>
            {{ $contactos->links() }}
        </div>
    </div>
</x-layout>