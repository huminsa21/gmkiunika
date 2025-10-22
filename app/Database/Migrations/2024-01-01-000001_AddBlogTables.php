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
                'constraint' => '255',
                'null' => false
            ],
            'slug' => [
                'type' => 'VARCHAR', 
                'constraint' => '255',
                'null' => false
            ],
            'konten' => [
                'type' => 'TEXT',
                'null' => false
            ],
            'excerpt' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'kategori' => [
                'type' => 'ENUM',
                'constraint' => ['puisi', 'cerpen', 'renungan', 'artikel', 'berita'],
                'null' => false
            ],
            'featured_image' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['draft', 'published', 'archived'],
                'default' => 'draft',
                'null' => false
            ],
            'id_penulis' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false
            ],
            'view_count' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'null' => false
            ],
            'published_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => false
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => false
            ]
        ]);
        
        $this->forge->addPrimaryKey('id_post');
        $this->forge->addKey('slug');
        $this->forge->addKey('kategori');
        $this->forge->addKey('status');
        $this->forge->addKey('id_penulis');
        $this->forge->addForeignKey('id_penulis', 'anggota', 'id_anggota', 'CASCADE', 'CASCADE');
        $this->forge->createTable('posts');
        
        // Post Categories table
        $this->forge->addField([
            'id_category' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'nama_category' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => false
            ],
            'slug' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => false
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true
            ]
        ]);
        
        $this->forge->addPrimaryKey('id_category');
        $this->forge->addKey('slug');
        $this->forge->createTable('post_categories');
        
        // Post Tags table
        $this->forge->addField([
            'id_tag' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'nama_tag' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => false
            ],
            'slug' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => false
            ]
        ]);
        
        $this->forge->addPrimaryKey('id_tag');
        $this->forge->addKey('slug');
        $this->forge->createTable('post_tags');
        
        // Post Tag Relations table
        $this->forge->addField([
            'id_post' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'id_tag' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ]
        ]);
        
        $this->forge->addPrimaryKey(['id_post', 'id_tag']);
        $this->forge->addForeignKey('id_post', 'posts', 'id_post', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_tag', 'post_tags', 'id_tag', 'CASCADE', 'CASCADE');
        $this->forge->createTable('post_tag_relations');
    }

    public function down()
    {
        $this->forge->dropTable('post_tag_relations', true);
        $this->forge->dropTable('post_tags', true);
        $this->forge->dropTable('post_categories', true);
        $this->forge->dropTable('posts', true);
    }
}
