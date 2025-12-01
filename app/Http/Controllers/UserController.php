<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //

    /**
     * Insertar usuarios de ejemplo
     */
    public function insertarUsuariosEjemplo()
    {
        try {
            $users = [
                [
                    'name' => 'Roberto Garcia',
                    'email' => 'roberto@example.com',
                    'password' => 'password'
                ],
                [
                    'name' => 'Ricardo Martínez',
                    'email' => 'ricardo@example.com',
                    'password' => 'password'
                ],
                [
                    'name' => 'Luis Hernandez',
                    'email' => 'luis@example.com',
                    'password' => 'password'
                ],
                [
                    'name' => 'Carlos Sanchez',
                    'email' => 'carlos@example.com',
                    'password' => 'password'
                ],
                [
                    'name' => 'Rosa Juarez',
                    'email' => 'rosa@example.com',
                    'password' => 'password'
                ],
            ];

            foreach ($users as $userData) {
                User::firstOrCreate(
                    ['email' => $userData['email']],
                    [
                        'name' => $userData['name'],
                        'password' => Hash::make($userData['password'])
                    ]
                );
            }

            return "Usuarios de ejemplo insertados correctamente";
        } catch (\Exception $e) {
            return "Error al insertar usuarios: " . $e->getMessage();
        }
    }

    /**
     * 5. Encontar todos los usuarios cuyos nombres comiencen con la letra "R"
     */
    public function usuariosNombreConR()
    {
        try {
            return User::getUsersByNameStartingWith('R');
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}
