@extends('layouts.admin')

@section('title', 'Editar Usuario | Electrónica Digital MX')
@section('page-title', 'Modificar Usuario')

@section('styles')
<style>
    .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .form-group.full { grid-column: span 2; }
    .form-label { font-size: 0.88rem; font-weight: 600; color: var(--admin-dark); }
    .form-input { padding: 0.75rem 1rem; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 0.9rem; outline: none; }
    .form-input:focus { border-color: var(--admin-blue); box-shadow: 0 0 0 3px rgba(21,78,231,0.1); }
    .form-error { color: #DC2626; font-size: 0.8rem; }
    .form-hint { color: var(--admin-muted); font-size: 0.8rem; }
</style>
@endsection

@section('content')
    <div class="card">
        <form action="{{ route('admin.usuarios.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nombre completo *</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Correo electrónico *</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group full">
                    <label class="form-label">Rol *</label>
                    <select name="role" class="form-input" required>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrador</option>
                        <option value="empleado" {{ old('role', $user->role) === 'empleado' ? 'selected' : '' }}>Empleado</option>
                        <option value="cliente" {{ old('role', $user->role) === 'cliente' ? 'selected' : '' }}>Cliente</option>
                    </select>
                    @error('role')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nueva contraseña <span class="form-hint">(dejar vacío para no cambiar)</span></label>
                    <input type="password" name="password" class="form-input" minlength="8" autocomplete="new-password">
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Confirmar nueva contraseña</label>
                    <input type="password" name="password_confirmation" class="form-input" minlength="8" autocomplete="new-password">
                </div>
            </div>

            <div style="display:flex; gap:1rem;">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar Cambios</button>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
