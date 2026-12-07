<?php
/**
 * Tools Hub Landing Page Template.
 *
 * Variables provided by ToolsController::render():
 *
 * @var array $tools   Registered tools list.
 * @var array $metrics Summary metrics array.
 *
 * @package Frontend Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$accent_styles = array(
	'indigo'  => array(
		'top_bar'    => 'bg-indigo-600',
		'icon_bg'    => 'bg-indigo-50 border-indigo-200/70 text-indigo-600',
		'badge'      => 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
		'hover_ring' => 'hover:border-indigo-300',
		'cta'        => 'text-indigo-600 group-hover:text-indigo-700',
	),
	'emerald' => array(
		'top_bar'    => 'bg-emerald-600',
		'icon_bg'    => 'bg-emerald-50 border-emerald-200/70 text-emerald-600',
		'badge'      => 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
		'hover_ring' => 'hover:border-emerald-300',
		'cta'        => 'text-emerald-600 group-hover:text-emerald-700',
	),
	'teal'    => array(
		'top_bar'    => 'bg-teal-600',
		'icon_bg'    => 'bg-teal-50 border-teal-200/70 text-teal-600',
		'badge'      => 'bg-teal-50 text-teal-700 border-teal-200/70',
		'hover_ring' => 'hover:border-teal-300',
		'cta'        => 'text-teal-600 group-hover:text-teal-700',
	),
	'amber'   => array(
		'top_bar'    => 'bg-amber-500',
		'icon_bg'    => 'bg-amber-50 border-amber-200/70 text-amber-600',
		'badge'      => 'bg-amber-50 text-amber-700 border-amber-200/70',
		'hover_ring' => 'hover:border-amber-300',
		'cta'        => 'text-amber-600 group-hover:text-amber-700',
	),
	'sky'     => array(
		'top_bar'    => 'bg-sky-600',
		'icon_bg'    => 'bg-sky-50 border-sky-200/70 text-sky-600',
		'badge'      => 'bg-sky-50 text-sky-700 border-sky-200/70',
		'hover_ring' => 'hover:border-sky-300',
		'cta'        => 'text-sky-600 group-hover:text-sky-700',
	),
	'purple'  => array(
		'top_bar'    => 'bg-purple-600',
		'icon_bg'    => 'bg-purple-50 border-purple-200/70 text-purple-600',
		'badge'      => 'bg-purple-50 text-purple-700 border-purple-200/70',
		'hover_ring' => 'hover:border-purple-300',
		'cta'        => 'text-purple-600 group-hover:text-purple-700',
	),
);

$categories = array();
foreach ( $tools as $tool ) {
	if ( ! empty( $tool['category'] ) ) {
		$categories[ $tool['category'] ] = $tool['category'];
	}
}
?>
<div class="bc_fed fed-admin-wrap fed-tools-hub w-full max-w-none px-4 sm:px-8 py-6 sm:py-8 font-sans text-slate-800">
	<!-- Enterprise Master Header -->
	<div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/90 mb-6">
		<div class="flex flex-col xl:flex-row xl:items-center justify-between gap-6">
			<div class="flex items-start sm:items-center gap-4">
				<div class="w-13 h-13 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-xl shadow-md shrink-0" style="width: 52px; height: 52px; background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%) !important; color: #ffffff !important;">
					<i class="fas fa-toolbox" style="color: #ffffff !important;"></i>
				</div>
				<div>
					<div class="flex items-center gap-2.5 flex-wrap">
						<h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight m-0 p-0">
							<?php esc_html_e( 'Tools & Diagnostics Hub', 'frontend-dashboard' ); ?>
						</h1>
						<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
							<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
							<?php esc_html_e( 'System Operational', 'frontend-dashboard' ); ?>
						</span>
						<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
							<?php
							printf(
								/* translators: 1: WordPress version, 2: PHP version */
								esc_html__( 'WP %1$s • PHP %2$s', 'frontend-dashboard' ),
								esc_html( $metrics['wp_version'] ),
								esc_html( $metrics['php_version'] )
							);
							?>
						</span>
					</div>
					<p class="text-xs sm:text-sm text-slate-500 m-0 mt-1.5 font-medium">
						<?php esc_html_e( 'Centralized maintenance suite for environment health, database schema, options store, scheduled crons, logs, and seeding utilities.', 'frontend-dashboard' ); ?>
					</p>
				</div>
			</div>

			<!-- KPI Telemetry Strip -->
			<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 shrink-0">
				<div class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
					<div class="w-8 h-8 rounded-xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center text-xs shrink-0">
						<i class="fas fa-database"></i>
					</div>
					<div>
						<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'DB Tables', 'frontend-dashboard' ); ?></span>
						<span class="text-sm font-extrabold text-slate-900"><?php echo (int) $metrics['tables_installed']; ?> / <?php echo (int) $metrics['tables_total']; ?></span>
					</div>
				</div>
				<div class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
					<div class="w-8 h-8 rounded-xl bg-teal-100/80 text-teal-600 flex items-center justify-center text-xs shrink-0">
						<i class="fas fa-sliders-h"></i>
					</div>
					<div>
						<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Options', 'frontend-dashboard' ); ?></span>
						<span class="text-sm font-extrabold text-slate-900"><?php echo (int) $metrics['options_count']; ?></span>
					</div>
				</div>
				<div class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
					<div class="w-8 h-8 rounded-xl bg-amber-100/80 text-amber-600 flex items-center justify-center text-xs shrink-0">
						<i class="fas fa-clock"></i>
					</div>
					<div>
						<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Crons', 'frontend-dashboard' ); ?></span>
						<span class="text-sm font-extrabold text-slate-900"><?php echo (int) $metrics['cron_count']; ?></span>
					</div>
				</div>
				<div class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
					<div class="w-8 h-8 rounded-xl bg-sky-100/80 text-sky-600 flex items-center justify-center text-xs shrink-0">
						<i class="fas fa-file-alt"></i>
					</div>
					<div>
						<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Log Size', 'frontend-dashboard' ); ?></span>
						<span class="text-sm font-extrabold text-slate-900"><?php echo esc_html( $metrics['log_size'] ); ?></span>
					</div>
				</div>
			</div>
		</div>

		<!-- Filter & Search Bar -->
		<div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
			<div class="flex items-center gap-1.5 flex-wrap" id="fed_tools_category_filters">
				<button type="button" data-category="all" class="fed-hub-cat-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-sm cursor-pointer transition-all border-0" style="background-color: #4f46e5 !important; color: #ffffff !important;">
					<?php esc_html_e( 'All Tools', 'frontend-dashboard' ); ?>
				</button>
				<?php foreach ( $categories as $cat ) : ?>
					<button type="button" data-category="<?php echo esc_attr( strtolower( $cat ) ); ?>" class="fed-hub-cat-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 cursor-pointer transition-all border-0">
						<?php echo esc_html( $cat ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="relative w-full sm:w-72">
				<i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
				<input type="text" id="fed_tools_hub_search"
					placeholder="<?php esc_attr_e( 'Search tools & utilities...', 'frontend-dashboard' ); ?>"
					class="w-full pl-9 pr-3.5 py-2 text-xs font-medium text-slate-800 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 focus:bg-white transition-all" />
			</div>
		</div>
	</div>

	<!-- Balanced Enterprise Card Grid -->
	<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="fed_tools_hub_grid">
		<?php foreach ( $tools as $slug => $tool ) : ?>
			<?php
			$accent_key = isset( $tool['accent'], $accent_styles[ $tool['accent'] ] ) ? $tool['accent'] : 'indigo';
			$style      = $accent_styles[ $accent_key ];
			$tool_url   = add_query_arg(
				array(
					'page' => 'fed_tools',
					'tool' => sanitize_key( $slug ),
				),
				admin_url( 'admin.php' )
			);
			$cat_attr   = ! empty( $tool['category'] ) ? strtolower( $tool['category'] ) : 'general';
			$search_str = strtolower( ( $tool['title'] ?? '' ) . ' ' . ( $tool['description'] ?? '' ) . ' ' . $cat_attr );
			?>
			<a href="<?php echo esc_url( $tool_url ); ?>"
				data-category="<?php echo esc_attr( $cat_attr ); ?>"
				data-search="<?php echo esc_attr( $search_str ); ?>"
				class="fed-hub-tool-card group relative bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-lg hover:-translate-y-0.5 <?php echo esc_attr( $style['hover_ring'] ); ?> transition-all duration-200 flex flex-col justify-between overflow-hidden no-underline text-slate-800">
				<!-- Top Accent Line -->
				<div class="h-1 w-full <?php echo esc_attr( $style['top_bar'] ); ?> opacity-80 group-hover:opacity-100 transition-opacity"></div>

				<div class="p-6 flex-1 flex flex-col justify-between gap-5">
					<div class="space-y-4">
						<div class="flex items-start justify-between gap-3">
							<div class="w-11 h-11 rounded-2xl border flex items-center justify-center text-base shrink-0 shadow-sm <?php echo esc_attr( $style['icon_bg'] ); ?>">
								<i class="<?php echo esc_attr( $tool['icon'] ?? 'fas fa-wrench' ); ?>"></i>
							</div>
							<div class="flex items-center gap-1.5 flex-wrap justify-end">
								<?php if ( ! empty( $tool['category'] ) ) : ?>
									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200/80">
										<?php echo esc_html( $tool['category'] ); ?>
									</span>
								<?php endif; ?>
								<?php if ( ! empty( $tool['badge'] ) ) : ?>
									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?php echo esc_attr( $style['badge'] ); ?>">
										<?php echo esc_html( $tool['badge'] ); ?>
									</span>
								<?php endif; ?>
							</div>
						</div>

						<div>
							<h2 class="text-base font-bold text-slate-900 m-0 group-hover:text-indigo-600 transition-colors">
								<?php echo esc_html( $tool['title'] ?? $slug ); ?>
							</h2>
							<p class="text-xs text-slate-500 leading-relaxed m-0 mt-1.5">
								<?php echo esc_html( $tool['description'] ?? '' ); ?>
							</p>
						</div>

						<?php if ( ! empty( $tool['highlights'] ) && is_array( $tool['highlights'] ) ) : ?>
							<div class="flex items-center gap-1.5 flex-wrap">
								<?php foreach ( $tool['highlights'] as $tag ) : ?>
									<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-50 text-slate-500 border border-slate-200/70">
										<?php echo esc_html( $tag ); ?>
									</span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold <?php echo esc_attr( $style['cta'] ); ?>">
						<span><?php esc_html_e( 'Open Tool', 'frontend-dashboard' ); ?></span>
						<span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-slate-50 group-hover:bg-indigo-50 transition-colors">
							<i class="fas fa-arrow-right text-[11px] transform group-hover:translate-x-0.5 transition-transform"></i>
						</span>
					</div>
				</div>
			</a>
		<?php endforeach; ?>
	</div>

	<div id="fed_tools_hub_empty" class="hidden bg-white rounded-3xl p-10 text-center border border-slate-200/80 mt-6">
		<i class="fas fa-search text-slate-300 text-2xl mb-2"></i>
		<p class="text-sm font-bold text-slate-700 m-0"><?php esc_html_e( 'No matching tools found', 'frontend-dashboard' ); ?></p>
		<p class="text-xs text-slate-400 m-0 mt-1"><?php esc_html_e( 'Try clearing your search filter or selecting All Tools.', 'frontend-dashboard' ); ?></p>
	</div>
</div>

<script>
(function($) {
	$(document).ready(function() {
		var activeCategory = 'all';

		function filterHubCards() {
			var q = ($('#fed_tools_hub_search').val() || '').toLowerCase().trim();
			var visibleCount = 0;

			$('.fed-hub-tool-card').each(function() {
				var $card = $(this);
				var cat = $card.data('category') || '';
				var text = $card.data('search') || '';
				var matchesCat = (activeCategory === 'all' || cat === activeCategory);
				var matchesQuery = (!q || text.indexOf(q) !== -1);

				if (matchesCat && matchesQuery) {
					$card.removeClass('hidden');
					visibleCount++;
				} else {
					$card.addClass('hidden');
				}
			});

			if (visibleCount === 0) {
				$('#fed_tools_hub_empty').removeClass('hidden');
			} else {
				$('#fed_tools_hub_empty').addClass('hidden');
			}
		}

		$('.fed-hub-cat-btn').on('click', function() {
			var $btn = $(this);
			activeCategory = $btn.data('category') || 'all';

			$('.fed-hub-cat-btn')
				.removeClass('bg-indigo-600 text-white shadow-sm font-bold')
				.addClass('bg-slate-100 text-slate-600 font-semibold')
				.attr('style', '');

			$btn
				.removeClass('bg-slate-100 text-slate-600 font-semibold')
				.addClass('bg-indigo-600 text-white shadow-sm font-bold')
				.attr('style', 'background-color: #4f46e5 !important; color: #ffffff !important;');

			filterHubCards();
		});

		$('#fed_tools_hub_search').on('input', filterHubCards);
	});
})(jQuery);
</script>
