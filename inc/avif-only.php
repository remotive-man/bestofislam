<?php
/**
 * AVIF is the only format for JPEG pictures in the media library (1.212.0,
 * owner's rule of 2026-12-13).
 *
 * A JPEG that is uploaded or sideloaded is converted to AVIF before
 * WordPress makes its attachment, so the original and every size WordPress
 * renders from it are AVIF. A JPEG attachment already in the library is
 * converted in place by WP-Cron, a few at a time: the same attachment, now
 * pointing at an AVIF file, with its sizes made again in AVIF and every JPEG
 * file it had deleted. Featured images and the hero keep working because
 * they ask for the attachment, never for a file name.
 *
 * Nothing happens where the server's image editor cannot write AVIF.
 *
 * @package BestOfIslam
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the server's image editor can write AVIF.
 *
 * @return bool
 */
function boi_can_write_avif() {
	static $can = null;
	if ( null === $can ) {
		if ( ! function_exists( 'wp_image_editor_supports' ) ) {
			require_once ABSPATH . 'wp-includes/media.php';
		}
		$can = wp_image_editor_supports( array( 'mime_type' => 'image/avif' ) );
	}
	return $can;
}

/**
 * Writes an AVIF copy of a JPEG file beside it.
 *
 * @param string $file Path of the JPEG.
 * @return string|false Path of the AVIF file, or false.
 */
function boi_jpeg_to_avif_file( $file ) {
	$editor = wp_get_image_editor( $file );
	if ( is_wp_error( $editor ) ) {
		return false;
	}

	$dir  = dirname( $file );
	$name = wp_unique_filename( $dir, pathinfo( $file, PATHINFO_FILENAME ) . '.avif' );
	$out  = $editor->save( trailingslashit( $dir ) . $name, 'image/avif' );

	return ( ! is_wp_error( $out ) && ! empty( $out['path'] ) && file_exists( $out['path'] ) ) ? $out['path'] : false;
}

/**
 * Converts a JPEG upload to AVIF before its attachment is made. Runs on
 * wp_handle_upload, which WordPress applies to uploads and sideloads alike
 * (media_handle_upload() and media_handle_sideload()).
 *
 * @param array $upload File, URL and type of the upload.
 * @return array
 */
function boi_upload_as_avif( $upload ) {
	if ( empty( $upload['type'] ) || 'image/jpeg' !== $upload['type'] || empty( $upload['file'] ) || ! boi_can_write_avif() ) {
		return $upload;
	}

	$avif = boi_jpeg_to_avif_file( $upload['file'] );
	if ( ! $avif ) {
		return $upload;
	}

	wp_delete_file( $upload['file'] );

	$upload['url']  = trailingslashit( dirname( $upload['url'] ) ) . basename( $avif );
	$upload['file'] = $avif;
	$upload['type'] = 'image/avif';

	return $upload;
}
add_filter( 'wp_handle_upload', 'boi_upload_as_avif' );

/**
 * Every file a JPEG attachment has on disk: the original, the scaled copy
 * and each size.
 *
 * @param int $id Attachment ID.
 * @return string[] Paths.
 */
function boi_attachment_files( $id ) {
	$files    = array();
	$attached = get_attached_file( $id );
	$meta     = wp_get_attachment_metadata( $id );

	if ( $attached ) {
		$files[] = $attached;
		$dir     = dirname( $attached );
		if ( is_array( $meta ) ) {
			if ( ! empty( $meta['original_image'] ) ) {
				$files[] = trailingslashit( $dir ) . $meta['original_image'];
			}
			foreach ( ( isset( $meta['sizes'] ) ? (array) $meta['sizes'] : array() ) as $size ) {
				if ( ! empty( $size['file'] ) ) {
					$files[] = trailingslashit( $dir ) . $size['file'];
				}
			}
		}
	}

	return array_values( array_unique( $files ) );
}

/**
 * Converts one JPEG attachment to AVIF in place and deletes its JPEG files.
 *
 * @param int $id Attachment ID.
 * @return bool Whether it was converted.
 */
