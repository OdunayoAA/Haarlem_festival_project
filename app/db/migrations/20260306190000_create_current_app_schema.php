<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateCurrentAppSchema extends AbstractMigration
{
    public function change(): void
    {
        if (!$this->hasTable('users')) {
            $this->table('users')
                ->addColumn('role', 'enum', ['values' => ['admin', 'visitor', 'customer', 'employee'], 'default' => 'visitor'])
                ->addColumn('name', 'string', ['limit' => 120])
                ->addColumn('email', 'string', ['limit' => 190])
                ->addColumn('password_hash', 'string', ['limit' => 255])
                ->addColumn('phone', 'string', ['limit' => 30, 'null' => true])
                ->addColumn('address', 'string', ['limit' => 255, 'null' => true])
                ->addColumn('reset_token_hash', 'char', ['limit' => 64, 'null' => true])
                ->addColumn('reset_expires_at', 'datetime', ['null' => true])
                ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
                ->addColumn('email_verified_at', 'datetime', ['null' => true])
                ->addColumn('email_verify_token_hash', 'char', ['limit' => 64, 'null' => true])
                ->addColumn('email_verify_expires_at', 'datetime', ['null' => true])
                ->addIndex(['email'], ['unique' => true, 'name' => 'uq_users_email'])
                ->create();
        }

        if (!$this->hasTable('event_types')) {
            $this->table('event_types')
                ->addColumn('name', 'string', ['limit' => 80])
                ->addIndex(['name'], ['unique' => true, 'name' => 'uq_event_types_name'])
                ->create();
        }

        if (!$this->hasTable('events')) {
            $this->table('events')
                ->addColumn('event_type_id', 'integer')
                ->addColumn('title', 'string', ['limit' => 160])
                ->addColumn('slug', 'string', ['limit' => 190])
                ->addColumn('description', 'text', ['null' => true])
                ->addColumn('hero_image', 'string', ['limit' => 255, 'null' => true])
                ->addColumn('created_by', 'integer', ['default' => 1])
                ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
                ->addForeignKey('event_type_id', 'event_types', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
                ->addIndex(['slug'], ['unique' => true, 'name' => 'uq_events_slug'])
                ->addIndex(['event_type_id'], ['name' => 'idx_events_event_type'])
                ->create();
        }

        if (!$this->hasTable('pages')) {
            $this->table('pages')
                ->addColumn('event_id', 'integer', ['null' => true])
                ->addColumn('event_type_id', 'integer', ['null' => true])
                ->addColumn('title', 'string', ['limit' => 160, 'null' => true])
                ->addColumn('slug', 'string', ['limit' => 190, 'null' => true])
                ->addColumn('created_by', 'integer', ['default' => 1])
                ->addForeignKey('event_id', 'events', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
                ->addForeignKey('event_type_id', 'event_types', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
                ->addIndex(['slug'], ['name' => 'idx_pages_slug'])
                ->addIndex(['event_id'], ['name' => 'idx_pages_event_id'])
                ->create();
        }

        if (!$this->hasTable('page_sections')) {
            $this->table('page_sections')
                ->addColumn('page_id', 'integer')
                ->addColumn('section_type', 'string', ['limit' => 120])
                ->addColumn('title', 'text', ['null' => true])
                ->addColumn('content', 'text', ['null' => true])
                ->addColumn('image_url', 'string', ['limit' => 255, 'null' => true])
                ->addForeignKey('page_id', 'pages', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
                ->addIndex(['page_id', 'section_type'], ['name' => 'idx_page_sections_page_section'])
                ->create();
        }

        if (!$this->hasTable('locations')) {
            $this->table('locations')
                ->addColumn('name', 'string', ['limit' => 160])
                ->addColumn('address', 'string', ['limit' => 255, 'null' => true])
                ->addColumn('city', 'string', ['limit' => 120, 'null' => true])
                ->create();
        }

        if (!$this->hasTable('sessions')) {
            $this->table('sessions')
                ->addColumn('event_id', 'integer')
                ->addColumn('location_id', 'integer')
                ->addColumn('hall_id', 'integer', ['null' => true])
                ->addColumn('chef_id', 'integer', ['null' => true])
                ->addColumn('session_date', 'date')
                ->addColumn('start_time', 'time')
                ->addColumn('end_time', 'time')
                ->addColumn('language', 'string', ['limit' => 80, 'null' => true])
                ->addColumn('total_seats', 'integer', ['default' => 0])
                ->addColumn('available_seats', 'integer', ['default' => 0])
                ->addColumn('remarks', 'text', ['null' => true])
                ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
                ->addForeignKey('event_id', 'events', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
                ->addForeignKey('location_id', 'locations', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
                ->addIndex(['event_id'], ['name' => 'idx_sessions_event_id'])
                ->create();
        }

        if (!$this->hasTable('ticket_prices')) {
            $this->table('ticket_prices')
                ->addColumn('session_id', 'integer')
                ->addColumn('ticket_type_id', 'integer')
                ->addColumn('price', 'decimal', ['precision' => 10, 'scale' => 2])
                ->addColumn('discount', 'decimal', ['precision' => 10, 'scale' => 2, 'default' => 0])
                ->addForeignKey('session_id', 'sessions', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
                ->addIndex(['session_id'], ['name' => 'idx_ticket_prices_session'])
                ->create();
        }

        if (!$this->hasTable('images')) {
            $this->table('images')
                ->addColumn('event_id', 'integer', ['null' => true])
                ->addColumn('file_name', 'string', ['limit' => 255])
                ->addColumn('image_type', 'string', ['limit' => 80])
                ->addForeignKey('event_id', 'events', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
                ->addIndex(['event_id'], ['name' => 'idx_images_event_id'])
                ->create();
        }
    }
}
