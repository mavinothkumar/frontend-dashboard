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
		'icon_bg'    => 'bg-indigo-50 border-indigo-100 text-indigo-600',
		'badge'      => 'bg-indigo-50 text-indigo-700 border-indigo-100',
		'hover_ring' => 'hover:border-indigo-300',
		'cta'        => 'text-indigo-600 group-hover:text-indigo-700',
	),
	'emerald' => array(
		'icon_bg'    => 'bg-emerald-50 border-emerald-100 text-emerald-600',
		'badge'      => 'bg-emerald-50 text-emerald-700 border-emerald-100',
		'hover_ring' => 'hover:border-emerald-300',
		'cta'        => 'text-emerald-600 group-hover:text-emerald-700',
	),
	'amber'   => array(
		'icon_bg'    => 'bg-amber-50 border-amber-100 text-amber-600',
		'badge'      => 'bg-amber-50 text-amber-700 border-amber-100',
		'hover_ring' => 'hover:border-amber-300',
		'cta'        => 'text-amber-600 group-hover:text-amber-700',
	),
	'sky'     => array(
		'icon_bg'    => 'bg-sky-50 border-sky-100 text-sky-600',
		'badge'      => 'bg-sky-50 text-sky-700 border-sky-100',
		'hover_ring' => 'hover:border-sky-300',
		'cta'        => 'text-sky-600 group-hover:text-sky-700',
	),
	'purple'  => array(
		'icon_bg'    => 'bg-purple-50 border-purple-100 text-purple-600',
		'badge'      => 'bg-purple-50 text-purple-700 border-purple-100',
		'hover_ring' => 'hover:border-purple-300',
		'cta'        => 'text-purple-600 group-hover:text-purple-700',
	),
);
?>
<div class="bc_fed fed-admin-wrap fed-tools-hub w-full max-w-none px-4 sm:px-8 py-6 sm:py-8 font-sans text-slate-800">
	<!-- Master Header -->
	<div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xs border border-slate-200/90 mb-7 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
		<div class="flex items-center gap-4">
			<div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-xl shadow-xs shrink-0" style="background-color: #4f46e5 !important; color: #ffffff !important;">
				<i class="fas fa-toolbox" style="color: #ffffff !important;"></i>
			</div>
			<div>
				<div class="flex items-center gap-2.5 flex-wrap">
					<h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight m-0 p-0">
						<?php esc_html_e( 'Tools & Diagnostics Hub', 'frontend-dashboard' ); ?>
					</h1>
					<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
						<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
						<?php esc_html_e( 'System Operational', 'frontend-dashboard' ); ?>
					</span>
				</div>
				<p class="text-xs text-slate-500 m-0 mt-1 font-medium">
					<?php esc_html_e( 'Centralized maintenance suite for environment health, database schema, scheduled crons, logs, and seeding utilities.', 'frontend-dashboard' ); ?>
				</p>
			</div>
		</div>

		<!-- Telemetry Quick Pills -->
		<div class="flex items-center gap-2.5 flex-wrap shrink-0">
			<div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200/80 text-center min-w-[84px]">
				<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'DB Tables', 'frontend-dashboard' ); ?></span>
				<span class="text-xs font-extrabold text-slate-800"><?php echo (int) $metrics['tables_installed']; ?> / <?php echo (int) $metrics['tables_total']; ?></span>
			</div>
			<div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200/80 text-center min-w-[84px]">
				<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Options', 'frontend-dashboard' ); ?></span>
				<span class="text-xs font-extrabold text-slate-800"><?php echo (int) $metrics['options_count']; ?></span>
			</div>
			<div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200/80 text-center min-w-[84px]">
				<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Crons', 'frontend-dashboard' ); ?></span>
				<span class="text-xs font-extrabold text-slate-800"><?php echo (int) $metrics['cron_count']; ?></span>
			</div>
			<div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200/80 text-center min-w-[84px]">
				<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400"><?php esc_html_e( 'Log Size', 'frontend-dashboard' ); ?></span>
				<span class="text-xs font-extrabold text-slate-800"><?php echo esc_html( $metrics['log_size'] ); ?></span>
			</div>
		</div>
	</div>

	<!-- Tools Card Grid -->
	<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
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
			?>
			<a href="<?php echo esc_url( $tool_url ); ?>"
				class="group bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs hover:shadow-md <?php echo esc_attr( $style['hover_ring'] ); ?> transition-all duration-200 flex flex-col justify-between gap-5 no-underline text-slate-800">
				<div class="space-y-4">
					<div class="flex items-start justify-between gap-3">
						<div class="w-11 h-11 rounded-2xl border flex items-center justify-center text-base shrink-0 shadow-2xs <?php echo esc_attr( $style['icon_bg'] ); ?>">
							<i class="<?php echo esc_attr( $tool['icon'] ?? 'fas fa-wrench' ); ?>"></i>
						</div>
						<div class="flex items-center gap-1.5 flex-wrap justify-end">
							<?php if ( ! empty( $tool['category'] ) ) : ?>
								<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200/70">
									<?php echo esc_html( $tool['category'] ); ?>
								</span>
							<?php endif; ?>
							<?php if ( ! empty( $tool['badge'] ) ) : ?>
								<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border <?php echo esc_attr( $style['badge'] ); ?>">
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
				</div>

				<div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold <?php echo esc_attr( $style['cta'] ); ?>">
					<span><?php esc_html_e( 'Open Tool', 'frontend-dashboard' ); ?></span>
					<i class="fas fa-arrow-right text-[11px] transform group-hover:translate-x-1 transition-transform"></i>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</div>