function boi_convert_jpeg_attachment( $id ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$source = function_exists( 'wp_get_original_image_path' ) ? wp_get_original_image_path( $id ) : '';
	$source = $source ? $source : get_attached_file( $id );

	if ( ! $source || ! file_exists( $source ) ) {
		return false;
	}

	$old      = boi_attachment_files( $id );
	$was_file = get_attached_file( $id );
	$avif     = boi_jpeg_to_avif_file( $source );

	if ( ! $avif ) {
		return false;
	}

	update_attached_file( $id, $avif );
	wp_update_post(
		array(
			'ID'             => $id,
			'post_mime_type' => 'image/avif',
		)
	);

	// Without new metadata the attachment would point at the AVIF while its
	// sizes still named JPEG files: put it back as it was and keep the JPEGs.
	$meta = wp_generate_attachment_metadata( $id, $avif );
	if ( ! $meta || is_wp_error( $meta ) || empty( $meta['file'] ) ) {
		update_attached_file( $id, $was_file );
		wp_update_post(
			array(
				'ID'             => $id,
				'post_mime_type' => 'image/jpeg',
			)
		);
		wp_delete_file( $avif );
		return false;
	}
	wp_update_attachment_metadata( $id, $meta );

	$keep = boi_attachment_files( $id );
	foreach ( array_diff( $old, $keep ) as $file ) {
		if ( preg_match( '/\.jpe?g$/i', $file ) && file_exists( $file ) ) {
			wp_delete_file( $file );
		}
	}

	return true;
}

/**
 * JPEG attachments still in the library, up to a limit.
 *
 * @param int $limit How many.
 * @return int[] Attachment IDs.
 */
function boi_jpeg_attachments( $limit ) {
	return get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => 'image/jpeg',
			'posts_per_page' => $limit,
			'fields'         => 'ids',
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
}

/**
 * Converts a batch on the cron event and books the next one a minute later
 * while JPEG attachments remain. An attachment that cannot be converted is
 * set aside in boi_jpeg_failed so the run does not loop on it.
 *
 * @return void
 */
function boi_convert_jpeg_cron() {
	// A server that cannot write AVIF keeps its JPEGs; stop until the next
	// release asks again.
	if ( ! boi_can_write_avif() ) {
		update_option( 'boi_jpeg_done', BOI_VERSION, true );
		return;
	}

	if ( ! boi_images_lock_take() ) {
		if ( ! wp_next_scheduled( 'boi_convert_jpeg' ) ) {
			wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'boi_convert_jpeg' );
		}
		return;
	}

	$failed = array_map( 'intval', (array) get_option( 'boi_jpeg_failed', array() ) );
	$batch  = (int) apply_filters( 'boi_jpeg_batch', 4 );
	$ids    = array_slice( array_diff( boi_jpeg_attachments( $batch + count( $failed ) ), $failed ), 0, $batch );

	foreach ( $ids as $id ) {
		// Encoding a large AVIF can take seconds: renew the lock before each
		// one so it never lapses mid-batch, and skip an attachment another
		// run has already converted.
		update_option( 'boi_images_lock', time(), false );
		if ( 'image/jpeg' !== get_post_mime_type( (int) $id ) ) {
			continue;
		}
		if ( ! boi_convert_jpeg_attachment( (int) $id ) ) {
			$failed[] = (int) $id;
		}
	}

	update_option( 'boi_jpeg_failed', array_values( array_unique( $failed ) ), false );
	boi_images_lock_release();

	// The hero caches image URLs for an hour; drop it so no page asks for a
	// JPEG that was just deleted.
	if ( $ids ) {
		delete_transient( 'boi_hero_sets_v3' );
	}

	if ( array_diff( boi_jpeg_attachments( count( $failed ) + 1 ), $failed ) ) {
		if ( ! wp_next_scheduled( 'boi_convert_jpeg' ) ) {
			wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'boi_convert_jpeg' );
		}
	} else {
		update_option( 'boi_jpeg_done', BOI_VERSION, true ); // Autoloaded: read on every request.
	}
}
add_action( 'boi_convert_jpeg', 'boi_convert_jpeg_cron' );

/**
 * Books the first batch once per release, until the library holds no JPEG.
 *
 * @return void
 */
function boi_schedule_jpeg_conversion() {
	if ( get_option( 'boi_jpeg_done' ) === BOI_VERSION || wp_next_scheduled( 'boi_convert_jpeg' ) ) {
		return;
	}
	wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'boi_convert_jpeg' );
}
add_action( 'init', 'boi_schedule_jpeg_conversion', 41 );
