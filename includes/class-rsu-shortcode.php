<?php
/**
 * Shortcode: [rsu_history] — The software update timeline.
 *
 * A card for the newest release, then one line per release grouped by year.
 * Hotfixes are folded into the release they patch ("2 hotfixes") instead of
 * getting rows of their own; per-platform build numbers live on each post.
 *
 * Attributes:
 *   limit  — Max update posts to read (default: all, -1).
 *   order  — "desc" (newest first, default) or "asc". Applies to the years
 *            and to the rows within each year, by public release date.
 *   years  — How many years show before a "Show … and earlier" button
 *            (default 2; 0 shows every year). Without JavaScript every year
 *            shows.
 *
 * @package Rivian_Software_Updates
 */

defined( 'ABSPATH' ) || exit;

class RSU_Shortcode {

	public function __construct() {
		add_shortcode( 'rsu_history', array( $this, 'render' ) );
	}

	/**
	 * Render the [rsu_history] shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output.
	 */
	public function render( $atts ) {
		$atts = shortcode_atts( array(
			'limit' => -1,
			'order' => 'DESC',
			'years' => 2,
		), $atts, 'rsu_history' );

		$ascending = ( 'ASC' === strtoupper( $atts['order'] ) );

		$query = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => intval( $atts['limit'] ),
			'order'          => $ascending ? 'ASC' : 'DESC',
			'orderby'        => 'date',
			'meta_query'     => array(
				array(
					'key'   => '_rsu_is_update',
					'value' => '1',
				),
			),
		) );

		if ( ! $query->have_posts() ) {
			return '<p class="rsu-history__empty">No software updates found.</p>';
		}

		$this->enqueue_css();
		$this->enqueue_js();

		// Every row's place on the timeline is its public release date, falling
		// back to the first-noticed date, then the post date.
		$rows = array();
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id       = get_the_ID();
			$date_noticed  = get_post_meta( $post_id, '_rsu_date_noticed', true );
			$date_released = get_post_meta( $post_id, '_rsu_date_released', true );

			$released = RSU_Dates::timestamp( $date_released );
			$when     = $released ? $released : RSU_Dates::timestamp( $date_noticed );
			if ( ! $when ) {
				$when = (int) get_post_time( 'U', false, $post_id );
			}

			$is_hotfix = (bool) get_post_meta( $post_id, '_rsu_is_hotfix', true );

			$rows[ $post_id ] = array(
				'when'           => $when,
				'post_time'      => (int) get_post_time( 'U', false, $post_id ),
				'version'        => get_the_title(),
				'permalink'      => get_permalink(),
				'released'       => (bool) $released,
				'vehicles'       => RSU_Timeline::vehicles( $post_id ),
				'parent_id'      => $is_hotfix ? (int) get_post_meta( $post_id, '_rsu_parent_release', true ) : 0,
				'excerpt'        => trim( (string) get_post_field( 'post_excerpt', $post_id ) ),
				'fixes'          => array(),
			);
		}
		wp_reset_postdata();

		// Fold each hotfix into the release it patches. A hotfix whose base
		// release is not on the timeline keeps a row of its own.
		$releases = array();
		foreach ( $rows as $post_id => $row ) {
			if ( $row['parent_id'] && isset( $rows[ $row['parent_id'] ] ) ) {
				continue;
			}
			$releases[ $post_id ] = $row;
		}
		foreach ( $rows as $post_id => $row ) {
			if ( $row['parent_id'] && isset( $releases[ $row['parent_id'] ] ) ) {
				$releases[ $row['parent_id'] ]['fixes'][] = $post_id;
			}
		}

		// Ties fall back to post date so same-day releases keep publish order.
		$by_date = static function ( $a, $b ) use ( $ascending ) {
			$cmp = $a['when'] <=> $b['when'];
			if ( 0 === $cmp ) {
				$cmp = $a['post_time'] <=> $b['post_time'];
			}
			return $ascending ? $cmp : -$cmp;
		};
		usort( $releases, $by_date );

		$latest_key = $ascending ? count( $releases ) - 1 : 0;
		$releases[ $latest_key ]['latest'] = true;

		// The latest release's hotfixes get rows of their own, in their own
		// year when one ships in January for a December release.
		$entries = $releases;
		foreach ( $releases[ $latest_key ]['fixes'] as $post_id ) {
			$entries[] = array( 'hotfix_id' => $post_id ) + $rows[ $post_id ];
		}
		usort( $entries, $by_date );

		$grouped = array();
		foreach ( $entries as $entry ) {
			$grouped[ date_i18n( 'Y', $entry['when'] ) ][] = $entry;
		}

		// Years past the first few are folded behind a button by the script.
		$years_shown = max( 0, intval( $atts['years'] ) );
		$year_keys   = array_map( 'strval', array_keys( $grouped ) );
		$older       = ( $years_shown && count( $year_keys ) > $years_shown ) ? array_slice( $year_keys, $years_shown ) : array();
		$uid         = wp_unique_id( 'rsu-history-' );

		ob_start();
		?>
		<div class="rsu-history" id="<?php echo esc_attr( $uid ); ?>">
			<?php foreach ( $grouped as $year => $year_entries ) : ?>
				<?php
				$year     = (string) $year;
				$is_older = in_array( $year, $older, true );
				$head_id  = $uid . '-' . $year;
				$count    = count( array_filter( $year_entries, static function ( $entry ) {
					return empty( $entry['hotfix_id'] );
				} ) );
				?>
				<section class="rsu-history__year<?php echo $is_older ? ' rsu-history__year--older' : ''; ?>" aria-labelledby="<?php echo esc_attr( $head_id ); ?>">
					<div class="rsu-history__year-head">
						<h2 class="rsu-history__year-label" id="<?php echo esc_attr( $head_id ); ?>" tabindex="-1"><?php echo esc_html( $year ); ?></h2>
						<?php if ( $count ) : ?>
							<span class="rsu-history__year-count"><?php echo esc_html( sprintf( '%d release%s', $count, 1 === $count ? '' : 's' ) ); ?></span>
						<?php endif; ?>
					</div>
					<ol class="rsu-tl">
						<?php
						foreach ( $year_entries as $entry ) {
							$this->render_entry( $entry );
						}
						?>
					</ol>
				</section>
			<?php endforeach; ?>

			<?php if ( $older ) : ?>
				<div class="rsu-history__more" hidden>
					<button type="button" class="rsu-history__more-btn" aria-expanded="false"><?php echo esc_html( sprintf( 'Show %s and earlier', $older[0] ) ); ?></button>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Print one entry: a hotfix, the latest release, or an earlier release.
	 *
	 * @param array $entry Row built in render().
	 */
	private function render_entry( $entry ) {
		if ( ! empty( $entry['hotfix_id'] ) ) {
			RSU_Timeline::render_event( RSU_Timeline::hotfix_event( $entry['hotfix_id'] ), 'M j' );
			return;
		}

		$event = array(
			'date'    => gmdate( 'Y-m-d', $entry['when'] ),
			'version' => $entry['version'],
		);

		if ( empty( $entry['latest'] ) ) {
			$fixes = count( $entry['fixes'] );
			$note  = array( $entry['vehicles'], $fixes ? sprintf( '%d hotfix%s', $fixes, 1 === $fixes ? '' : 'es' ) : '' );

			$event['url']   = $entry['permalink'];
			$event['title'] = $entry['released'] ? '' : 'Early access';
			$event['note']  = implode( ' · ', array_filter( $note ) );
			RSU_Timeline::render_event( $event, 'M j' );
			return;
		}

		$event['current'] = true;
		$event['note']    = implode( ' · ', array_filter( array( $entry['released'] ? 'Latest update' : 'Early access', $entry['vehicles'] ) ) );

		$body = '';
		if ( '' !== $entry['excerpt'] ) {
			$body .= '<p class="rsu-history__summary">' . esc_html( wp_trim_words( $entry['excerpt'], 30 ) ) . '</p>';
		}
		$body .= '<a class="rsu-history__latest-btn" href="' . esc_url( $entry['permalink'] ) . '">Read the release notes</a>';

		RSU_Timeline::render_event( $event, 'M j', $body );
	}

	/**
	 * Enqueue the shared frontend stylesheet (with the accent override).
	 */
	private function enqueue_css() {
		RSU_Frontend::enqueue_styles();
	}

	/**
	 * Enqueue the script behind the "Show … and earlier" button.
	 */
	private function enqueue_js() {
		$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		$js_file = RSU_PLUGIN_DIR . 'frontend/js/rsu-history' . $suffix . '.js';
		if ( ! file_exists( $js_file ) ) {
			$suffix = '';
		}

		wp_enqueue_script(
			'rsu-history',
			RSU_PLUGIN_URL . 'frontend/js/rsu-history' . $suffix . '.js',
			array(),
			RSU_VERSION,
			true
		);
	}
}
