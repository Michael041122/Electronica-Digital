@extends('layouts.admin')

@section('title', 'Usuarios | Electrónica Digital MX')
@section('page-title', 'Gestión de Usuarios y Roles')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i class="fa-solid fa-users-gear"></i> Usuarios del Sistema
                </h3>
                <p style="font-size: 0.82rem; color: var(--admin-muted); margin-top: 0.25rem;">
                    Administra cuentas y asigna roles: administrador, empleado o cliente.
                </p>
            </div>
            <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Registrar Usuario
            </a>
        </div>

        @if(session('error'))
            <div class="alert-box error" role="alert" style="margin: 1rem;">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Registrado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($user->id === auth()->id())
                                    <small style="display:block;color:var(--admin-muted);">(tú)</small>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->isAdmin())
                                    <span class="badge badge-blue"><i class="fa-solid fa-user-shield"></i> Admin</span>
                                @elseif($user->isEmpleado())
                                    <span class="badge badge-warning"><i class="fa-solid fa-screwdriver-wrench"></i> Empleado</span>
                                @else
                                    <span class="badge" style="background: rgba(148,163,184,0.1); color:#64748B; border:1px solid rgba(148,163,184,0.2);">
                                        <i class="fa-solid fa-user"></i> Cliente
                                    </span>
                                @endif
                            </td>
                            <td style="font-size:0.82rem;color:var(--admin-muted);">{{ $user->created_at?->format('d/m/Y') }}</td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.usuarios.edit', $user) }}" class="btn btn-secondary btn-sm" title="Editar usuario">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar usuario">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 3rem 1.5rem; color: var(--admin-muted);">
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div style="padding: 1rem;">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
