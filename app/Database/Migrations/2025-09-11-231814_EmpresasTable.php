<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EmpresasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'cnpj_basico' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'razao_social' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'natureza_juridica' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'qualificacao' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'capital_social' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'porte' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'ente_federativo_responsavel' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('empresas');
    }

    public function down()
    {
        //
    }
}
