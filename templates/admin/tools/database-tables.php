<?php
/**
 * Database Tools — Tables Inspector Template.
 *
 * Variables provided by ToolsController::render_database_tables():
 *
 * @var array $inspection Result of DatabaseInspector::inspect().
 *
 * @package Frontend Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tables      = isset( $inspection['tables'] ) ? $inspection['tables'] : array();
$sources     = isset( $inspection['sources'] ) ? $inspection['sources'] : array();
$summary     = isset( $inspection['summary'] ) ? $inspection['summary'] : array();
$options_url = add_query_arg(
	array(
		'page' => 'fed_tools',
		'tool' => 'plugin_options',
	),
	admin_url( 'admin.php' )
);
?>
<div class="bc_fed fed-admin-wrap w-full max-w-none px-4 sm:px-8 pb-8 pt-0 font-sans text-slate-800"
	data-nonce="<?php echo esc_attr( wp_create_nonce( 'fed_nonce' ) ); ?>"
	data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">

	<!-- Toast Notification -->
	<div id="fed_db_toast" class="fixed bottom-6 right-6 transform translate-y-16 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-3 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-slate-700" style="z-index: 99999999 !important;">
		<span id="fed_db_toast_icon" class="text-emerald-400 text-base"><i class="fas fa-check-circle"></i></span>
		<span id="fed_db_toast_msg" class="text-xs font-semibold tracking-wide">Operation completed.</span>
	</div>

	<!-- Global Blocking Loader -->
	<div id="fed_db_loader" class="hidden fixed inset-0 items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="z-index: 9999999 !important;">
		<div class="bg-white rounded-3xl p-7 shadow-2xl border border-slate-100 flex flex-col items-center gap-3 max-w-xs w-full text-center">
			<div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
				<i class="fas fa-spinner fa-spin"></i>
			</div>
			<h4 id="fed_db_loader_title" class="text-sm font-bold text-slate-900 m-0"><?php esc_html_e( 'Processing...', 'frontend-dashboard' ); ?></h4>
			<p id="fed_db_loader_desc" class="text-xs text-slate-500 m-0"><?php esc_html_e( 'Please wait while database operation completes.', 'frontend-dashboard' ); ?></p>
		</div>
	</div>

	<!-- Database Sub-Tabs Bar -->
	<div class="bg-white rounded-2xl p-1.5 shadow-sm border border-slate-200/80 mb-6 flex flex-wrap items-center justify-between gap-3">
		<div class="flex flex-wrap items-center gap-1.5">
			<span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
				<i class="fas fa-table text-xs"></i>
				<span><?php esc_html_e( 'Tables Inspector', 'frontend-dashboard' ); ?></span>
			</span>
			<a href="<?php echo esc_url( $options_url ); ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-all no-underline">
				<i class="fas fa-sliders-h text-xs"></i>
				<span><?php esc_html_e( 'Options Store', 'frontend-dashboard' ); ?></span>
			</a>
		</div>

		<div class="flex items-center gap-2 pr-1">
			<button type="button" id="fed_db_repair_all_btn" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm transition-all cursor-pointer border-0" style="background-color: #4f46e5 !important; color: #ffffff !important;">
				<i class="fas fa-wrench text-[11px]" style="color: #ffffff !important;"></i>
				<span style="color: #ffffff !important;"><?php esc_html_e( 'Create / Repair All', 'frontend-dashboard' ); ?></span>
			</button>
			<button type="button" id="fed_db_optimize_all_btn" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all cursor-pointer border border-slate-200/80">
				<i class="fas fa-bolt text-[11px] text-amber-500"></i>
				<span><?php esc_html_e( 'Optimize Tables', 'frontend-dashboard' ); ?></span>
			</button>
		</div>
	</div>

	<!-- Summary KPI Row -->
	<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
		<div class="bg-white rounded-2xl p-4 border border-slate-200/90 shadow-sm">
			<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Total Tables', 'frontend-dashboard' ); ?></span>
			<span class="text-lg font-extrabold text-slate-900 mt-1 block"><?php echo (int) ( $summary['total'] ?? 0 ); ?></span>
		</div>
		<div class="bg-white rounded-2xl p-4 border border-emerald-200/80 shadow-sm">
			<span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-600"><?php esc_html_e( 'Installed', 'frontend-dashboard' ); ?></span>
			<span class="text-lg font-extrabold text-emerald-700 mt-1 block"><?php echo (int) ( $summary['installed'] ?? 0 ); ?></span>
		</div>
		<div class="bg-white rounded-2xl p-4 border border-rose-200/80 shadow-sm">
			<span class="block text-[10px] font-bold uppercase tracking-wider text-rose-600"><?php esc_html_e( 'Missing', 'frontend-dashboard' ); ?></span>
			<span class="text-lg font-extrabold text-rose-700 mt-1 block"><?php echo (int) ( $summary['missing'] ?? 0 ); ?></span>
		</div>
		<div class="bg-white rounded-2xl p-4 border border-amber-200/80 shadow-sm">
			<span class="block text-[10px] font-bold uppercase tracking-wider text-amber-600"><?php esc_html_e( 'Schema Drift', 'frontend-dashboard' ); ?></span>
			<span class="text-lg font-extrabold text-amber-700 mt-1 block"><?php echo (int) ( $summary['drift'] ?? 0 ); ?></span>
		</div>
		<div class="bg-white rounded-2xl p-4 border border-slate-200/90 shadow-sm">
			<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Total Rows', 'frontend-dashboard' ); ?></span>
			<span class="text-lg font-extrabold text-slate-900 mt-1 block"><?php echo esc_html( number_format_i18n( (int) ( $summary['rows'] ?? 0 ) ) ); ?></span>
		</div>
		<div class="bg-white rounded-2xl p-4 border border-slate-200/90 shadow-sm">
			<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Total Size', 'frontend-dashboard' ); ?></span>
			<span class="text-lg font-extrabold text-slate-900 mt-1 block"><?php echo esc_html( number_format( (float) ( $summary['size_kb'] ?? 0 ), 2 ) ); ?> KB</span>
		</div>
	</div>

	<!-- Filter & Search Card + Table -->
	<div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
		<div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
			<div class="flex flex-wrap items-center gap-2">
				<!-- Status Filter Pills -->
				<button type="button" data-status="all" class="fed-db-status-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white cursor-pointer border-0 transition-all" style="background-color: #4f46e5 !important; color: #ffffff !important;">
					<?php esc_html_e( 'All', 'frontend-dashboard' ); ?>
				</button>
				<button type="button" data-status="installed" class="fed-db-status-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-pointer border-0 transition-all">
					<?php esc_html_e( 'Installed', 'frontend-dashboard' ); ?>
				</button>
				<button type="button" data-status="missing" class="fed-db-status-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-pointer border-0 transition-all">
					<?php esc_html_e( 'Missing', 'frontend-dashboard' ); ?>
				</button>
				<button type="button" data-status="drift" class="fed-db-status-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-pointer border-0 transition-all">
					<?php esc_html_e( 'Schema Drift', 'frontend-dashboard' ); ?>
				</button>

				<select id="fed_db_source_filter" class="ml-1 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 border border-slate-200 text-slate-700 outline-none focus:border-indigo-500">
					<option value="all"><?php esc_html_e( 'All Sources', 'frontend-dashboard' ); ?></option>
					<?php foreach ( $sources as $src_key => $src_label ) : ?>
						<option value="<?php echo esc_attr( $src_key ); ?>"><?php echo esc_html( $src_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="relative w-full lg:w-72">
				<i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
				<input type="text" id="fed_db_search_input"
					placeholder="<?php esc_attr_e( 'Search table name, group, or description...', 'frontend-dashboard' ); ?>"
					class="w-full pl-9 pr-3.5 py-2 text-xs font-medium text-slate-800 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 focus:bg-white transition-all" />
			</div>
		</div>

		<div class="overflow-x-auto">
			<table class="w-full text-left border-collapse">
				<thead>
					<tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
						<th class="py-3.5 px-5"><?php esc_html_e( 'Table & Group', 'frontend-dashboard' ); ?></th>
						<th class="py-3.5 px-4"><?php esc_html_e( 'Source', 'frontend-dashboard' ); ?></th>
						<th class="py-3.5 px-4"><?php esc_html_e( 'Description', 'frontend-dashboard' ); ?></th>
						<th class="py-3.5 px-4"><?php esc_html_e( 'Status', 'frontend-dashboard' ); ?></th>
						<th class="py-3.5 px-4 text-right"><?php esc_html_e( 'Rows', 'frontend-dashboard' ); ?></th>
						<th class="py-3.5 px-4 text-right"><?php esc_html_e( 'Size (KB)', 'frontend-dashboard' ); ?></th>
						<th class="py-3.5 px-5 text-right"><?php esc_html_e( 'Actions', 'frontend-dashboard' ); ?></th>
					</tr>
				</thead>
				<tbody class="divide-y divide-slate-100 text-xs" id="fed_db_tables_tbody">
					<?php foreach ( $tables as $t ) : ?>
						<?php
						$search_blob = strtolower( $t['name'] . ' ' . $t['label'] . ' ' . $t['group'] . ' ' . $t['description'] . ' ' . $t['source_label'] );
						$status      = $t['status'];
						?>
						<tr class="fed-db-table-row hover:bg-slate-50/70 transition-colors"
							data-status="<?php echo esc_attr( $status ); ?>"
							data-source="<?php echo esc_attr( $t['source'] ); ?>"
							data-search="<?php echo esc_attr( $search_blob ); ?>">
							<td class="py-4 px-5 align-top">
								<div class="font-bold text-slate-900"><?php echo esc_html( $t['label'] ); ?></div>
								<div class="font-mono text-[11px] text-indigo-600 mt-0.5"><?php echo esc_html( $t['name'] ); ?></div>
								<div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
									<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/70">
										<?php echo esc_html( $t['group'] ); ?>
									</span>
									<?php if ( ! empty( $t['engine'] ) ) : ?>
										<span class="text-[10px] text-slate-400 font-mono"><?php echo esc_html( $t['engine'] ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td class="py-4 px-4 align-top whitespace-nowrap">
								<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold <?php echo 'core' === $t['source'] ? 'bg-indigo-50 text-indigo-700 border border-indigo-200/70' : 'bg-purple-50 text-purple-700 border border-purple-200/70'; ?>">
									<?php echo esc_html( $t['source_label'] ); ?>
								</span>
							</td>
							<td class="py-4 px-4 align-top text-slate-500 max-w-xs leading-relaxed">
								<?php echo esc_html( $t['description'] ); ?>
							</td>
							<td class="py-4 px-4 align-top">
								<?php if ( 'installed' === $status ) : ?>
									<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
										<i class="fas fa-check-circle text-[10px]"></i>
										<?php esc_html_e( 'Installed', 'frontend-dashboard' ); ?>
									</span>
								<?php elseif ( 'drift' === $status ) : ?>
									<div class="space-y-1.5">
										<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
											<i class="fas fa-exclamation-triangle text-[10px]"></i>
											<?php esc_html_e( 'Schema Drift', 'frontend-dashboard' ); ?>
										</span>
										<?php if ( ! empty( $t['missing_columns'] ) ) : ?>
											<div class="text-[10px] text-amber-800 bg-amber-50/70 border border-amber-200/60 rounded-lg px-2 py-1 font-mono">
												<?php
												printf(
													/* translators: %s: Comma-separated missing column names */
													esc_html__( 'Missing: %s', 'frontend-dashboard' ),
													esc_html( implode( ', ', $t['missing_columns'] ) )
												);
												?>
											</div>
										<?php endif; ?>
									</div>
								<?php else : ?>
									<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80">
										<i class="fas fa-times-circle text-[10px]"></i>
										<?php esc_html_e( 'Missing', 'frontend-dashboard' ); ?>
									</span>
								<?php endif; ?>
							</td>
							<td class="py-4 px-4 align-top text-right font-mono font-bold text-slate-800 whitespace-nowrap">
								<?php echo esc_html( number_format_i18n( (int) $t['rows'] ) ); ?>
							</td>
							<td class="py-4 px-4 align-top text-right font-mono font-bold text-slate-800 whitespace-nowrap">
								<?php echo esc_html( number_format( (float) $t['size_kb'], 2 ) ); ?> KB
							</td>
							<td class="py-4 px-5 align-top text-right whitespace-nowrap">
								<div class="inline-flex items-center gap-1.5">
									<button type="button"
										class="fed-db-repair-btn inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer border <?php echo ( 'installed' === $status ) ? 'bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-700 border-slate-200' : 'bg-indigo-600 hover:bg-indigo-700 text-white border-indigo-600'; ?>"
										data-table="<?php echo esc_attr( $t['name'] ); ?>"
										title="<?php esc_attr_e( 'Create or repair table schema via dbDelta', 'frontend-dashboard' ); ?>">
										<i class="fas fa-wrench text-[10px]"></i>
										<span><?php echo ( 'missing' === $status ) ? esc_html__( 'Create', 'frontend-dashboard' ) : esc_html__( 'Repair', 'frontend-dashboard' ); ?></span>
									</button>

									<?php if ( $t['exists'] ) : ?>
										<button type="button"
											class="fed-db-truncate-btn inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 transition-all cursor-pointer"
											data-table="<?php echo esc_attr( $t['name'] ); ?>"
											title="<?php esc_attr_e( 'Clear all rows (TRUNCATE TABLE)', 'frontend-dashboard' ); ?>">
											<i class="fas fa-eraser text-[10px]"></i>
											<span><?php esc_html_e( 'Clear', 'frontend-dashboard' ); ?></span>
										</button>
										<button type="button"
											class="fed-db-drop-btn inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 transition-all cursor-pointer"
											data-table="<?php echo esc_attr( $t['name'] ); ?>"
											title="<?php esc_attr_e( 'Drop table permanently', 'frontend-dashboard' ); ?>">
											<i class="fas fa-trash-alt text-[10px]"></i>
											<span><?php esc_html_e( 'Drop', 'frontend-dashboard' ); ?></span>
										</button>
									<?php endif; ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div id="fed_db_empty_state" class="hidden p-10 text-center">
			<i class="fas fa-database text-slate-300 text-2xl mb-2"></i>
			<p class="text-sm font-bold text-slate-700 m-0"><?php esc_html_e( 'No matching database tables found', 'frontend-dashboard' ); ?></p>
		</div>
	</div>

	<!-- Confirmation Modal -->
	<div id="fed_db_confirm_modal" class="hidden fixed inset-0 items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="z-index: 999999 !important;">
		<div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
			<div class="flex items-start gap-3.5">
				<div id="fed_db_modal_icon_wrap" class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base shrink-0">
					<i id="fed_db_modal_icon" class="fas fa-wrench"></i>
				</div>
				<div>
					<h3 id="fed_db_modal_title" class="text-base font-bold text-slate-900 m-0"></h3>
					<p id="fed_db_modal_desc" class="text-xs text-slate-500 m-0 mt-1.5 leading-relaxed"></p>
				</div>
			</div>
			<div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
				<button type="button" id="fed_db_modal_cancel" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer border-0">
					<?php esc_html_e( 'Cancel', 'frontend-dashboard' ); ?>
				</button>
				<button type="button" id="fed_db_modal_confirm" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold cursor-pointer border-0" style="background-color: #4f46e5 !important; color: #ffffff !important;">
					<?php esc_html_e( 'Confirm', 'frontend-dashboard' ); ?>
				</button>
			</div>
		</div>
	</div>
