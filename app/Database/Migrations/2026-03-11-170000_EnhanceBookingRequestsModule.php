<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhanceBookingRequestsModule extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('appointment_at', 'booking_requests')) {
            $this->forge->addColumn('booking_requests', [
                'appointment_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'appointment_time',
                ],
            ]);
        }

        if (! $this->db->fieldExists('source', 'booking_requests')) {
            $this->forge->addColumn('booking_requests', [
                'source' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'website',
                    'after'      => 'status',
                ],
            ]);
        }

        if (! $this->db->fieldExists('internal_notes', 'booking_requests')) {
            $this->forge->addColumn('booking_requests', [
                'internal_notes' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'message',
                ],
            ]);
        }

        if (! $this->db->fieldExists('updated_by_admin_id', 'booking_requests')) {
            $this->forge->addColumn('booking_requests', [
                'updated_by_admin_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'user_agent',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('updated_by_admin_id', 'booking_requests')) {
            $this->forge->dropColumn('booking_requests', 'updated_by_admin_id');
        }
        if ($this->db->fieldExists('internal_notes', 'booking_requests')) {
            $this->forge->dropColumn('booking_requests', 'internal_notes');
        }
        if ($this->db->fieldExists('source', 'booking_requests')) {
            $this->forge->dropColumn('booking_requests', 'source');
        }
        if ($this->db->fieldExists('appointment_at', 'booking_requests')) {
            $this->forge->dropColumn('booking_requests', 'appointment_at');
        }
    }
}
