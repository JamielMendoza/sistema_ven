<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Si el usuario ya está logueado, no le mostramos el login, lo mandamos al dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login');
    }

    public function doLogin()
    {
        // Recibir datos del formulario
        $usuario = $this->request->getPost('usuario');
        $clave   = $this->request->getPost('clave');

        $userModel = new UserModel();

        // Buscar usuario en la base de datos
        // Nota: Esto asume que las contraseñas no están encriptadas (texto plano)
        $user = $userModel->where('usuario', $usuario)
                          ->where('clave', $clave)
                          ->first();

        if ($user) {
            // Seguridad: Regenerar ID de sesión para evitar fijación de sesión
            session()->regenerate();

            // Guardar datos en la sesión
            session()->set([
                'id_usuario' => $user['id'] ?? null, // Guardamos el ID por si lo necesitas luego
                'usuario'    => $user['usuario'],
                'nombre'     => $user['nombre'],
                'isLoggedIn' => true,
            ]);

            // Redirigir al Dashboard
            return redirect()->to(site_url('dashboard'));
        }

        // Si falla, regresar con mensaje de error
        return redirect()->back()->with('error', 'Usuario o clave incorrectos');
    }

    public function logout()
    {
        $session = session();
        $session->destroy(); // Destruye todos los datos de sesión
        return redirect()->to(site_url('/')); // Redirige al login (Ruta raíz)
    }
}