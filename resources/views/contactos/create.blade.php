<x-layout title="Añadir un contacto">
    <div>
        <h1>Añadir un contacto</h1>
        
        <form method="POST" action="{{ route('contactos.store') }}">
            @csrf
            
            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre"
                    value="{{ old('nombre') }}" />
                @error('nombre')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="apellidos">Apellidos:</label>
                <input type="text" name="apellidos" id="apellidos"
                    value="{{ old('apellidos') }}" />
                @error('apellidos')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="direccion">Dirección:</label>
                <input type="text" name="direccion" id="direccion"
                    value="{{ old('direccion') }}" />
                @error('direccion')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="correo">Correo:</label>
                <input type="email" name="correo" id="correo"
                    value="{{ old('correo') }}" />
                @error('correo')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="telefono">Teléfono:</label>
                <input type="text" name="telefono" id="telefono"
                    value="{{ old('telefono') }}" />
                @error('telefono')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <button type="submit">
                Añadir
            </button>
        </form>
    </div>
</x-layout>
