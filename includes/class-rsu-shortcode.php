<?php
/**
 * Shortcode: [rsu_history] — The software updates page.
 *
 * A card with the current update and the next one, then the timeline: one
 * line per release grouped by year.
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
 *   guess  — "no" leaves out our guess at the next version (default "yes").
 *
 * Text between [rsu_history] and [/rsu_history] shows under "Next update"
 * until a next version is known. Links are kept.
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
	 * @param array  $atts    Shortcode attributes.
	 * @param string $content What Rivian has confirmed for later, or empty.
	 * @return string HTML output.
	 */
	public function render( $atts, $content = '' ) {
		$atts = shortcode_atts( array(
			'limit' => -1,
			'order' => 'DESC',
			'years' => 2,
			'guess' => 'yes',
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
				'id'             => $post_id,
				'post_time'      => (int) get_post_time( 'U', false, $post_id ),
				'version'        => get_the_title(),
				'permalink'      => get_permalink(),
				'released'       => (bool) $released,
				'noticed'        => (bool) RSU_Dates::timestamp( $date_noticed ),
				'platforms'      => RSU_Platforms::get_active( $post_id ),
				'vehicles'       => RSU_Timeline::vehicles( $post_id ),
				'seen'           => $date_noticed ? RSU_Dates::timestamp( $date_noticed ) : $when,
				'is_hotfix'      => $is_hotfix,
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

		// The current update is the newest public one. Anything after it is what's
		// next, and waits in the card until its public release.
		$newest_first = $ascending ? array_reverse( $releases ) : $releases;
		$public       = array_values( array_filter( $newest_first, static function ( $release ) {
			return $release['released'];
		} ) );
		$current      = $public ? $public[0] : $newest_first[0];
		$upcoming     = array();
		foreach ( $newest_first as $release ) {
			if ( $release['id'] === $current['id'] ) {
				break;
			}
			$upcoming[] = $release;
		}
		$waiting  = array_column( $upcoming, 'id' );
		$releases = array_values( array_filter( $releases, static function ( $release ) use ( $waiting ) {
			return ! in_array( $release['id'], $waiting, true );
		} ) );
		foreach ( $releases as $key => $release ) {
			$releases[ $key ]['current'] = $release['id'] === $current['id'];
		}

		// A vehicle the current update leaves out is on an older one.
		$also    = array();
		$covered = $current['platforms'];
		foreach ( $public as $release ) {
			if ( array_diff( $release['platforms'], $covered ) ) {
				$also[]  = $release['id'];
				$covered = array_merge( $covered, $release['platforms'] );
			}
		}

		// Newest hotfix first in the card.
		usort( $current['fixes'], static function ( $a, $b ) use ( $rows ) {
			return $rows[ $b ]['when'] <=> $rows[ $a ]['when'];
		} );
		$rows[ $current['id'] ] = $current;
		$note                   = trim( wp_kses( (string) $content, array( 'a' => array( 'href' => true ) ) ) );

		// With nothing in early access, guess what comes next.
		$guess = null;
		if ( ! $upcoming && 'no' !== $atts['guess'] ) {
			$mains = array_filter( $rows, static function ( $row ) {
				return ! $row['is_hotfix'];
			} );
			$guess = RSU_Forecast::next( array_column( $mains, 'seen', 'version' ) );
			if ( $guess ) {
				RSU_Forecast::plan_end( $guess['ends'] );
			}
		}

		// The current release's hotfixes get rows of their own, in their own
		// year when one ships in January for a December release.
		$entries = $releases;
		foreach ( $current['fixes'] as $post_id ) {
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
			<?php $this->render_card( $rows, $current['id'], $also, $upcoming, $guess, $note ); ?>
			<h2 class="rsu-history__title">All updates</h2>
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
						<h3 class="rsu-history__year-label" id="<?php echo esc_attr( $head_id ); ?>" tabindex="-1"><?php echo esc_html( $year ); ?></h3>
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
	 * Print the card above the timeline: the current update, and what's next.
	 *
	 * @param array   $rows     Every update, keyed by post ID.
	 * @param int     $current  Post ID of the newest public release.
	 * @param int[]   $also     Post IDs of the newest release for vehicles the
	 *                          current one leaves out.
	 * @param array[] $upcoming Releases not public yet.
	 * @param array|null $guess Our guess, from RSU_Forecast::next().
	 * @param string  $note     Shown while no next version is known. Escaped.
	 */
	private function render_card( $rows, $current, $also, $upcoming, $guess, $note ) {
		$row = $rows[ $current ];
		?>
		<div class="rsu-now">
			<section class="rsu-now__current">
				<h2 class="rsu-now__label">Current update</h2>
				<p class="rsu-now__version"><?php echo esc_html( $row['version'] ); ?></p>
				<p class="rsu-now__meta"><?php echo '' !== $row['vehicles'] ? esc_html( $row['vehicles'] ) . ' · ' : ''; ?><?php self::render_time( $row['when'] ); ?></p>
				<?php if ( '' !== $row['excerpt'] ) : ?>
					<p class="rsu-now__summary"><?php echo esc_html( wp_trim_words( $row['excerpt'], 30 ) ); ?></p>
				<?php endif; ?>
				<a class="rsu-now__btn" href="<?php echo esc_url( $row['permalink'] ); ?>">Read the release notes</a>
				<?php
				foreach ( $row['fixes'] as $post_id ) {
					self::render_also( $rows[ $post_id ]['released'] ? 'Hotfix' : 'Early access hotfix', $rows[ $post_id ] );
				}
				foreach ( $also as $post_id ) {
					self::render_also( 'Current', $rows[ $post_id ] );
				}
				?>
			</section>
			<section class="rsu-now__next">
				<h2 class="rsu-now__label">Next update</h2>
				<?php if ( ! $upcoming ) : ?>
					<p class="rsu-now__none">Not announced yet</p>
					<?php if ( $guess ) : ?>
						<p class="rsu-now__summary"><?php echo esc_html( sprintf( 'Our guess is %s, with early access in %s.', $guess['version'], $guess['months'] ) ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $note ) : ?>
						<p class="rsu-now__summary"><?php echo $note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- through wp_kses() in render(). ?></p>
					<?php endif; ?>
				<?php endif; ?>
				<?php foreach ( $upcoming as $next ) : ?>
					<p class="rsu-now__version"><a href="<?php echo esc_url( $next['permalink'] ); ?>"><?php echo esc_html( $next['version'] ); ?></a></p>
					<p class="rsu-now__meta">
						<?php
						echo esc_html( implode( ' · ', array_filter( array( $next['vehicles'], $next['noticed'] ? 'Early access since' : '' ) ) ) ) . ' ';
						if ( $next['noticed'] ) {
							self::render_time( $next['when'] );
						}
						?>
					</p>
				<?php endforeach; ?>
			</section>
		</div>
		<?php
	}

	/**
	 * Print a quiet line under the current update: "Hotfix for R2, Dec 29: 2026.46.01".
	 *
	 * @param string $label What it is.
	 * @param array  $row   The update.
	 */
	private static function render_also( $label, $row ) {
		?>
		<p class="rsu-now__meta rsu-now__also"><?php echo esc_html( $label . ( '' !== $row['vehicles'] ? ' for ' . $row['vehicles'] : '' ) ); ?>, <?php echo esc_html( date_i18n( 'M j', $row['when'] ) ); ?>: <a href="<?php echo esc_url( $row['permalink'] ); ?>"><?php echo esc_html( $row['version'] ); ?></a></p>
		<?php
	}

	/**
	 * Print a full date.
	 *
	 * @param int $when Timestamp.
	 */
	private static function render_time( $when ) {
		printf( '<time datetime="%s">%s</time>', esc_attr( gmdate( 'Y-m-d', $when ) ), esc_html( date_i18n( 'M j, Y', $when ) ) );
	}

	/**
	 * Print one timeline entry: a hotfix or a release.
	 *
	 * @param array $entry Row built in render().
	 */
	private function render_entry( $entry ) {
		if ( ! empty( $entry['hotfix_id'] ) ) {
			RSU_Timeline::render_event( RSU_Timeline::hotfix_event( $entry['hotfix_id'] ), 'M j' );
			return;
		}

		$fixes = empty( $entry['current'] ) ? count( $entry['fixes'] ) : 0;
		$note  = array( $entry['vehicles'], $fixes ? sprintf( '%d hotfix%s', $fixes, 1 === $fixes ? '' : 'es' ) : '' );

		RSU_Timeline::render_event(
			array(
				'date'    => gmdate( 'Y-m-d', $entry['when'] ),
				'version' => $entry['version'],
				'url'     => $entry['permalink'],
				'title'   => $entry['released'] ? '' : 'Early access',
				'note'    => implode( ' · ', array_filter( $note ) ),
				'current' => ! empty( $entry['current'] ),
			),
			'M j'
		);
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
