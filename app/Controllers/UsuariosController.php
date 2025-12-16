<?php namespace App\Controllers;

use App\Models\UserModel;

class UsuariosController extends BaseController
{
    public function index()
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $userModel = new UserModel();
        $usuarios = $userModel->findAll();

        return view('usuarios/listado', ['usuarios' => $usuarios]);
    }

    public function crear()
    {
        return view('usuarios/crear');
    }

    public function guardar()
    {
        $userModel = new UserModel();
        $userModel->insert([
            'usuario' => $this->request->getPost('usuario'),
            'clave'   => password_hash($this->request->getPost('clave'), PASSWORD_DEFAULT),
            'nombre'  => $this->request->getPost('nombre'),
            'rol'     => $this->request->getPost('rol'),
        ]);

        return redirect()->to(site_url('usuarios'))->with('success', 'Usuario creado correctamente');
    }

    public function editar($id)
    {
        $userModel = new UserModel();
        $usuario = $userModel->find($id);

        return view('usuarios/editar', ['usuario' => $usuario]);
    }

    public function actualizar($id)
    {
        $userModel = new UserModel();
        $data = [
            'usuario' => $this->request->getPost('usuario'),
            'nombre'  => $this->request->getPost('nombre'),
            'rol'     => $this->request->getPost('rol'),
        ];

        if ($this->request->getPost('clave')) {
            $data['clave'] = password_hash($this->request->getPost('clave'), PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);

        return redirect()->to(site_url('usuarios'))->with('success', 'Usuario actualizado correctamente');
    }

    public function eliminar($id)
    {
        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to(site_url('usuarios'))->with('success', 'Usuario eliminado correctamente');
    }
}