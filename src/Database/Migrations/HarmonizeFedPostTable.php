<?php

namespace FED\Database\Migrations;

use FED\Database\Contracts\MigrationInterface;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class HarmonizeFedPostTable
 *
 * Ensures existing fed_post tables include all legacy and modern columns
 * required by custom post field creation and editing.
 */
class HarmonizeFedPostTable implements MigrationInterface {

	/**
	 * Unique migration version.
	 *
	 * @return string
	 */
	public function getVersion(): string {
		return '2026_11_28_000009_harmonize_fed_post_table';
	}

	/**
	 * Run migration.
	 */
	public function up(): void {
		( new CreateFedPostTable() )->up();
	}

	/**
	 * Rollback migration (non-destructive).
	 */
	public function down(): void {
		// Intentional no-op to preserve user post field configurations.
	}
}
