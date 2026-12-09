<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // TIPOS DE USUÁRIOS
        $data = [
            ["nome" => "CANDIDATA"],
            ["nome" => "MENTOR"],
        ];
        DB::table('types')->insert($data);

        // PERMISSÕES
        $data = [
            // Candidata
            ["regra" => "post.index", "permissao" => 1, "type_id" => 1],
            ["regra" => "post.create", "permissao" => 0, "type_id" => 1],
            ["regra" => "post.edit", "permissao" => 0, "type_id" => 1],
            ["regra" => "post.show", "permissao" => 1, "type_id" => 1],
            ["regra" => "post.destroy", "permissao" => 0, "type_id" => 1],
            // Mentor
            ["regra" => "post.index", "permissao" => 1, "type_id" => 2],
            ["regra" => "post.create", "permissao" => 1, "type_id" => 2],
            ["regra" => "post.edit", "permissao" => 1, "type_id" => 2],
            ["regra" => "post.show", "permissao" => 1, "type_id" => 2],
            ["regra" => "post.destroy", "permissao" => 1, "type_id" => 2],
        ];
        DB::table('permissions')->insert($data);
    }
}

