<x-layout title="Editar contacto">
    <div>
        <h1>Editar contacto</h1>
        
        <form method="POST" action="{{ route('contactos.update', $contacto->id) }}">
            @csrf
            @method('PUT')
            
            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre"
                    value="{{ old('nombre', $contacto->nombre) }}" />
                @error('nombre')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="apellidos">Apellidos:</label>
                <input type="text" name="apellidos" id="apellidos"
                    value="{{ old('apellidos', $contacto->apellidos) }}" />
                @error('apellidos')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="direccion">Dirección:</label>
                <input type="text" name="direccion" id="direccion"
                    value="{{ old('direccion', $contacto->direccion) }}" />
                @error('direccion')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="correo">Correo:</label>
                <input type="email" name="correo" id="correo"
                    value="{{ old('correo', $contacto->correo) }}" />
                @error('correo')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="telefono">Teléfono:</label>
                <input type="text" name="telefono" id="telefono"
                    value="{{ old('telefono', $contacto->telefono) }}" />
                @error('telefono')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <button type="submit">
                    Guardar cambios
                </button>
                <a href="{{ route('contactos.show', $contacto->id) }}">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-layout>
