<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateProducts extends Migration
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
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'stok' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'nonaktif'],
                'default'    => 'aktif',
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'on_update' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('products', true);

        // Insert dummy data
        $this->db->query("INSERT INTO products (nama, deskripsi, harga, stok, kategori, status) VALUES
            ('Laptop ASUS VivoBook', 'Laptop ringan dengan prosesor Intel Core i5, RAM 8GB, SSD 512GB', 7500000.00, 15, 'Elektronik', 'aktif'),
            ('Mouse Logitech MX Master', 'Mouse wireless ergonomis untuk produktivitas tinggi', 1250000.00, 30, 'Aksesoris', 'aktif'),
            ('Keyboard Mechanical Keychron', 'Keyboard mechanical dengan switch brown, wireless', 1450000.00, 20, 'Aksesoris', 'aktif'),
            ('Monitor Samsung 24 inch', 'Monitor IPS Full HD 24 inch dengan fitur eye care', 1850000.00, 10, 'Elektronik', 'aktif'),
            ('Webcam Logitech C920', 'Webcam HD 1080p dengan autofocus', 950000.00, 25, 'Aksesoris', 'aktif'),
            ('USB Hub 7 Port', 'USB hub dengan 7 port dan power adapter', 250000.00, 50, 'Aksesoris', 'aktif'),
            ('Headset HyperX Cloud', 'Headset gaming dengan suara surround', 850000.00, 18, 'Audio', 'aktif'),
            ('SSD External 1TB', 'SSD portable 1TB dengan kecepatan tinggi', 1650000.00, 12, 'Storage', 'aktif'),
            ('Laptop Stand Aluminium', 'Stand laptop aluminium dengan adjustable height', 350000.00, 40, 'Aksesoris', 'aktif'),
            ('Cable Management Kit', 'Kit manajemen kabel lengkap', 125000.00, 100, 'Aksesoris', 'aktif')");
    }

    public function down()
    {
        $this->forge->dropTable('products', true);
    }
}
