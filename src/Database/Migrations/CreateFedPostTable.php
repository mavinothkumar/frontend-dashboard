<?php

namespace FED\Database\Migrations;

use FED\Database\Contracts\MigrationInterface;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CreateFedPostTable implements MigrationInterface {

	public function getVersion(): string {
		return '2026_09_01_000003_create_fed_post_table';
	}

	public function up(): void {
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( self::getSchemaSql() );
	}

	/**
	 * Return the canonical harmonized schema SQL for the fed_post table.
	 *
	 * @return string
	 */
	public static function getSchemaSql(): string {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();
		$post_table      = $wpdb->prefix . 'fed_post';

		return "CREATE TABLE `$post_table` (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			post_type VARCHAR(191) NOT NULL DEFAULT 'post',
			label_name VARCHAR(255) NULL,
			label VARCHAR(255) NULL,
			input_meta VARCHAR(191) NULL,
			input_type VARCHAR(50) NULL,
			input_order INT(10) NOT NULL DEFAULT 0,
			placeholder VARCHAR(255) NULL,
			class_name VARCHAR(255) NULL,
			id_name VARCHAR(255) NULL,
			input_step VARCHAR(50) NULL,
			input_min VARCHAR(50) NULL,
			input_max VARCHAR(50) NULL,
			input_row VARCHAR(50) NULL,
			is_tooltip VARCHAR(50) NOT NULL DEFAULT 'no',
			tooltip_title VARCHAR(255) NULL,
			tooltip_body VARCHAR(255) NULL,
			input_value LONGTEXT NULL,
			user_role LONGTEXT NULL,
			input_location VARCHAR(191) NULL,
			options LONGTEXT NULL,
			extra LONGTEXT NULL,
			extended LONGTEXT NULL,
			is_required VARCHAR(50) NOT NULL DEFAULT 'false',
			status VARCHAR(50) NOT NULL DEFAULT 'active',
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY post_meta (post_type, input_meta),
			KEY input_order (input_order)
		) $charset_collate;";
	}

	public function down(): void {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
		$wpdb->query( "DROP TABLE IF EXISTS `{$wpdb->prefix}fed_post`" );
	}
}
