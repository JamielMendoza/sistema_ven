<?php

namespace App\Controllers;

use App\Models\ProductoModel;

class ProductosController extends BaseController
{
    // ===================== LISTADO =====================
    public function index()
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $productoModel = new ProductoModel();
        $productos = $productoModel->findAll();

        return view('productos/listado', [
            'productos' => $productos
        ]);
    }

    // ===================== FORM CREAR =====================
    public function crear()
    {
        return view('productos/crear');
    }

    // ===================== GUARDAR (Cambiado de store a guardar) =====================
    public function guardar()
    {
        $model = new ProductoModel();

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'precio' => $this->request->getPost('precio'),
            'stock'  => $this->request->getPost('stock'),
        ];

        // Manejo de imagen
        $imagen = $this->request->getFile('imagen');
        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            $nuevoNombre = $imagen->getRandomName();
            // Se mueve a public/uploads/productos
            $imagen->move(FCPATH . 'uploads/productos', $nuevoNombre);
            
            $data['imagen'] = $nuevoNombre;
        }

        $model->insert($data);

        return redirect()->to(site_url('productos'))
            ->with('success', 'Producto creado correctamente');
    }

    // ===================== FORM EDITAR =====================
    public function editar($id)
    {
        $productoModel = new ProductoModel();
        $producto = $productoModel->find($id);

        return view('productos/editar', [
            'producto' => $producto
        ]);
    }

    // ===================== UPDATE =====================
    public function actualizar($id)
    {
        $model = new ProductoModel();

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'precio' => $this->request->getPost('precio'),
            'stock'  => $this->request->getPost('stock'),
        ];

        $imagen = $this->request->getFile('imagen');
        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            $nuevoNombre = $imagen->getRandomName();
            $imagen->move(FCPATH . 'uploads/productos', $nuevoNombre);
            $data['imagen'] = $nuevoNombre;
        }

        $model->update($id, $data);

        return redirect()->to(site_url('productos'))
            ->with('success', 'Producto actualizado correctamente');
    }

    // ===================== DELETE =====================
    public function eliminar($id)
    {
        $productoModel = new ProductoModel();
        $productoModel->delete($id);

        return redirect()->to(site_url('productos'))
            ->with('success', 'Producto eliminado correctamente');
    }
}