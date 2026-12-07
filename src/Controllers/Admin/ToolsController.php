<?php
/**
 * Tools Hub & Navigation Shell Controller.
 *
 * @package Frontend Dashboard
 */

namespace FED\Controllers\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ToolsController
 *
 * Orchestrates the modular Tools & Diagnostics Hub landing page and sub-tool navigation shell.
 */
class ToolsController {

	/**
	 * Render the Tools Hub or the requested active tool inside the navigation shell.
	 */
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'frontend-dashboard' ) );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active_tool = isset( $_GET['tool'] ) ? sanitize_key( wp_unslash( $_GET['tool'] ) ) : '';
		if ( 'database' === $active_tool ) {
			$active_tool = 'database_tables';
		}

		$metrics = $this->get_summary_metrics();
		$tools   = $this->get_tools( $metrics );

		if ( empty( $active_tool ) || 'hub' === $active_tool || ! isset( $tools[ $active_tool ] ) ) {
			include BC_FED_PLUGIN_DIR . '/templates/admin/tools/hub.php';
			return;
		}

		$current_tool = $tools[ $active_tool ];
		include BC_FED_PLUGIN_DIR . '/templates/admin/tools/shell.php';
	}

	/**
	 * Build the registered tools list.
	 *
	 * @param array $metrics Summary metrics for tool badges.
	 * @return array
	 */
	public function get_tools( array $metrics = array() ): array {
		if ( empty( $metrics ) ) {
			$metrics = $this->get_summary_metrics();
		}

		$tools = array(
			'system_health'   => array(
				'slug'        => 'system_health',
				'title'       => __( 'System & Health', 'frontend-dashboard' ),
				'description' => __( 'Inspect PHP and WordPress runtime limits, SSL status, writable directories, extensions, and active add-ons.', 'frontend-dashboard' ),
				'icon'        => 'fas fa-stethoscope',
				'accent'      => 'indigo',
				'category'    => __( 'Diagnostics', 'frontend-dashboard' ),
				'badge'       => sprintf( 'PHP %s', $metrics['php_version'] ),
				'highlights'  => array( __( 'Environment', 'frontend-dashboard' ), __( 'Extensions', 'frontend-dashboard' ), __( 'Modules', 'frontend-dashboard' ) ),
				'callback'    => array( $this, 'render_legacy_status_tab' ),
			),
			'database_tables' => array(
				'slug'        => 'database_tables',
				'title'       => __( 'Database Tables', 'frontend-dashboard' ),
				'description' => __( 'Inspect plugin table health, row counts, and sizes; repair missing schemas, optimize, truncate, or drop tables.', 'frontend-dashboard' ),
				'icon'        => 'fas fa-database',
				'accent'      => 'emerald',
				'category'    => __( 'Database', 'frontend-dashboard' ),
				'badge'       => sprintf(
					/* translators: 1: Installed tables count, 2: Total expected tables count */
					__( '%1$d / %2$d Tables', 'frontend-dashboard' ),
					(int) $metrics['tables_installed'],
					(int) $metrics['tables_total']
				),
				'highlights'  => array( __( 'Schema Check', 'frontend-dashboard' ), __( 'Optimize', 'frontend-dashboard' ), __( 'Repair', 'frontend-dashboard' ) ),
				'callback'    => array( $this, 'render_legacy_status_tab' ),
			),
			'plugin_options'  => array(
				'slug'        => 'plugin_options',
				'title'       => __( 'Options Store', 'frontend-dashboard' ),
				'description' => __( 'Browse stored fed_* WordPress options, inspect serialized payloads, check autoload status, and clean stale keys.', 'frontend-dashboard' ),
				'icon'        => 'fas fa-sliders-h',
				'accent'      => 'teal',
				'category'    => __( 'Database', 'frontend-dashboard' ),
				'badge'       => sprintf(
					/* translators: %d: Number of plugin options */
					__( '%d Options', 'frontend-dashboard' ),
					(int) $metrics['options_count']
				),
				'highlights'  => array( __( 'fed_* Keys', 'frontend-dashboard' ), __( 'Autoload', 'frontend-dashboard' ), __( 'Cleanup', 'frontend-dashboard' ) ),
				'callback'    => array( $this, 'render_legacy_status_tab' ),
			),
			'scheduled_crons' => array(
				'slug'        => 'scheduled_crons',
				'title'       => __( 'Scheduled Crons', 'frontend-dashboard' ),
				'description' => __( 'Monitor WordPress and Frontend Dashboard cron schedules, recurrence intervals, next run times, and trigger manual runs.', 'frontend-dashboard' ),
				'icon'        => 'fas fa-clock',
				'accent'      => 'amber',
				'category'    => __( 'Automation', 'frontend-dashboard' ),
				'badge'       => sprintf(
					/* translators: %d: Number of cron jobs */
					__( '%d Jobs', 'frontend-dashboard' ),
					(int) $metrics['cron_count']
				),
				'highlights'  => array( __( 'WP-Cron', 'frontend-dashboard' ), __( 'Intervals', 'frontend-dashboard' ), __( 'Run Now', 'frontend-dashboard' ) ),
				'callback'    => array( $this, 'render_legacy_status_tab' ),
			),
			'activity_log'    => array(
				'slug'        => 'activity_log',
				'title'       => __( 'Activity & Error Logs', 'frontend-dashboard' ),
				'description' => __( 'Review recorded dashboard activity events, audit trail entries, and inspect or clear the plugin log file.', 'frontend-dashboard' ),
				'icon'        => 'fas fa-terminal',
				'accent'      => 'sky',
				'category'    => __( 'Logs', 'frontend-dashboard' ),
				'badge'       => $metrics['log_size'],
				'highlights'  => array( __( 'Audit Trail', 'frontend-dashboard' ), __( 'File Log', 'frontend-dashboard' ), __( 'Clear', 'frontend-dashboard' ) ),
				'callback'    => array( $this, 'render_legacy_status_tab' ),
			),
			'seeder'          => array(
				'slug'        => 'seeder',
				'title'       => __( 'Environment Seeder', 'frontend-dashboard' ),
				'description' => __( 'Quickly scaffold default dashboard pages, menus, sample profile fields, or reset test environment data.', 'frontend-dashboard' ),
				'icon'        => 'fas fa-seedling',
				'accent'      => 'purple',
				'category'    => __( 'Setup', 'frontend-dashboard' ),
				'badge'       => __( 'Utilities', 'frontend-dashboard' ),
				'highlights'  => array( __( 'Pages', 'frontend-dashboard' ), __( 'Menus', 'frontend-dashboard' ), __( 'Sample Data', 'frontend-dashboard' ) ),
				'callback'    => array( $this, 'render_legacy_status_tab' ),
			),
		);

		/**
		 * Filter the registered tools in the Frontend Dashboard Tools Hub.
		 *
		 * @param array $tools   Associative array of tool definitions keyed by slug.
		 * @param array $metrics Summary metrics array.
		 */
		$filtered = apply_filters( 'fed_tools_registry', $tools, $metrics );

		return is_array( $filtered ) ? $filtered : $tools;
	}

	/**
	 * Render a core tool tab using the legacy status view embedded inside the navigation shell.
	 *
	 * @param array $tool Current tool definition.
	 */
	public function render_legacy_status_tab( array $tool ): void {
		$slug = isset( $tool['slug'] ) ? sanitize_key( $tool['slug'] ) : 'system_health';
		if ( function_exists( 'fed_get_status_menu' ) ) {
			fed_get_status_menu( $slug, true );
		}
	}

	/**
	 * Gather lightweight summary metrics for the Tools Hub header and cards.
	 *
	 * @return array
	 */
	public function get_summary_metrics(): array {
		global $wpdb, $wp_version;

		$expected_tables = array(
			$wpdb->prefix . BC_FED_TABLE_USER_PROFILE,
			$wpdb->prefix . BC_FED_TABLE_POST,
			$wpdb->prefix . BC_FED_TABLE_MENU,
			$wpdb->prefix . BC_FED_TABLE_MENU_META,
			$wpdb->prefix . BC_FED_TABLE_PAYMENT,
			$wpdb->prefix . BC_FED_TABLE_PAYMENT_ITEMS,
			$wpdb->prefix . ( defined( 'BC_FED_TABLE_ACTIVITY_LOG' ) ? BC_FED_TABLE_ACTIVITY_LOG : 'fed_activity_log' ),
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$existing_tables = $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $wpdb->prefix . 'fed' ) . '%' ) );
		$existing_tables = is_array( $existing_tables ) ? $existing_tables : array();
		$all_tables      = array_unique( array_merge( $expected_tables, $existing_tables ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$options_count = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like( 'fed_' ) . '%'
			)
		);

		$crons      = _get_cron_array();
		$cron_count = 0;
		if ( is_array( $crons ) ) {
			foreach ( $crons as $hooks ) {
				if ( is_array( $hooks ) ) {
					foreach ( $hooks as $hook_events ) {
						$cron_count += is_array( $hook_events ) ? count( $hook_events ) : 0;
					}
				}
			}
		}

		$log_file = BC_FED_PLUGIN_DIR . '/log/dashboard.log';
		$log_size = file_exists( $log_file ) ? size_format( filesize( $log_file ), 2 ) : '0 B';

		return array(
			'php_version'      => PHP_VERSION,
			'wp_version'       => $wp_version,
			'tables_installed' => count( $existing_tables ),
			'tables_total'     => count( $all_tables ),
			'options_count'    => $options_count,
			'cron_count'       => $cron_count,
			'log_size'         => $log_size,
		);
	}
}
