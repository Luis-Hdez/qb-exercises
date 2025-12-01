<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pedido $pedido)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pedido $pedido)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pedido $pedido)
    {
        //
    }

    /**
     * 1. Función para insertar registros de ejemplo (punto 1)
     */
    public function insertarRegistrosEjemplo()
    {
        try {
            
            // Insertar pedidos de ejemplo
            $pedidos = [
                ['producto' => 'Laptop', 'cantidad' => 1, 'total' => 1200.00, 'user_id' => 1],
                ['producto' => 'Mouse', 'cantidad' => 2, 'total' => 50.00, 'user_id' => 2],
                ['producto' => 'Teclado', 'cantidad' => 1, 'total' => 150.00, 'user_id' => 2],
                ['producto' => 'Monitor', 'cantidad' => 1, 'total' => 300.00, 'user_id' => 3],
                ['producto' => 'Audífonos', 'cantidad' => 3, 'total' => 200.00, 'user_id' => 2],
                ['producto' => 'Tablet', 'cantidad' => 1, 'total' => 180.00, 'user_id' => 4],
                ['producto' => 'Smartphone', 'cantidad' => 1, 'total' => 600.00, 'user_id' => 5],
                ['producto' => 'Cargador', 'cantidad' => 2, 'total' => 40.00, 'user_id' => 2],
                ['producto' => 'Fundas', 'cantidad' => 5, 'total' => 75.00, 'user_id' => 3],
                ['producto' => 'Soporte', 'cantidad' => 1, 'total' => 120.00, 'user_id' => 5],
            ];

            foreach ($pedidos as $pedido) {
                Pedido::firstOrCreate(
                    [
                        'producto' => $pedido['producto'],
                        'user_id' => $pedido['user_id']
                    ],
                    $pedido
                );
            }

            return "Pedidos de ejemplo insertados correctamente";

        } catch (\Exception $e) {
            return "Error al insertar pedidos: " . $e->getMessage();
        }
    }

    /**
     * 2. Recupera todos los pedidos asociados al usuario con ID 2
     */
    public function pedidosUsuario2()
    {
        try {
            return Pedido::getPedidosByUserId(2);
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /**
     * 3. Obtén la información detallada de los pedidos, incluyendo el nombre y correo electrónico de los usuarios
     */
    public function pedidosConInfoUsuarios()
    {
        try {
            return Pedido::getPedidosWithUserInfo();
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /**
     * 4. Recupera todos los pedidos cuyo total esté en el rango de $100 a $250
     */
    public function pedidosRango100a250()
    {
        try {
            return Pedido::getPedidosByTotalRange(100, 250);
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }


    /**
     * 6. Calcular el total de registros en la tabla de pedidos para el usuario con ID 5
     */
    public function totalPedidosUsuario5()
    {
        try {
            return Pedido::getTotalPedidosByUserId(5);
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /**
     * 7. Recupera todos los pedidos junto con la información de los usuarios, 
     * ordenarlos de forma descendente segun el total del pedido
     */
    public function pedidosConUsuariosOrdenados()
    {
        try {
            return Pedido::getPedidosWithUsersOrderedByTotal();
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /**
     * 8. Obtener la suma total del campo "total" en la tabla de pedidos
     */
    public function sumaTotalPedidos()
    {
        try {
            return Pedido::getSumTotalPedidos();
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /**
     * 9. Encuentra el pedido mas economico, junto con el nombre del usuario asociado
     */
    public function pedidoMasEconomico()
    {
        try {
            return Pedido::getPedidoMasEconomicoWithUser();
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /**
     * 10. Obtner el producto, la cantidad y el total de cada pedido, agrupárlos por usuario
     */
    public function pedidosAgrupadosPorUsuario()
    {
        try {
            return Pedido::getPedidosGroupedByUser();
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }


}
