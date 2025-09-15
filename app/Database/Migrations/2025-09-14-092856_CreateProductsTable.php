<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT','unsigned' => true, 'auto_increment' => true],
            'image' => ['type' => 'VARCHAR', 'constraint' => 250],
            'category' => ['type' => 'VARCHAR', 'constraint' => 250],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 250]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}
