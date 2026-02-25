<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateCmsContentTables extends AbstractMigration
{
    public function change(): void
    {
        /**
         * Change Method.
         *
         * Write your reversible migrations using this method.
         *
         * More information on writing migrations is available here:
         * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
         *
         * Remember to call "create()" or "update()" and NOT "save()" when working
         * with the Table class.
         */
        $this->table('cms_pages')
            ->addColumn('slug', 'string', ['limit' => 80])
            ->addColumn('display_name', 'string', ['limit' => 120])
            ->addColumn('event_name', 'enum', [
                'values' => ['homepage', 'dance', 'jazz', 'story', 'history', 'yummy'],
                'default' => 'homepage',
            ])
            ->addColumn('publication_status', 'enum', [
                'values' => ['draft', 'published'],
                'default' => 'draft',
            ])
            ->addColumn('published_at', 'datetime', ['null' => true])
            ->addColumn('updated_by_user_id', 'integer', ['null' => true])
            ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addIndex(['slug'], ['unique' => true, 'name' => 'uq_cms_pages_slug'])
            ->addIndex(['event_name'], ['name' => 'idx_cms_pages_event_name'])
            ->addIndex(['publication_status'], ['name' => 'idx_cms_pages_publication_status'])
            ->create();

        $this->table('cms_sections')
            ->addColumn('page_id', 'integer')
            ->addColumn('section_key', 'string', ['limit' => 80])
            ->addColumn('section_title', 'string', ['limit' => 120, 'null' => true])
            ->addColumn('display_order', 'integer', ['default' => 1])
            ->addColumn('is_enabled', 'boolean', ['default' => true])
            ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('page_id', 'cms_pages', 'id', ['delete' => 'CASCADE'])
            ->addIndex(['page_id', 'section_key'], ['unique' => true, 'name' => 'uq_cms_sections_page_key'])
            ->addIndex(['page_id', 'display_order'], ['name' => 'idx_cms_sections_order'])
            ->create();

        $this->table('cms_media')
            ->addColumn('file_path', 'string', ['limit' => 255])
            ->addColumn('mime_type', 'string', ['limit' => 120])
            ->addColumn('alt_text', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('width_px', 'integer', ['null' => true])
            ->addColumn('height_px', 'integer', ['null' => true])
            ->addColumn('file_size_bytes', 'integer', ['null' => true])
            ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addIndex(['file_path'], ['unique' => true, 'name' => 'uq_cms_media_file_path'])
            ->create();

        $this->table('cms_fields')
            ->addColumn('section_id', 'integer')
            ->addColumn('field_key', 'string', ['limit' => 80])
            ->addColumn('field_label', 'string', ['limit' => 120, 'null' => true])
            ->addColumn('field_type', 'enum', [
                'values' => ['text', 'html', 'url', 'number', 'boolean', 'media'],
                'default' => 'text',
            ])
            ->addColumn('text_value', 'text', ['null' => true])
            ->addColumn('number_value', 'decimal', ['precision' => 12, 'scale' => 2, 'null' => true])
            ->addColumn('boolean_value', 'boolean', ['null' => true])
            ->addColumn('media_id', 'integer', ['null' => true])
            ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('section_id', 'cms_sections', 'id', ['delete' => 'CASCADE'])
            ->addForeignKey('media_id', 'cms_media', 'id', ['delete' => 'SET_NULL'])
            ->addIndex(['section_id', 'field_key'], ['unique' => true, 'name' => 'uq_cms_fields_section_key'])
            ->addIndex(['field_type'], ['name' => 'idx_cms_fields_field_type'])
            ->create();
    }
}