<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use App\Models\User;

class Pedido extends Model
{
    // definimos los campos asignables
    protected $fillable = [
        'producto',
        'cantidad',
        'total',
        'user_id'
    ];

    // definimos la relacion con la tabla users
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 2. Recupera todos los pedidos asociados al usuario con ID 2
     */
    public static function getPedidosByUserId($userId)
    {
        return DB::table('pedidos')
            ->where('user_id', $userId)
            ->get();
    }

    /**
     * 3. Obtener la informacion detallada de los pedidos, 
     * incluyendo el nombre y correo electrónico de los usuarios
     */
    public static function getPedidosWithUserInfo()
    {
        return DB::table('pedidos')
            ->join('users', 'pedidos.user_id', '=', 'users.id')
            ->select('pedidos.*', 'users.name as usuario_nombre', 'users.email as usuario_email')
            ->get();
    }

    /**
     * 4. Recuperar todos los pedidos cuyo total este en el rango de $100 a $250
     */
    public static function getPedidosByTotalRange($min = 100, $max = 250)
    {
        return DB::table('pedidos')
            ->whereBetween('total', [$min, $max])
            ->get();
    }

    

    /**
     * 6. Calcula el total de registros en la tabla de pedidos para el usuario con ID 5
     */
    public static function getTotalPedidosByUserId($userId)
    {
        return DB::table('pedidos')
            ->where('user_id', $userId)
            ->count();
    }

    /**
     * 7. Recuperar todos los pedidos junto con la informacion de los usuarios, 
     * ordenarlos de forma descendente segun el total del pedido
     */
    public static function getPedidosWithUsersOrderedByTotal()
    {
        return DB::table('pedidos')
            ->join('users', 'pedidos.user_id', '=', 'users.id')
            ->select('pedidos.*', 'users.name as usuario_nombre', 'users.email as usuario_email')
            ->orderBy('pedidos.total', 'DESC')
            ->get();
    }

    /**
     * 8. Obtener la suma total del campo "total" en la tabla de pedidos
     */
    public static function getSumTotalPedidos()
    {
        return DB::table('pedidos')
            ->sum('total');
    }

    /**
     * 9. Encontrar el pedido mas economico, 
     * junto con el nombre del usuario asociado
     */
    public static function getPedidoMasEconomicoWithUser()
    {
        return DB::table('pedidos')
            ->join('users', 'pedidos.user_id', '=', 'users.id')
            ->select('pedidos.*', 'users.name as usuario_nombre')
            ->orderBy('pedidos.total', 'ASC')
            ->first();
    }

    /**
     * 10. Obtener el producto, la cantidad y el total de cada pedido, agruparlos por usuario
     */
    public static function getPedidosGroupedByUser()
    {
        return DB::table('pedidos')
            ->join('users', 'pedidos.user_id', '=', 'users.id')
            ->select(
                'users.id as user_id',
                'users.name as usuario_nombre',
                DB::raw('GROUP_CONCAT(pedidos.producto) as productos'),
                DB::raw('SUM(pedidos.cantidad) as total_cantidad'),
                DB::raw('SUM(pedidos.total) as total_pedidos')
            )
            ->groupBy('users.id', 'users.name')
            ->get();
    }
}
