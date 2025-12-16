<?php namespace App\Controllers;

use App\Models\ClienteModel;
use App\Models\ProductoModel;
use App\Models\VentaModel;
use App\Models\DetalleVentaModel;

class VentasController extends BaseController
{
    public function index()
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $clienteModel = new ClienteModel();
        $productoModel = new ProductoModel();

        return view('ventas/form', [
            'clientes' => $clienteModel->findAll(),
            'productos' => $productoModel->findAll(),
        ]);
    }

    public function guardar()
    {
        $cliente_id = $this->request->getPost('cliente_id');
        $productos  = $this->request->getPost('producto_id');
        $cantidades = $this->request->getPost('cantidad');

        $ventaModel = new VentaModel();
        $detalleModel = new DetalleVentaModel();
        $productoModel = new ProductoModel();

        $total = 0;

        // Crear venta
        $venta_id = $ventaModel->insert([
            'cliente_id' => $cliente_id,
            'total' => 0
        ]);

        // Guardar detalle y actualizar stock
        foreach ($productos as $i => $producto_id) {
            $producto = $productoModel->find($producto_id);
            $cantidad = $cantidades[$i];
            if ($cantidad > 0) {
                $subtotal = $producto['precio'] * $cantidad;
                $total += $subtotal;

                $detalleModel->insert([
                    'venta_id' => $venta_id,
                    'producto_id' => $producto_id,
                    'cantidad' => $cantidad,
                    'subtotal' => $subtotal
                ]);

                // Actualizar stock
                $productoModel->update($producto_id, [
                    'stock' => $producto['stock'] - $cantidad
                ]);
            }
        }

        // Actualizar total de la venta
        $ventaModel->update($venta_id, ['total' => $total]);

        return redirect()->to(site_url('ventas'))->with('success', 'Venta registrada correctamente');
    }

    public function listado()
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $ventaModel = new VentaModel();
        $clienteModel = new ClienteModel();

        $ventas = $ventaModel->findAll();

        // Adjuntar nombre del cliente a cada venta
        foreach ($ventas as &$venta) {
            $cliente = $clienteModel->find($venta['cliente_id']);
            $venta['cliente_nombre'] = $cliente ? $cliente['nombre'] : 'Sin cliente';
        }

        return view('ventas/listado', ['ventas' => $ventas]);
    }

    // NUEVO MÉTODO
    public function detalle($id)
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $ventaModel = new VentaModel();
        $detalleModel = new DetalleVentaModel();
        $productoModel = new ProductoModel();
        $clienteModel = new ClienteModel();

        $venta = $ventaModel->find($id);
        $cliente = $clienteModel->find($venta['cliente_id']);
        $detalles = $detalleModel->where('venta_id', $id)->findAll();

        // Adjuntar nombre de producto a cada detalle
        foreach ($detalles as &$d) {
            $producto = $productoModel->find($d['producto_id']);
            $d['producto_nombre'] = $producto ? $producto['nombre'] : 'Sin producto';
        }

        return view('ventas/detalle', [
            'venta'    => $venta,
            'cliente'  => $cliente,
            'detalles' => $detalles
        ]);
    }
}
