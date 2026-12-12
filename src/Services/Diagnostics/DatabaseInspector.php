<?php
/**
 * Database Inspector Service.
 *
 * Inspects Core and Add-on database tables for existence, schema drift, row counts, and sizes,
 * and provides safe per-table repair, truncate, and drop operations.
 *
 * @package Frontend Dashboard
 */

namespace FED\Services\Diagnostics;

use FED\Database\Activator;
use FED\Database\Migrations\CreateFedEmailLogsTable;
use FED\Database\Migrations\CreateFedLogsTable;
use FED\Database\Migrations\CreateFedNotificationsTable;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class DatabaseInspector
 */
class DatabaseInspector {

	/**
	 * Get canonical Core and Add-on table definitions.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public function get_table_definitions(): array {
		global $wpdb;

		$definitions = array(
			$wpdb->prefix . BC_FED_TABLE_USER_PROFILE  => array(
				'label'           => __( 'User Profile Fields', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Forms & Fields', 'frontend-dashboard' ),
				'description'     => __( 'Stores custom user profile, registration, and dashboard form field schemas.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'input_meta',
					'label_name',
					'input_order',
					'show_register',
					'show_dashboard',
					'show_user_profile',
					'is_required',
					'input_type',
					'placeholder',
					'class_name',
					'id_name',
					'input_step',
					'input_min',
					'input_max',
					'input_row',
					'is_tooltip',
					'tooltip_title',
					'tooltip_body',
					'input_value',
					'user_role',
					'input_location',
					'extra',
					'menu',
					'extended',
				),
				'repair_callback' => array( $this, 'repair_activator_tables' ),
			),
			$wpdb->prefix . BC_FED_TABLE_POST          => array(
				'label'           => __( 'Post & Custom Post Fields', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Forms & Fields', 'frontend-dashboard' ),
				'description'     => __( 'Stores custom post field definitions, validation constraints, placement, and taxonomy bindings.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'post_type',
					'label_name',
					'label',
					'input_meta',
					'input_type',
					'input_order',
					'placeholder',
					'class_name',
					'id_name',
					'input_step',
					'input_min',
					'input_max',
					'input_row',
					'is_tooltip',
					'tooltip_title',
					'tooltip_body',
					'input_value',
					'user_role',
					'input_location',
					'options',
					'extra',
					'extended',
					'is_required',
					'status',
					'created_at',
					'updated_at',
				),
				'repair_callback' => array( $this, 'repair_activator_tables' ),
			),
			$wpdb->prefix . BC_FED_TABLE_MENU          => array(
				'label'           => __( 'Dashboard Menus', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Navigation', 'frontend-dashboard' ),
				'description'     => __( 'Stores frontend dashboard navigation menu items, icons, ordering, and role permissions.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'menu_slug',
					'menu',
					'menu_order',
					'menu_image_id',
					'show_user_profile',
					'extra',
					'user_role',
					'extended',
					'parent_id',
					'menu_type',
				),
				'repair_callback' => array( $this, 'repair_activator_tables' ),
			),
			$wpdb->prefix . BC_FED_TABLE_MENU_META     => array(
				'label'           => __( 'Dashboard Menu Metadata', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Navigation', 'frontend-dashboard' ),
				'description'     => __( 'Stores extended key-value metadata attached to dashboard menu items.', 'frontend-dashboard' ),
				'columns'         => array(
					'meta_id',
					'menu_id',
					'meta_key',
					'meta_value',
				),
				'repair_callback' => array( $this, 'repair_activator_tables' ),
			),
			$wpdb->prefix . BC_FED_TABLE_PAYMENT       => array(
				'label'           => __( 'Payments', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Commerce', 'frontend-dashboard' ),
				'description'     => __( 'Records payment transactions, gateway sources, amounts, currencies, and statuses.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'user_id',
					'payment_type',
					'payment_source',
					'transaction_id',
					'amount',
					'currency',
					'status',
					'created',
				),
				'repair_callback' => array( $this, 'repair_activator_tables' ),
			),
			$wpdb->prefix . BC_FED_TABLE_PAYMENT_ITEMS => array(
				'label'           => __( 'Payment Line Items', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Commerce', 'frontend-dashboard' ),
				'description'     => __( 'Stores itemized line items, prices, and quantities linked to payment transactions.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'payment_id',
					'item_name',
					'item_price',
					'quantity',
				),
				'repair_callback' => array( $this, 'repair_activator_tables' ),
			),
			$wpdb->prefix . ( defined( 'BC_FED_TABLE_ACTIVITY_LOG' ) ? BC_FED_TABLE_ACTIVITY_LOG : 'fed_activity_log' ) => array(
				'label'           => __( 'Activity & Audit Log', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Logs & Audits', 'frontend-dashboard' ),
				'description'     => __( 'Records system, security, database, and user activity events with IP and context metadata.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'user_id',
					'user_login',
					'user_email',
					'user_display_name',
					'channel',
					'level',
					'action',
					'message',
					'context',
					'action_type',
					'action_title',
					'description',
					'status',
					'ip_address',
					'user_agent',
					'created_at',
				),
				'repair_callback' => array( $this, 'repair_activity_log_table' ),
			),
			$wpdb->prefix . ( defined( 'BC_FED_TABLE_EMAIL_LOGS' ) ? BC_FED_TABLE_EMAIL_LOGS : 'fed_email_logs' ) => array(
				'label'           => __( 'Email Queue & Delivery Logs', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Communications', 'frontend-dashboard' ),
				'description'     => __( 'Tracks outbound email queue payloads, provider responses, retries, and delivery statuses.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'uuid',
					'event_name',
					'to_email',
					'subject',
					'body',
					'headers',
					'attachments',
					'provider',
					'status',
					'attempts',
					'max_attempts',
					'error_message',
					'response_data',
					'retry_after',
					'sent_at',
					'created_at',
					'updated_at',
				),
				'repair_callback' => array( $this, 'repair_email_logs_table' ),
			),
			$wpdb->prefix . 'fed_notifications'        => array(
				'label'           => __( 'In-App Notifications', 'frontend-dashboard' ),
				'source'          => 'core',
				'source_label'    => __( 'Core', 'frontend-dashboard' ),
				'group'           => __( 'Notifications', 'frontend-dashboard' ),
				'description'     => __( 'Stores user-facing dashboard alerts, read states, and action links.', 'frontend-dashboard' ),
				'columns'         => array(
					'id',
					'user_id',
					'title',
					'message',
					'type',
					'action_url',
					'is_read',
					'created_at',
				),
				'repair_callback' => array( $this, 'repair_notifications_table' ),
			),
		);

		/**
		 * Filter registered database tables for the Tools Tables Inspector.
		 *
		 * Add-ons can register their custom tables with keys:
		 * label, source, source_label, group, description, columns (array), repair_callback (callable).
		 *
		 * @param array $definitions Associative array keyed by full database table name.
		 */
		$filtered = apply_filters( 'fed_tools_database_tables', $definitions );