</div>

<script>
(function($) {
	$(document).ready(function() {
		var $wrap = $('.fed-admin-wrap');
		var nonce = $wrap.data('nonce');
		var ajaxUrl = $wrap.data('ajax-url');
		var activeStatus = 'all';
		var pendingAction = null;

		function showDbLoader(title, desc) {
			$('#fed_db_loader_title').text(title || 'Processing...');
			$('#fed_db_loader_desc').text(desc || 'Please wait...');
			$('#fed_db_loader').removeClass('hidden').css('display', 'flex');
		}

		function hideDbLoader() {
			$('#fed_db_loader').addClass('hidden').css('display', 'none');
		}

		function showDbToast(msg, isError) {
			var $toast = $('#fed_db_toast');
			$('#fed_db_toast_msg').text(msg);
			if (isError) {
				$('#fed_db_toast_icon').html('<i class="fas fa-exclamation-circle text-rose-400"></i>');
			} else {
				$('#fed_db_toast_icon').html('<i class="fas fa-check-circle text-emerald-400"></i>');
			}
			$toast.removeClass('translate-y-16 opacity-0 pointer-events-none').addClass('translate-y-0 opacity-100');
			setTimeout(function() {
				$toast.removeClass('translate-y-0 opacity-100').addClass('translate-y-16 opacity-0 pointer-events-none');
			}, 3500);
		}

		function filterTableRows() {
			var q = ($('#fed_db_search_input').val() || '').toLowerCase().trim();
			var src = $('#fed_db_source_filter').val() || 'all';
			var visible = 0;

			$('.fed-db-table-row').each(function() {
				var $row = $(this);
				var rStatus = $row.data('status') || '';
				var rSource = $row.data('source') || '';
				var rSearch = $row.data('search') || '';
				var matchStatus = (activeStatus === 'all' || rStatus === activeStatus);
				var matchSource = (src === 'all' || rSource === src);
				var matchQuery = (!q || rSearch.indexOf(q) !== -1);

				if (matchStatus && matchSource && matchQuery) {
					$row.removeClass('hidden');
					visible++;
				} else {
					$row.addClass('hidden');
				}
			});

			if (visible === 0) {
				$('#fed_db_empty_state').removeClass('hidden');
			} else {
				$('#fed_db_empty_state').addClass('hidden');
			}
		}

		$('.fed-db-status-btn').on('click', function() {
			var $btn = $(this);
			activeStatus = $btn.data('status') || 'all';
			$('.fed-db-status-btn')
				.removeClass('bg-indigo-600 text-white font-bold')
				.addClass('bg-slate-100 text-slate-600 font-semibold')
				.attr('style', '');
			$btn
				.removeClass('bg-slate-100 text-slate-600 font-semibold')
				.addClass('bg-indigo-600 text-white font-bold')
				.attr('style', 'background-color: #4f46e5 !important; color: #ffffff !important;');
			filterTableRows();
		});

		$('#fed_db_source_filter').on('change', filterTableRows);
		$('#fed_db_search_input').on('input', filterTableRows);

		function openConfirmModal(opts) {
			pendingAction = opts;
			$('#fed_db_modal_title').text(opts.title);
			$('#fed_db_modal_desc').text(opts.desc);
			$('#fed_db_modal_confirm').text(opts.confirmText || 'Confirm').attr('style', opts.danger ? 'background-color: #e11d48 !important; color: #ffffff !important;' : 'background-color: #4f46e5 !important; color: #ffffff !important;');
			$('#fed_db_modal_icon').attr('class', opts.icon || 'fas fa-wrench');
			$('#fed_db_modal_icon_wrap').attr('class', opts.danger ? 'w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-base shrink-0' : 'w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base shrink-0');
			$('#fed_db_confirm_modal').removeClass('hidden').css('display', 'flex');
		}

		function closeConfirmModal() {
			pendingAction = null;
			$('#fed_db_confirm_modal').addClass('hidden').css('display', 'none');
		}

		$('#fed_db_modal_cancel').on('click', closeConfirmModal);

		$(document).on('click', '.fed-db-repair-btn', function() {
			var table = $(this).data('table');
			openConfirmModal({
				title: 'Create / Repair Table Schema',
				desc: 'Run dbDelta schema verification and repair on "' + table + '"? Existing rows will be preserved.',
				confirmText: 'Repair Schema',
				icon: 'fas fa-wrench',
				danger: false,
				ajaxAction: 'fed_tools_repair_table',
				tableName: table,
				loaderTitle: 'Repairing Schema...',
				loaderDesc: 'Running dbDelta on ' + table
			});
		});

		$('#fed_db_repair_all_btn').on('click', function() {
			openConfirmModal({
				title: 'Create / Repair All Tables',
				desc: 'Verify and repair all registered Core and Add-on database tables via dbDelta? Existing data will be preserved.',
				confirmText: 'Repair All',
				icon: 'fas fa-wrench',
				danger: false,
				ajaxAction: 'fed_tools_repair_table',
				tableName: 'all',
				loaderTitle: 'Repairing All Schemas...',
				loaderDesc: 'Running dbDelta across all registered tables...'
			});
		});

		$('#fed_db_optimize_all_btn').on('click', function() {
			openConfirmModal({
				title: 'Optimize & Repair All Tables',
				desc: 'Run MySQL OPTIMIZE TABLE and REPAIR TABLE across all fed* tables?',
				confirmText: 'Optimize Now',
				icon: 'fas fa-bolt',
				danger: false,
				ajaxAction: 'fed_status_optimize_tables',
				tableName: '',
				loaderTitle: 'Optimizing Tables...',
				loaderDesc: 'Running OPTIMIZE & REPAIR across plugin tables...'
			});
		});

		$(document).on('click', '.fed-db-truncate-btn', function() {
			var table = $(this).data('table');
			openConfirmModal({
				title: 'Clear All Table Data?',
				desc: 'This will permanently delete all rows from "' + table + '" (TRUNCATE TABLE). Table structure will be kept. This cannot be undone.',
				confirmText: 'Clear Data',
				icon: 'fas fa-eraser',
				danger: true,
				ajaxAction: 'fed_tools_truncate_table',
				tableName: table,
				loaderTitle: 'Clearing Table...',
				loaderDesc: 'Truncating ' + table
			});
		});

		$(document).on('click', '.fed-db-drop-btn', function() {
			var table = $(this).data('table');
			openConfirmModal({
				title: 'Drop Table Permanently?',
				desc: 'This will permanently remove "' + table + '" and all its data from MySQL (DROP TABLE). You can recreate the empty schema later.',
				confirmText: 'Drop Table',
				icon: 'fas fa-trash-alt',
				danger: true,
				ajaxAction: 'fed_tools_drop_table',
				tableName: table,
				loaderTitle: 'Dropping Table...',
				loaderDesc: 'Dropping ' + table
			});
		});

		$('#fed_db_modal_confirm').on('click', function() {
			if (!pendingAction) return;
			var act = pendingAction;
			closeConfirmModal();
			showDbLoader(act.loaderTitle, act.loaderDesc);

			$.ajax({
				type: 'POST',
				url: ajaxUrl,
				data: {
					action: act.ajaxAction,
					table_name: act.tableName,
					fed_nonce: nonce
				},
				success: function(res) {
					hideDbLoader();
					if (res && res.success) {
						showDbToast((res.data && res.data.message) ? res.data.message : 'Operation completed.', false);
						setTimeout(function() {
							window.location.reload();
						}, 700);
					} else {
						showDbToast((res && res.data && res.data.message) ? res.data.message : 'Operation failed.', true);
					}
				},
				error: function() {
					hideDbLoader();
					showDbToast('Server error while executing database operation.', true);
				}
			});
		});
	});
})(jQuery);
</script>
