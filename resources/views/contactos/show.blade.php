<x-layout title="Detalles del contacto">
    <div>
        <h1>Detalles del contacto</h1>
        
        <div>
            <div>
                <div>
                    <p>Nombre:</p>
                    <p>{{ $contacto->nombre }}</p>
                </div>
                
                <div>
                    <p>Apellidos:</p>
                    <p>{{ $contacto->apellidos }}</p>
                </div>
                
                <div>
                    <p>Dirección:</p>
                    <p>{{ $contacto->direccion }}</p>
                </div>
                
                <div>
                    <p>Correo:</p>
                    <p>{{ $contacto->correo }}</p>
                </div>
                
                <div>
                    <p>Teléfono:</p>
                    <p>{{ $contacto->telefono }}</p>
                </div>
            </div>
            
            <div>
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
                
                <a href="{{ route('contactos.index') }}">
                    Volver
                </a>
            </div>
        </div>
    </div>
</x-layout>
