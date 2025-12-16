<?php namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\ClienteModel;
use App\Models\ProductoModel;

class DashboardController extends BaseController
{
    public function index()
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $ventaModel    = new VentaModel();
        $clienteModel  = new ClienteModel();
        $productoModel = new ProductoModel();

        $totalVentas     = $ventaModel->countAllResults();
        $totalClientes   = $clienteModel->countAllResults();
        $totalProductos  = $productoModel->countAllResults();

        return view('dashboard/index', [
            'usuario'         => session('usuario'),
            'nombre'          => session('nombre'),
            'totalVentas'     => $totalVentas,
            'totalClientes'   => $totalClientes,
            'totalProductos'  => $totalProductos,
        ]);
    }
}