		return is_array( $filtered ) ? $filtered : $definitions;
	}

	/**
	 * Inspect all registered and discovered fed* database tables.
	 *
	 * @return array<string, mixed>
	 */
	public function inspect(): array {
		global $wpdb;

		$definitions = $this->get_table_definitions();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$existing_tables = $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $wpdb->prefix . 'fed' ) . '%' ) );
		$existing_tables = is_array( $existing_tables ) ? $existing_tables : array();

		$all_table_names = array_unique( array_merge( array_keys( $definitions ), $existing_tables ) );

		$tables          = array();
		$installed_count = 0;
		$missing_count   = 0;
		$drift_count     = 0;
		$total_rows      = 0;
		$total_bytes     = 0;
		$sources         = array();

		foreach ( $all_table_names as $table_name ) {
			$def          = isset( $definitions[ $table_name ] ) ? $definitions[ $table_name ] : array();
			$exists       = in_array( $table_name, $existing_tables, true );
			$source       = ! empty( $def['source'] ) ? sanitize_key( $def['source'] ) : 'discovered';
			$source_label = ! empty( $def['source_label'] ) ? (string) $def['source_label'] : __( 'Discovered', 'frontend-dashboard' );
			$group        = ! empty( $def['group'] ) ? (string) $def['group'] : __( 'Other', 'frontend-dashboard' );
			$label        = ! empty( $def['label'] ) ? (string) $def['label'] : $table_name;
			$description  = ! empty( $def['description'] ) ? (string) $def['description'] : __( 'Discovered database table with fed prefix.', 'frontend-dashboard' );
			$expected_col = isset( $def['columns'] ) && is_array( $def['columns'] ) ? $def['columns'] : array();
			$can_repair   = ! empty( $def['repair_callback'] ) && is_callable( $def['repair_callback'] );

			$sources[ $source ] = $source_label;

			$rows            = 0;
			$size_bytes      = 0;
			$size_kb         = 0.0;
			$engine          = '';
			$collation       = '';
			$actual_columns  = array();
			$missing_columns = array();
			$status          = 'missing';

			if ( $exists ) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
				$status_row = $wpdb->get_row( $wpdb->prepare( 'SHOW TABLE STATUS LIKE %s', $table_name ) );
				$rows       = isset( $status_row->Rows ) ? (int) $status_row->Rows : 0;
				$data_len   = isset( $status_row->Data_length ) ? (int) $status_row->Data_length : 0;
				$index_len  = isset( $status_row->Index_length ) ? (int) $status_row->Index_length : 0;
				$size_bytes = $data_len + $index_len;
				$size_kb    = round( $size_bytes / 1024, 2 );
				$engine     = isset( $status_row->Engine ) ? (string) $status_row->Engine : '';
				$collation  = isset( $status_row->Collation ) ? (string) $status_row->Collation : '';

				$actual_columns = $this->get_table_columns( $table_name );

				if ( ! empty( $expected_col ) ) {
					foreach ( $expected_col as $col ) {
						if ( ! in_array( $col, $actual_columns, true ) ) {
							$missing_columns[] = $col;
						}
					}
				}

				if ( ! empty( $missing_columns ) ) {
					$status = 'drift';
					++$drift_count;
				} else {
					$status = 'installed';
					++$installed_count;
				}

				$total_rows  += $rows;
				$total_bytes += $size_bytes;
			} else {
				$missing_columns = $expected_col;
				++$missing_count;
			}

			$tables[] = array(
				'name'            => $table_name,
				'label'           => $label,
				'source'          => $source,
				'source_label'    => $source_label,
				'group'           => $group,
				'description'     => $description,
				'exists'          => $exists,
				'status'          => $status,
				'rows'            => $rows,
				'size_bytes'      => $size_bytes,
				'size_kb'         => $size_kb,
				'size_formatted'  => size_format( $size_bytes, 2 ),
				'engine'          => $engine,
				'collation'       => $collation,
				'expected_cols'   => $expected_col,
				'actual_cols'     => $actual_columns,
				'missing_columns' => $missing_columns,
				'can_repair'      => $can_repair,
			);
		}

		return array(
			'tables'  => $tables,
			'sources' => $sources,
			'summary' => array(
				'total'     => count( $tables ),
				'installed' => $installed_count,
				'missing'   => $missing_count,
				'drift'     => $drift_count,
				'rows'      => $total_rows,
				'size_kb'   => round( $total_bytes / 1024, 2 ),
				'size_fmt'  => size_format( $total_bytes, 2 ),
			),
		);
	}

	/**
	 * Fetch live column names for a validated fed* table.
	 *
	 * @param string $table_name Full table name.
	 * @return array<int, string>
	 */
	public function get_table_columns( string $table_name ): array {
		global $wpdb;

		if ( ! $this->is_allowed_table_name( $table_name ) ) {
			return array();
		}

		$safe_table = esc_sql( $table_name );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$cols = $wpdb->get_col( "SHOW COLUMNS FROM `{$safe_table}`", 0 );

		return is_array( $cols ) ? $cols : array();
	}

	/**
	 * Create or repair a single table (or all registered tables when 'all' is passed).
	 *
	 * @param string $table_name Full table name or 'all'.
	 * @return array{success:bool,message:string}
	 */
	public function repair_table( string $table_name ): array {
		$definitions = $this->get_table_definitions();

		if ( 'all' === $table_name ) {
			foreach ( $definitions as $def ) {
				if ( ! empty( $def['repair_callback'] ) && is_callable( $def['repair_callback'] ) ) {
					call_user_func( $def['repair_callback'] );
				}
			}
			if ( function_exists( 'fed_plugin_activation' ) ) {
				fed_plugin_activation();
			}
			if ( function_exists( 'fed_log_activity' ) ) {
				fed_log_activity( 'database', 'Database: Created/Repaired All Tables', 'Executed schema repair across all registered FED database tables.', 'success' );
			}
			return array(
				'success' => true,
				'message' => __( 'All registered database tables verified and repaired successfully.', 'frontend-dashboard' ),
			);
		}

		if ( ! $this->is_allowed_table_name( $table_name ) ) {
			return array(
				'success' => false,
				'message' => __( 'Invalid table name specified.', 'frontend-dashboard' ),
			);
		}

		if ( isset( $definitions[ $table_name ]['repair_callback'] ) && is_callable( $definitions[ $table_name ]['repair_callback'] ) ) {
			call_user_func( $definitions[ $table_name ]['repair_callback'] );
		} else {
			$this->repair_activator_tables();
		}

		if ( function_exists( 'fed_log_activity' ) ) {
			fed_log_activity( 'database', 'Database: Repaired Table Schema', sprintf( 'Executed dbDelta schema repair for table "%s".', $table_name ), 'success' );
		}

		return array(
			'success' => true,
			/* translators: %s: Database table name */
			'message' => sprintf( __( 'Table "%s" created / repaired successfully.', 'frontend-dashboard' ), $table_name ),
		);
	}

	/**
	 * Truncate all rows from a validated fed* table.
	 *
	 * @param string $table_name Full table name.
	 * @return array{success:bool,message:string}
	 */
	public function truncate_table( string $table_name ): array {
		global $wpdb;

		if ( ! $this->is_allowed_table_name( $table_name ) ) {
			return array(
				'success' => false,
				'message' => __( 'Invalid table name specified.', 'frontend-dashboard' ),
			);
		}

		$safe_table = esc_sql( $table_name );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$status = $wpdb->query( "TRUNCATE TABLE `{$safe_table}`" );

		if ( false === $status ) {
			return array(
				'success' => false,
				'message' => __( 'Could not truncate table. Please check database permissions.', 'frontend-dashboard' ),
			);
		}

		if ( function_exists( 'fed_log_activity' ) ) {
			fed_log_activity( 'database', 'Database: Emptied / Truncated Table', sprintf( 'All records from table "%s" were emptied.', $table_name ), 'warning' );
		}

		return array(
			'success' => true,
			/* translators: %s: Table name */
			'message' => sprintf( __( 'Table "%s" was successfully cleared.', 'frontend-dashboard' ), $table_name ),
		);
	}

	/**
	 * Drop a validated fed* table.
	 *
	 * @param string $table_name Full table name.
	 * @return array{success:bool,message:string}
	 */
	public function drop_table( string $table_name ): array {
		global $wpdb;

		if ( ! $this->is_allowed_table_name( $table_name ) ) {
			return array(
				'success' => false,
				'message' => __( 'Invalid table name specified.', 'frontend-dashboard' ),
			);
		}

		$safe_table = esc_sql( $table_name );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.SchemaChange
		$status = $wpdb->query( "DROP TABLE IF EXISTS `{$safe_table}`" );

		if ( false === $status ) {
			return array(
				'success' => false,
				'message' => __( 'Could not drop table. Please verify database permissions.', 'frontend-dashboard' ),
			);
		}

		if ( function_exists( 'fed_log_activity' ) ) {
			fed_log_activity( 'database', 'Database: Dropped Table', sprintf( 'Table "%s" was dropped permanently from MySQL.', $table_name ), 'warning' );
		}

		return array(
			'success' => true,
			/* translators: %s: Table name */
			'message' => sprintf( __( 'Table "%s" was successfully dropped.', 'frontend-dashboard' ), $table_name ),
		);
	}

	/**
	 * Validate that a table name belongs to WordPress prefix + fed*.
	 *
	 * @param string $table_name Table name.
	 * @return bool
	 */
	public function is_allowed_table_name( string $table_name ): bool {
		global $wpdb;

		$sanitized = preg_replace( '/[^a-zA-Z0-9_]/', '', $table_name );
		if ( $sanitized !== $table_name || empty( $sanitized ) ) {
			return false;
		}

		return strpos( $sanitized, $wpdb->prefix . 'fed' ) === 0;
	}

	/**
	 * Repair callback for Activator-managed core tables.
	 */
	public function repair_activator_tables(): void {
		( new Activator() )->migrate_tables();
	}

	/**
	 * Repair callback for fed_activity_log table.
	 */
	public function repair_activity_log_table(): void {
		( new CreateFedLogsTable() )->up();
	}

	/**
	 * Repair callback for fed_email_logs table.
	 */
	public function repair_email_logs_table(): void {
		( new CreateFedEmailLogsTable() )->up();
	}

	/**
	 * Repair callback for fed_notifications table.
	 */
	public function repair_notifications_table(): void {
		( new CreateFedNotificationsTable() )->up();
	}
}
