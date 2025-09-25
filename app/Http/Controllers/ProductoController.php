<?php

namespace App\Http\Controllers;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $query = Producto::query();

        if (request()->has('search')) {
            $search = request()->input('search');
            $query->where('nombre', 'like', "%{$search}%")
                  ->orWhere('precio', 'like', "%{$search}%");
        }

        return ProductoResource::collection($query->paginate(10));
    }
}
