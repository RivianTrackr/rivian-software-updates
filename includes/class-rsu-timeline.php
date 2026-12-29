<?php
/**
 * The timeline shared by update pages, hotfix pages and the updates page.
 *
 * One line of events, newest first. A gold dot marks the page being read
 * (or, on the updates page, the newest release).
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
	 * @param string $body   HTML below the event, already escaped.
	 */
	public static function render_event( $event, $format = 'M j, Y', $body = '' ) {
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
			<?php if ( '' !== $body ) : ?>
				<div class="rsu-tl__body"><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the caller. ?></div>
			<?php endif; ?>
		</li>
		<?php
	}
}
