<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServicesModule extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('services')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 160,
                ],
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 180,
                ],
                'duration_minutes' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 60,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'display_order' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->addKey('is_active');
            $this->forge->addKey('display_order');
            $this->forge->createTable('services', true);
        }

        if (! $this->db->fieldExists('service_id', 'booking_requests')) {
            $this->forge->addColumn('booking_requests', [
                'service_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'service',
                ],
            ]);
        }

        if (! $this->db->fieldExists('service_duration_minutes', 'booking_requests')) {
            $this->forge->addColumn('booking_requests', [
                'service_duration_minutes' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'service_id',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('service_duration_minutes', 'booking_requests')) {
            $this->forge->dropColumn('booking_requests', 'service_duration_minutes');
        }

        if ($this->db->fieldExists('service_id', 'booking_requests')) {
            $this->forge->dropColumn('booking_requests', 'service_id');
        }

        if ($this->db->tableExists('services')) {
            $this->forge->dropTable('services', true);
        }
    }
}
