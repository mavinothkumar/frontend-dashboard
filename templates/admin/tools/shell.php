<?php
/**
 * Tools Navigation Shell Template.
 *
 * Variables provided by ToolsController::render():
 *
 * @var array  $tools        Registered tools list.
 * @var array  $current_tool Active tool definition.
 * @var string $active_tool  Active tool slug.
 *
 * @package Frontend Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hub_url = add_query_arg( array( 'page' => 'fed_tools' ), admin_url( 'admin.php' ) );
?>
<div class="bc_fed fed-tools-shell w-full max-w-none px-4 sm:px-8 pt-6 pb-2 font-sans text-slate-800">
	<!-- Navigation Shell Bar -->
	<div class="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-slate-200/90 mb-6 space-y-4">
		<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
			<div class="flex items-center gap-3.5 min-w-0">
				<a href="<?php echo esc_url( $hub_url ); ?>"
					class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all no-underline shrink-0">
					<i class="fas fa-arrow-left text-[11px]"></i>
					<span><?php esc_html_e( 'Tools Hub', 'frontend-dashboard' ); ?></span>
				</a>

				<div class="h-6 w-px bg-slate-200 hidden sm:block shrink-0"></div>

				<div class="flex items-center gap-3 min-w-0">
					<div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-sm shadow-sm shrink-0" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%) !important; color: #ffffff !important;">
						<i class="<?php echo esc_attr( $current_tool['icon'] ?? 'fas fa-wrench' ); ?>" style="color: #ffffff !important;"></i>
					</div>
					<div class="min-w-0">
						<div class="flex items-center gap-2 flex-wrap">
							<h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight m-0 p-0 truncate">
								<?php echo esc_html( $current_tool['title'] ?? $active_tool ); ?>
							</h1>
							<?php if ( ! empty( $current_tool['badge'] ) ) : ?>
								<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
									<?php echo esc_html( $current_tool['badge'] ); ?>
								</span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $current_tool['description'] ) ) : ?>
							<p class="text-xs text-slate-500 m-0 mt-0.5 truncate">
								<?php echo esc_html( $current_tool['description'] ); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<!-- Quick Tool Switcher -->
		<div class="flex items-center gap-2 flex-wrap pt-3.5 border-t border-slate-100">
			<?php foreach ( $tools as $slug => $tool ) : ?>
				<?php
				$is_active = ( $slug === $active_tool );
				$item_url  = add_query_arg(
					array(
						'page' => 'fed_tools',
						'tool' => sanitize_key( $slug ),
					),
					admin_url( 'admin.php' )
				);
				$pill_cls  = $is_active
					? 'bg-indigo-600 text-white shadow-sm'
					: 'bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200/80';
				$inline_st = $is_active ? 'background-color: #4f46e5 !important; color: #ffffff !important;' : '';
				?>
				<a href="<?php echo esc_url( $item_url ); ?>"
					class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all no-underline <?php echo esc_attr( $pill_cls ); ?>"
					style="<?php echo esc_attr( $inline_st ); ?>">
					<i class="<?php echo esc_attr( $tool['icon'] ?? 'fas fa-wrench' ); ?> text-[11px]" <?php echo $is_active ? 'style="color: #ffffff !important;"' : ''; ?>></i>
					<span><?php echo esc_html( $tool['title'] ?? $slug ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<?php
if ( ! empty( $current_tool['callback'] ) && is_callable( $current_tool['callback'] ) ) {
	call_user_func( $current_tool['callback'], $current_tool );
}
?>
