<?php
/**
 * The timeline shared by update pages, hotfix pages and the updates page.
 *
 * One line of events, newest first. A gold dot marks the page being read
 * (or, on the updates page, the current release). Update and hotfix pages open
 * with two quiet lines and keep the timeline for after the notes.
 *
 * @package Rivian_Software_Updates
 */

defined( 'ABSPATH' ) || exit;

class RSU_Timeline {

	/**
	 * Events for one update post, newest first.
	 *
	 * A release lists its hotfixes, its public release and its early access.
	 * A hotfix lists itself, its own early access, the other hotfixes for the
	 * same release, and that release.
	 *
	 * @param int $post_id Update post ID.
	 * @return array[] Events for render_event().
	 */
	public static function for_post( $post_id ) {
		$is_hotfix = (bool) get_post_meta( $post_id, '_rsu_is_hotfix', true );
		$released  = get_post_meta( $post_id, '_rsu_date_released', true );
		$noticed   = get_post_meta( $post_id, '_rsu_date_noticed', true );
		$solo      = 1 === count( RSU_Platforms::get_active( $post_id ) ) ? self::vehicles( $post_id ) : '';

		// The row for this page: its public release or, before that, its
		// early access. With one vehicle there is no switch, so it is named here.
		$events   = array();
		$events[] = array(
			'date'    => $released ? $released : $noticed,
			'text'    => $is_hotfix ? 'Hotfix' : self::stage( $released, $noticed ),
			'note'    => $solo,
			'current' => true,
		);

		if ( $released && $noticed ) {
			$events[] = array(
				'date' => $noticed,
				'text' => 'Early access',
			);
		}

		$base_id = $is_hotfix ? (int) get_post_meta( $post_id, '_rsu_parent_release', true ) : $post_id;
		if ( $is_hotfix && $base_id && 'publish' !== get_post_status( $base_id ) ) {
			$base_id = 0;
		}

		foreach ( $base_id ? RSU_Builds::get_patches( $base_id ) : array() as $patch ) {
			if ( (int) $patch->ID !== (int) $post_id ) {
				$events[] = self::hotfix_event( $patch->ID );
			}
		}

		if ( $is_hotfix && $base_id ) {
			$base_released = get_post_meta( $base_id, '_rsu_date_released', true );
			$base_noticed  = get_post_meta( $base_id, '_rsu_date_noticed', true );
			$events[]      = array(
				'date'    => $base_released ? $base_released : $base_noticed,
				'version' => get_the_title( $base_id ),
				'url'     => get_permalink( $base_id ),
				'note'    => self::stage( $base_released, $base_noticed ),
			);
		}

		$events = self::sort( $events );

		if ( $noticed && ! $released ) {
			array_unshift( $events, array( 'text' => 'Public release' ) );
		}

		return $events;
	}

