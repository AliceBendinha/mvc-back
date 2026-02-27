<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
   public function run(): void
    {
        Role::firstOrCreate(
            ['nome' => 'admin'],
            ['descricao' => 'Administrador do sistema com acesso total']
        );

        Role::firstOrCreate(
            ['nome' => 'gerente'],
            ['descricao' => 'Gerente de farmácia']
        );

        Role::firstOrCreate(
            ['nome' => 'usuario'],
            ['descricao' => 'Usuário comum']
        );
    }
}
