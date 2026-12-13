<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    /**
     * Mostrar el formulario para solicitar el reenvío de contraseña.
     */
    public function show()
    {
        return view('auth.forgot-password');
    }

    /**
     * Enviar el enlace de restablecimiento a la dirección registrada.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        Mail::raw(
            'Solicitud de recuperación de contraseña para la Consola de Control de Electrónica Digital MX.',
            function ($message) use ($validated) {
                $message->to($validated['email'])
                    ->subject('Recuperar acceso - Electrónica Digital MX');
            }
        );

        session()->flash('sent', 'Si el correo coincide con un registro, en breve recibirás el enlace para restablecer tu contraseña.');

        return redirect()->route('login');
    }
}