	/**
	 * Print the lines under the title of an update page.
	 *
	 * First the vehicles and the date. Then what to read next: the current
	 * update when this one is not it, or this update's hotfixes when it is.
	 *
	 * @param int $post_id Update post ID.
	 */
	public static function render_top( $post_id ) {
		$is_hotfix = (bool) get_post_meta( $post_id, '_rsu_is_hotfix', true );
		$released  = get_post_meta( $post_id, '_rsu_date_released', true );
		$noticed   = get_post_meta( $post_id, '_rsu_date_noticed', true );
		$vehicles  = self::vehicles( $post_id );
		$when      = self::time( $released ? $released : $noticed, 'M j, Y' );

		$first = array( esc_html( $is_hotfix ? 'Hotfix for ' . $vehicles : $vehicles ) );
		if ( '' !== $when ) {
			$first[] = ( $released ? '' : 'Early access ' ) . $when;
		}
		$lines = array( implode( ' · ', $first ) );

		// A hotfix stands with the release it patches.
		$base_id  = $is_hotfix ? (int) get_post_meta( $post_id, '_rsu_parent_release', true ) : $post_id;
		$active   = RSU_Platforms::get_active( $post_id );
		$newer    = array();
		$currents = self::current_updates();
		foreach ( $active as $slug ) {
			if ( isset( $currents[ $slug ] ) && $currents[ $slug ] !== $base_id ) {
				$newer[ $currents[ $slug ] ][] = strtoupper( $slug );
			}
		}

		if ( ! $is_hotfix && count( array_merge( array(), ...array_values( $newer ) ) ) < count( $active ) ) {
			$fixes = self::sort( array_map( static function ( $patch ) {
				return self::hotfix_event( $patch->ID ) + array( 'public' => (bool) get_post_meta( $patch->ID, '_rsu_date_released', true ) );
			}, RSU_Builds::get_patches( $post_id ) ) );
			foreach ( $fixes as $fix ) {
				$lines[] = self::link( $fix['url'], $fix['public'] ? 'Hotfix' : 'Early access hotfix', $fix['version'] ) . esc_html( ' for ' . $fix['note'] ) . ', ' . self::time( $fix['date'], 'M j' );
			}
		}

		foreach ( $newer as $id => $names ) {
			$label   = 'Current update' . ( count( $names ) < count( $active ) ? ' for ' . implode( ' and ', $names ) : '' );
			$lines[] = esc_html( $label ) . ': ' . self::link( get_permalink( $id ), '', get_the_title( $id ) ) . ', ' . self::time( get_post_meta( $id, '_rsu_date_released', true ), 'M j' );
		}
		?>
		<div class="rsu-top">
			<?php foreach ( $lines as $line ) : ?>
				<p><?php echo $line; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></p>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * The newest public release for each vehicle, hotfixes aside.
	 *
	 * @return int[] Post IDs keyed by vehicle slug.
	 */
	private static function current_updates() {
		$ids = get_posts( array(
			'post_type'   => 'post',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => '_rsu_is_update', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- about a hundred posts, page is cached.
			'meta_value'  => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		) );
		update_meta_cache( 'post', $ids );

		$found = array();
		$dates = array();
		foreach ( $ids as $id ) {
			$when = RSU_Dates::timestamp( get_post_meta( $id, '_rsu_date_released', true ) );
			if ( ! $when || get_post_meta( $id, '_rsu_is_hotfix', true ) ) {
				continue;
			}
			foreach ( RSU_Platforms::get_active( $id ) as $slug ) {
				if ( $when > ( $dates[ $slug ] ?? 0 ) ) {
					$dates[ $slug ] = $when;
					$found[ $slug ] = (int) $id;
				}
			}
		}

		return $found;
	}

	/**
	 * A date as a time element, or '' without one.
	 *
	 * @param string $ymd    Y-m-d.
	 * @param string $format Date format.
	 * @return string Escaped HTML.
	 */
	private static function time( $ymd, $format ) {
		$when = RSU_Dates::timestamp( $ymd );
		return $when ? sprintf( '<time datetime="%s">%s</time>', esc_attr( gmdate( 'Y-m-d', $when ) ), esc_html( date_i18n( $format, $when ) ) ) : '';
	}

	/**
	 * A linked version number, with any words before it inside the link.
	 *
	 * @param string $url     Address.
	 * @param string $text    Words before the version, or empty.
	 * @param string $version Version number.
	 * @return string Escaped HTML.
	 */
	private static function link( $url, $text, $version ) {
		return sprintf( '<a href="%s">%s<span>%s</span></a>', esc_url( $url ), '' !== $text ? esc_html( $text ) . ' ' : '', esc_html( $version ) );
	}

	/**
	 * How far a release has come: released, in early access, or neither yet.
	 *
	 * @param string $released Release date, or empty.
	 * @param string $noticed  Early access date, or empty.
	 * @return string
	 */
	private static function stage( $released, $noticed ) {
		if ( $released ) {
			return 'Released';
		}
		return $noticed ? 'Early access' : 'Public release';
	}

	/**
	 * A hotfix as a linked event.
	 *
	 * @param int $post_id Hotfix post ID.
	 * @return array
	 */
	public static function hotfix_event( $post_id ) {
		$released = get_post_meta( $post_id, '_rsu_date_released', true );
		$noticed  = get_post_meta( $post_id, '_rsu_date_noticed', true );
		$date     = $released ? $released : $noticed;

		return array(
			'date'    => $date ? $date : get_post_time( 'Y-m-d', false, $post_id ),
			'text'    => 'Hotfix',
			'version' => get_the_title( $post_id ),
			'url'     => get_permalink( $post_id ),
			'note'    => self::vehicles( $post_id ),
		);
	}

	/**
	 * Newest first. Events on the same day keep the order they came in.
	 *
	 * @param array[] $events Events.
	 * @return array[]
	 */
	private static function sort( $events ) {
		$keys = array_keys( $events );
		usort( $keys, static function ( $a, $b ) use ( $events ) {
			$cmp = RSU_Dates::timestamp( $events[ $b ]['date'] ) <=> RSU_Dates::timestamp( $events[ $a ]['date'] );
			return $cmp ? $cmp : $a <=> $b;
		} );

		return array_map( static function ( $key ) use ( $events ) {
			return $events[ $key ];
		}, $keys );
	}

	/**
	 * The vehicles an update is for: "R1 and R2".
	 *
	 * A hotfix built for only some generations names them: "R1 Gen 2".
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function vehicles( $post_id ) {
		$builds = get_post_meta( $post_id, '_rsu_is_hotfix', true ) ? RSU_Builds::get( $post_id ) : array();
		$names  = array();

		foreach ( RSU_Platforms::get_active( $post_id ) as $slug ) {
			$name  = strtoupper( $slug );
			$gens  = RSU_Platforms::get_generations( $slug );
			$built = isset( $builds[ $slug ] ) ? array_intersect_key( $gens, array_filter( (array) $builds[ $slug ], 'strlen' ) ) : array();

			if ( $built && count( $built ) < count( $gens ) ) {
				$name .= ' ' . implode( ', ', $built );
			}
			$names[] = $name;
		}

		$last = array_pop( $names );
		return $names ? implode( ', ', $names ) . ' and ' . $last : (string) $last;
	}

	/**
	 * Print one event.
	 *
	 * @param array  $event  {
	 *     @type string $date    Y-m-d, or empty for a date to be announced.
	 *     @type string $text    What happened: "Released".
	 *     @type string $version Version number, printed after the text.
	 *     @type string $url     Links the text and version.
	 *     @type string $note    Quiet text beside it: "R1 and R2".
	 *     @type string $title   Tooltip on the date.
	 *     @type bool   $current Whether this event gets the gold dot.
	 * }
	 * @param string $format Date format.
	 */
	public static function render_event( $event, $format = 'M j, Y' ) {
		$event = array_merge(
			array(
				'date'    => '',
				'text'    => '',
				'version' => '',
				'url'     => '',
				'note'    => '',
				'title'   => '',
				'current' => false,
			),
			$event
		);

		$when = RSU_Dates::timestamp( $event['date'] );
		$what = esc_html( $event['text'] );
		if ( '' !== $event['version'] ) {
			$what .= ( '' !== $what ? ' ' : '' ) . '<span class="rsu-tl__version">' . esc_html( $event['version'] ) . '</span>';
		}
		if ( '' !== $event['url'] ) {
			$what = '<a class="rsu-tl__link" href="' . esc_url( $event['url'] ) . '">' . $what . '</a>';
		}
		?>
		<li class="rsu-tl__event"<?php echo $event['current'] ? ' aria-current="true"' : ''; ?>>
			<?php if ( $when ) : ?>
				<time class="rsu-tl__date" datetime="<?php echo esc_attr( gmdate( 'Y-m-d', $when ) ); ?>"<?php echo '' !== $event['title'] ? ' title="' . esc_attr( $event['title'] ) . '"' : ''; ?>><?php echo esc_html( date_i18n( $format, $when ) ); ?></time>
			<?php else : ?>
				<span class="rsu-tl__date">TBD</span>
			<?php endif; ?>
			<div class="rsu-tl__what">
				<?php echo $what; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
				<?php if ( '' !== $event['note'] ) : ?>
					<span class="rsu-tl__note"><?php echo esc_html( $event['note'] ); ?></span>
				<?php endif; ?>
			</div>
		</li>
		<?php
	}
}
