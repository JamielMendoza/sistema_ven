<?php 
namespace App\Controllers;
use App\Models\{ClienteModel, ProductoModel, VentaModel, DetalleVentaModel};

class VentasController extends BaseController
{
    public function index() { return $this->listado(); }

    public function listado() {
        if (!session('isLoggedIn')) return redirect()->to(site_url('login'));
        $ventaModel = new VentaModel();
        $clienteModel = new ClienteModel();
        $ventas = $ventaModel->orderBy('id', 'DESC')->findAll();
        foreach ($ventas as &$v) {
            $c = $clienteModel->find($v['cliente_id']);
            $v['cliente_nombre'] = $c ? $c['nombre'] : 'Sin cliente';
        }
        return view('ventas/listado', ['ventas' => $ventas]);
    }

    public function crear() {
        $cm = new ClienteModel();
        $pm = new ProductoModel();
        return view('ventas/form', ['clientes' => $cm->findAll(), 'productos' => $pm->findAll()]);
    }

    public function detalle($id) {
        $vm = new VentaModel();
        $dm = new DetalleVentaModel();
        $pm = new ProductoModel();
        $cm = new ClienteModel();

        $venta = $vm->find($id);
        $cliente = $cm->find($venta['cliente_id']);
        $detalles = $dm->where('venta_id', $id)->findAll();

        foreach ($detalles as &$d) {
            $p = $pm->find($d['producto_id']);
            $d['producto_nombre'] = $p ? $p['nombre'] : 'Eliminado';
        }

        return view('ventas/detalle', ['venta' => $venta, 'cliente' => $cliente, 'detalles' => $detalles]);
    }

    public function guardar() {
        $c_id = $this->request->getPost('cliente_id');
        $p_ids = $this->request->getPost('producto_id');
        $cants = $this->request->getPost('cantidad');

        $vm = new VentaModel();
        $dm = new DetalleVentaModel();
        $pm = new ProductoModel();
        $total = 0;

        $v_id = $vm->insert(['cliente_id' => $c_id, 'total' => 0, 'fecha' => date('Y-m-d H:i:s')]);

        foreach ($p_ids as $i => $id) {
            if ($cants[$i] > 0) {
                $p = $pm->find($id);
                $sub = $p['precio'] * $cants[$i];
                $total += $sub;
                $dm->insert(['venta_id' => $v_id, 'producto_id' => $id, 'cantidad' => $cants[$i], 'subtotal' => $sub]);
                $pm->update($id, ['stock' => $p['stock'] - $cants[$i]]);
            }
        }
        $vm->update($v_id, ['total' => $total]);
        return redirect()->to(site_url('ventas/listado'))->with('success', '¡Venta #'.str_pad($v_id,6,'0',0).' registrada!');
    }
}