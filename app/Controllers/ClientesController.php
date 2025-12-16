<?php namespace App\Controllers;

use App\Models\ClienteModel;

class ClientesController extends BaseController
{
    public function index()
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $clienteModel = new ClienteModel();
        $clientes = $clienteModel->findAll();

        return view('clientes/listado', ['clientes' => $clientes]);
    }

    public function crear()
    {
        return view('clientes/crear');
    }

    public function guardar()
    {
        $clienteModel = new ClienteModel();
        $clienteModel->insert([
            'nombre' => $this->request->getPost('nombre'),
            'correo' => $this->request->getPost('correo'),
            'telefono' => $this->request->getPost('telefono'),
        ]);

        return redirect()->to(site_url('clientes'))->with('success', 'Cliente creado correctamente');
    }

    public function editar($id)
    {
        $clienteModel = new ClienteModel();
        $cliente = $clienteModel->find($id);

        return view('clientes/editar', ['cliente' => $cliente]);
    }

    public function actualizar($id)
    {
        $clienteModel = new ClienteModel();
        $clienteModel->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'correo' => $this->request->getPost('correo'),
            'telefono' => $this->request->getPost('telefono'),
        ]);

        return redirect()->to(site_url('clientes'))->with('success', 'Cliente actualizado correctamente');
    }

    public function eliminar($id)
    {
        $clienteModel = new ClienteModel();
        $clienteModel->delete($id);

        return redirect()->to(site_url('clientes'))->with('success', 'Cliente eliminado correctamente');
    }
}