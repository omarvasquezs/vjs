<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCajaEgresosTable extends Migration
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
            'id_caja' => [
                'type'       => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'fecha' => [
                'type' => 'DATETIME',
            ],
            'descripcion' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'monto' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'id_usuario' => [
                'type'       => 'INT',
                'constraint'     => 11,
            ],
        ]);

        // Llave primaria
        $this->forge->addKey('id', true);
        
        // Crear la tabla
        $this->forge->createTable('caja_egresos');
    }

    public function down()
    {
        // Eliminar la tabla si se hace un rollback
        $this->forge->dropTable('caja_egresos');
    }
}
