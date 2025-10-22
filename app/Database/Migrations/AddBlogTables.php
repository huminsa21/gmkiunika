<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBlogTables extends Migration
{
    public function up()
    {
        // Posts table
        $this->forge->addField([
            'id_post' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'judul' => [
                'type' => 'VARCHAR',
                'constraint' => '255'
            ],
            'slug' => [
                'type' => 'VARCHAR', 
                'constraint' => '255',
                'unique' => true
            ],
            // ... lanjutkan sesuai struktur di atas
        ]);
        
        $this->forge->addPrimaryKey('id_post');
        $this->forge->addForeignKey('id_penulis', 'anggota', 'id_anggota');
        $this->forge->createTable('posts');
        
        // Lanjut untuk tabel lainnya...
    }

    public function down()
    {
        $this->forge->dropTable('posts');
        $this->forge->dropTable('post_categories');
        $this->forge->dropTable('post_tags');
        $this->forge->dropTable('post_tag_relations');
    }
}