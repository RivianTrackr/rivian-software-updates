<?php
/**
 * Date formatting shared by every front-end surface.
 *
 * The update page, the history table, and the widget used to each pick
 * their own format. They now all go through here, which honors the site's
 * Date Format setting (Settings → General) so the plugin reads like the
 * rest of the site.
 *
 * @package Rivian_Software_Updates
 */

defined( 'ABSPATH' ) || exit;

class RSU_Dates {

	/**
	 * Format a stored Y-m-d date with the site's date format.
	 *
	 * @param string $ymd Date as stored in post meta (Y-m-d), or empty.
	 * @return string Localized date, or '' when the input is empty/invalid.
	 */
	public static function format( $ymd ) {
		$timestamp = self::timestamp( $ymd );

		if ( ! $timestamp ) {
			return '';
		}

		$format = get_option( 'date_format' );
		if ( ! is_string( $format ) || '' === trim( $format ) ) {
			$format = 'F j, Y';
		}

		return date_i18n( $format, $timestamp );
	}

	/**
	 * Release and early access dates, short enough for one line on a phone.
	 *
	 * The year is on the last date, or on both when they differ:
	 * "Dec 16" and "Dec 11, 2026".
	 *
	 * @param string $released Y-m-d, or empty.
	 * @param string $noticed  Y-m-d, or empty.
	 * @return string[] `array( released, noticed )`, '' for a missing date.
	 */
	public static function short_pair( $released, $noticed ) {
		$r = self::timestamp( $released );
		$n = self::timestamp( $noticed );

		$same_year = $r && $n && gmdate( 'Y', $r ) === gmdate( 'Y', $n );

		return array(
			$r ? date_i18n( $same_year ? 'M j' : 'M j, Y', $r ) : '',
			$n ? date_i18n( 'M j, Y', $n ) : '',
		);
	}

	/**
	 * Unix timestamp for a stored Y-m-d date, or 0.
	 *
	 * @param string $ymd Date string.
	 * @return int
	 */
	public static function timestamp( $ymd ) {
		if ( ! is_string( $ymd ) || '' === trim( $ymd ) ) {
			return 0;
		}

		$timestamp = strtotime( $ymd );

		return $timestamp ? (int) $timestamp : 0;
	}
}
