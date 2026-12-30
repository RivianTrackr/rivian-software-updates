<?php
/**
 * Our guess at the next update, for the updates page.
 *
 * Version numbers follow the week of the year, and main updates tend to come a
 * steady number of weeks apart. When the last two gaps match, the next number
 * is one more gap away. The month comes from how long after its week each
 * recent update reached early access.
 *
 * Checked against every main update from April 2023 to December 2026: 18 of 21
 * numbers right, and 17 of those 18 months. Both guesses across a New Year were
 * wrong, so there is no guess then, and none while the gaps are uneven.
 *
 * @package Rivian_Software_Updates
 */

defined( 'ABSPATH' ) || exit;

class RSU_Forecast {

	/** Runs when a guess's month is over, so cached pages drop it. */
	const ENDED_HOOK = 'rsu_forecast_ended';

	/**
	 * Guess the next main update.
	 *
	 * @param int[]    $seen When each update first reached cars, keyed by
	 *                       version. Hotfixes left out by the caller; versions
	 *                       with a third part (2026.24.41) are skipped here.
	 * @param int|null $now  Timestamp to guess from. Default: now.
	 * @return array|null {
	 *     @type string $version "2026.51".
	 *     @type string $months  "January", or "January or February".
	 *     @type int    $ends    When the last of those months is over.
	 * }
	 */
	public static function next( $seen, $now = null ) {
		$weeks = array();
		$waits = array();
		foreach ( $seen as $version => $when ) {
			if ( ! $when || ! preg_match( '/^(\d{4})\.(\d{2})$/', (string) $version, $part ) ) {
				continue;
			}
			$week           = self::week( (int) $part[1], (int) $part[2] );
			$weeks[]        = $week;
			$waits[ $week ]    = $when - $week;
		}
		sort( $weeks );
		ksort( $waits );

		$weeks = array_slice( $weeks, -3 );
		if ( 3 !== count( $weeks ) || $weeks[2] - $weeks[1] !== $weeks[1] - $weeks[0] ) {
			return null;
		}

		$next = 2 * $weeks[2] - $weeks[1];
		if ( gmdate( 'o', $next ) !== gmdate( 'o', $weeks[2] ) ) {
			return null;
		}

		$waits = array_slice( $waits, -4 );
		$first = $next + min( $waits );
		$last  = $next + max( $waits );
		$ends  = ( new DateTimeImmutable( gmdate( 'Y-m-01', $last ), wp_timezone() ) )->modify( '+1 month' )->getTimestamp();
		if ( ( null === $now ? time() : $now ) >= $ends ) {
			return null;
		}

		return array(
			'version' => gmdate( 'o.W', $next ),
			'months'  => implode( ' or ', array_unique( array( date_i18n( 'F', $first ), date_i18n( 'F', $last ) ) ) ),
			'ends'    => $ends,
		);
	}

	/**
	 * Clear cached pages once a guess is over, unless that is already planned.
	 *
	 * @param int $ends Timestamp from next().
	 */
	public static function plan_end( $ends ) {
		if ( ! wp_next_scheduled( self::ENDED_HOOK ) ) {
			wp_schedule_single_event( $ends, self::ENDED_HOOK );
		}
	}

	/**
	 * Monday of an ISO week, as a UTC timestamp.
	 *
	 * @param int $year Year.
	 * @param int $week Week number.
	 * @return int
	 */
	private static function week( $year, $week ) {
		return ( new DateTimeImmutable( 'today', new DateTimeZone( 'UTC' ) ) )->setISODate( $year, $week )->getTimestamp();
	}
}
