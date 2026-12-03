@csrf

<div class="field">
    <label for="name">Nombre</label>
    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="email">Correo</label>
    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="role">Rol</label>
    <select id="role" name="role" required>
        @foreach ($roles as $role)
            <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}</option>
        @endforeach
    </select>
    @error('role') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="password">Contraseña</label>
    <input id="password" type="password" name="password" autocomplete="new-password">
    <div class="hint">
        {{ $user->exists ? 'Déjala vacía para no cambiarla.' : 'Si la dejas vacía se genera una contraseña temporal.' }}
    </div>
    @error('password') <div class="error">{{ $message }}</div> @enderror
</div>
