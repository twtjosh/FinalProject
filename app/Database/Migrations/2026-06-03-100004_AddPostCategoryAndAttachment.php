<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPostCategoryAndAttachment extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('posts', [
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'general',
                'after'      => 'body',
            ],
            'attachment' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'category',
            ],
        ]);

        $this->forge->addKey('category');
    }

    public function down(): void
    {
        $this->forge->dropColumn('posts', ['category', 'attachment']);
    }
}
