<?php
/**
 * Insights screen (1.1): which articles readers like, which they find unhelpful and
 * why. Read-only; reads the votes table.
 *
 * Views come from pvc_get_post_views() when a views plugin provides it (Post Views
 * Counter, Shrikant Visitor Tracker); then a "likes per 100 views" column appears.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Insights {

	public const PAGE_SLUG = 'shrikant-article-engagement-insights';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'admin_menu', array( $this, 'menu' ), 20 );
	}

	/**
	 * Add the submenu under Article Engagement.
	 */
	public function menu(): void {
		add_submenu_page(
			Shrikant_Article_Engagement_Admin::PAGE_SLUG,
			__( 'Engagement Insights', 'shrikant-article-engagement' ),
			__( 'Insights', 'shrikant-article-engagement' ),
			'edit_others_posts',
			self::PAGE_SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Render the screen.
	 */
	public function render(): void {
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			return;
		}
		global $wpdb;
		$table   = Shrikant_Article_Engagement_Votes::table();
		$periods = array(
			'7'   => __( 'Last 7 days', 'shrikant-article-engagement' ),
			'30'  => __( 'Last 30 days', 'shrikant-article-engagement' ),
			'90'  => __( 'Last 90 days', 'shrikant-article-engagement' ),
			'all' => __( 'All time', 'shrikant-article-engagement' ),
		);
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$period = isset( $_GET['period'] ) && isset( $periods[ $_GET['period'] ] ) ? sanitize_key( $_GET['period'] ) : '30';
		$since  = 'all' === $period ? '1970-01-01 00:00:00' : gmdate( 'Y-m-d H:i:s', time() - (int) $period * DAY_IN_SECONDS );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$sort = isset( $_GET['sort'] ) && in_array( $_GET['sort'], array( 'up', 'down', 'rate' ), true ) ? sanitize_key( $_GET['sort'] ) : 'up';

		// phpcs:disable WordPress.DB.DirectDatabaseQuery -- a read-only report on the plugin's own table.
		$tot = $wpdb->get_row( $wpdb->prepare( "SELECT SUM(vote = 1) up, SUM(vote = -1) down, COUNT(DISTINCT voter) voters, SUM(source = 'app') app FROM %i WHERE updated_at >= %s", $table, $since ) );
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, SUM(vote = 1) up, SUM(vote = -1) down FROM %i WHERE updated_at >= %s GROUP BY post_id", $table, $since ) );
		$why  = $wpdb->get_results( $wpdb->prepare( "SELECT reason, COUNT(*) n FROM %i WHERE vote = -1 AND updated_at >= %s GROUP BY reason ORDER BY n DESC", $table, $since ) );
		$notes = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, reason, note, source, updated_at FROM %i WHERE vote = -1 AND updated_at >= %s ORDER BY updated_at DESC LIMIT 50", $table, $since ) );
		// phpcs:enable

		$has_views = function_exists( 'pvc_get_post_views' );
		$list      = array();
		foreach ( (array) $rows as $r ) {
			$up    = (int) $r->up;
			$down  = (int) $r->down;
			$views = $has_views ? (int) pvc_get_post_views( (int) $r->post_id ) : 0;
			$list[] = array(
				'id'      => (int) $r->post_id,
				'up'      => $up,
				'down'    => $down,
				'helpful' => ( $up + $down ) ? round( 100 * $up / ( $up + $down ) ) : null,
				'views'   => $views,
				'rate'    => $views ? round( 100 * $up / $views, 1 ) : null,
			);
		}
		usort(
			$list,
			function ( $a, $b ) use ( $sort ) {
				return ( $b[ $sort ] ?? -1 ) <=> ( $a[ $sort ] ?? -1 ) ?: $b['up'] <=> $a['up'];
			}
		);
		$up   = (int) ( $tot->up ?? 0 );
		$down = (int) ( $tot->down ?? 0 );
		$url  = function ( $args ) use ( $period, $sort ) {
			return esc_url( add_query_arg( array_merge( array( 'page' => self::PAGE_SLUG, 'period' => $period, 'sort' => $sort ), $args ), admin_url( 'admin.php' ) ) );
		};
		$helpful_mode = 'helpful' === Shrikant_Article_Engagement_Settings::get( 'vote_style', 'like' );
		?>
		<div class="wrap shrikant-ae-insights">
			<h1><?php esc_html_e( 'Engagement Insights', 'shrikant-article-engagement' ); ?></h1>
			<p>
				<?php foreach ( $periods as $k => $label ) : ?>
					<a class="button<?php echo $k === $period ? ' button-primary' : ''; ?>" href="<?php echo $url( array( 'period' => $k ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</p>

			<div class="shrikant-ae-kpis">
				<div><strong><?php echo esc_html( number_format_i18n( $up ) ); ?></strong><span><?php echo $helpful_mode ? esc_html__( 'Helpful', 'shrikant-article-engagement' ) : esc_html__( 'Likes', 'shrikant-article-engagement' ); ?></span></div>
				<?php if ( $helpful_mode || $down ) : ?>
					<div><strong><?php echo esc_html( number_format_i18n( $down ) ); ?></strong><span><?php esc_html_e( 'Not helpful', 'shrikant-article-engagement' ); ?></span></div>
					<div><strong><?php echo ( $up + $down ) ? esc_html( round( 100 * $up / ( $up + $down ) ) . '%' ) : '—'; ?></strong><span><?php esc_html_e( 'Found it helpful', 'shrikant-article-engagement' ); ?></span></div>
				<?php endif; ?>
				<div><strong><?php echo esc_html( number_format_i18n( (int) ( $tot->voters ?? 0 ) ) ); ?></strong><span><?php esc_html_e( 'Readers who voted', 'shrikant-article-engagement' ); ?></span></div>
				<div><strong><?php echo esc_html( number_format_i18n( (int) ( $tot->app ?? 0 ) ) ); ?></strong><span><?php esc_html_e( 'Votes from apps', 'shrikant-article-engagement' ); ?></span></div>
			</div>

			<h2><?php esc_html_e( 'Articles', 'shrikant-article-engagement' ); ?></h2>
			<?php if ( ! $list ) : ?>
				<p><?php esc_html_e( 'No votes in this period yet.', 'shrikant-article-engagement' ); ?></p>
			<?php else : ?>
				<table class="widefat striped">
					<thead><tr>
						<th scope="col"><?php esc_html_e( 'Article', 'shrikant-article-engagement' ); ?></th>
						<th scope="col"><a href="<?php echo $url( array( 'sort' => 'up' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php echo $helpful_mode ? esc_html__( 'Helpful', 'shrikant-article-engagement' ) : esc_html__( 'Likes', 'shrikant-article-engagement' ); ?></a></th>
						<?php if ( $helpful_mode || $down ) : ?>
							<th scope="col"><a href="<?php echo $url( array( 'sort' => 'down' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php esc_html_e( 'Not helpful', 'shrikant-article-engagement' ); ?></a></th>
							<th scope="col"><?php esc_html_e( '% helpful', 'shrikant-article-engagement' ); ?></th>
						<?php endif; ?>
						<?php if ( $has_views ) : ?>
							<th scope="col"><?php esc_html_e( 'Views (all time)', 'shrikant-article-engagement' ); ?></th>
							<th scope="col"><a href="<?php echo $url( array( 'sort' => 'rate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php esc_html_e( 'Per 100 views', 'shrikant-article-engagement' ); ?></a></th>
						<?php endif; ?>
					</tr></thead>
					<tbody>
					<?php foreach ( array_slice( $list, 0, 100 ) as $r ) : ?>
						<tr>
							<td><a href="<?php echo esc_url( get_permalink( $r['id'] ) ); ?>"><?php echo esc_html( get_the_title( $r['id'] ) ?: '#' . $r['id'] ); ?></a> · <a href="<?php echo esc_url( (string) get_edit_post_link( $r['id'] ) ); ?>"><?php esc_html_e( 'Edit', 'shrikant-article-engagement' ); ?></a></td>
							<td><?php echo esc_html( number_format_i18n( $r['up'] ) ); ?></td>
							<?php if ( $helpful_mode || $down ) : ?>
								<td><?php echo esc_html( number_format_i18n( $r['down'] ) ); ?></td>
								<td><?php echo null === $r['helpful'] ? '—' : esc_html( $r['helpful'] . '%' ); ?></td>
							<?php endif; ?>
							<?php if ( $has_views ) : ?>
								<td><?php echo esc_html( number_format_i18n( $r['views'] ) ); ?></td>
								<td><?php echo null === $r['rate'] ? '—' : esc_html( number_format_i18n( $r['rate'], 1 ) ); ?></td>
							<?php endif; ?>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<?php if ( ! $has_views ) : ?>
					<p class="description"><?php esc_html_e( 'Install a views plugin that provides pvc_get_post_views() (for example Post Views Counter) to see likes per 100 views.', 'shrikant-article-engagement' ); ?></p>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( $helpful_mode || $why ) : ?>
				<h2><?php esc_html_e( 'Why readers said “not helpful”', 'shrikant-article-engagement' ); ?></h2>
				<?php if ( ! $why ) : ?>
					<p><?php esc_html_e( 'Nothing yet.', 'shrikant-article-engagement' ); ?></p>
				<?php else : ?>
					<ul class="shrikant-ae-why-list">
						<?php foreach ( $why as $w ) : ?>
							<li><strong><?php echo esc_html( number_format_i18n( (int) $w->n ) ); ?></strong> — <?php echo '' === $w->reason ? esc_html__( '(no reason picked)', 'shrikant-article-engagement' ) : esc_html( $w->reason ); ?></li>
						<?php endforeach; ?>
					</ul>
					<h3><?php esc_html_e( 'Latest feedback', 'shrikant-article-engagement' ); ?></h3>
					<table class="widefat striped">
						<thead><tr><th scope="col"><?php esc_html_e( 'When', 'shrikant-article-engagement' ); ?></th><th scope="col"><?php esc_html_e( 'Article', 'shrikant-article-engagement' ); ?></th><th scope="col"><?php esc_html_e( 'Reason', 'shrikant-article-engagement' ); ?></th><th scope="col"><?php esc_html_e( 'Note', 'shrikant-article-engagement' ); ?></th></tr></thead>
						<tbody>
						<?php foreach ( $notes as $n ) : ?>
							<tr>
								<td><?php echo esc_html( human_time_diff( strtotime( $n->updated_at . ' UTC' ) ) ); ?></td>
								<td><a href="<?php echo esc_url( get_permalink( (int) $n->post_id ) ); ?>"><?php echo esc_html( get_the_title( (int) $n->post_id ) ); ?></a><?php echo 'app' === $n->source ? ' <span class="description">(app)</span>' : ''; ?></td>
								<td><?php echo esc_html( $n->reason ?: '—' ); ?></td>
								<td><?php echo esc_html( $n->note ?: '—' ); ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<style>
			.shrikant-ae-kpis{display:flex;gap:12px;flex-wrap:wrap;margin:16px 0 8px}
			.shrikant-ae-kpis div{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:12px 16px;min-width:130px}
			.shrikant-ae-kpis strong{display:block;font-size:24px;line-height:1.2}
			.shrikant-ae-kpis span{color:#646970}
			.shrikant-ae-why-list{list-style:disc;padding-left:20px}
		</style>
		<?php
	}
}
