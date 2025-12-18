<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table            = 'productos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Estos campos permiten que la base de datos reciba la información
    protected $allowedFields    = ['nombre', 'precio', 'stock', 'imagen'];

    protected $useTimestamps = false;
}