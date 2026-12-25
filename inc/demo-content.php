<?php
/**
 * One-click demo content importer.
 *
 * Seeds the 13 homepage stories and attaches the bundled demo images so a fresh
 * WordPress install reproduces the reference homepage while remaining fully
 * editable through the WordPress admin.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_import_demo_content' ) ) {
	/**
	 * Create demo posts and featured images.
	 *
	 * @return int Number of posts created.
	 */
	function kdence_import_demo_content() {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$data    = kdence_demo_data();
		$lead    = $data['hero_main'];
		$lead['layout'] = 'main';
		$items   = array_merge( array( $lead ), $data['hero_sidebar'], $data['articles'] );
		$created = 0;

		$news_term = term_exists( 'News', 'category' );
		if ( ! $news_term ) {
			$news_term = wp_insert_term( 'News', 'category' );
		}
		$category_id = is_array( $news_term ) ? (int) $news_term['term_id'] : (int) $news_term;

		foreach ( $items as $item ) {
			$existing = get_page_by_title( $item['title'], OBJECT, 'post' );
			if ( $existing ) {
				continue;
			}

			$post_id = wp_insert_post( array(
				'post_title'    => wp_strip_all_tags( $item['title'] ),
				'post_excerpt'  => isset( $item['excerpt'] ) ? $item['excerpt'] : '',
				'post_content'  => isset( $item['excerpt'] ) ? $item['excerpt'] : $item['title'],
				'post_status'   => 'publish',
				'post_author'   => 1,
				'post_category' => array( $category_id ),
			), true );

			if ( is_wp_error( $post_id ) ) {
				continue;
			}

			$created++;
			$image_name = isset( $item['image'] ) ? $item['image'] : 'hero-featured';
			$file = get_template_directory() . '/assets/images/demo/' . $image_name . '.jpg';
			if ( file_exists( $file ) ) {
				$upload = wp_upload_bits( basename( $file ), null, file_get_contents( $file ) );
				if ( empty( $upload['error'] ) ) {
					$attachment = array(
						'post_mime_type' => 'image/jpeg',
						'post_title'     => sanitize_file_name( $image_name ),
						'post_status'    => 'inherit',
					);
					$attach_id = wp_insert_attachment( $attachment, $upload['file'], $post_id );
					$metadata  = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
					wp_update_attachment_metadata( $attach_id, $metadata );
					set_post_thumbnail( $post_id, $attach_id );
				}
			}

			if ( ! empty( $item['layout'] ) && 'main' === $item['layout'] ) {
				set_post_thumbnail( $post_id, get_post_thumbnail_id( $post_id ) );
				update_post_meta( $post_id, '_kdence_featured_slot', 'main' );
			} elseif ( ! empty( $item['layout'] ) ) {
				update_post_meta( $post_id, '_kdence_featured_slot', 'side' );
			}
		}

		return $created;
	}
}

if ( ! function_exists( 'kdence_demo_admin_menu' ) ) {
	/**
	 * Add the demo importer under Appearance.
	 */
	function kdence_demo_admin_menu() {
		add_theme_page(
			__( 'Demo Content', 'kdencetheme' ),
			__( 'Demo Content', 'kdencetheme' ),
			'manage_options',
			'kdence-demo',
			'kdence_demo_admin_page'
		);
	}
}
add_action( 'admin_menu', 'kdence_demo_admin_menu' );

if ( ! function_exists( 'kdence_demo_admin_page' ) ) {
	/**
	 * Render the demo importer page.
	 */
	function kdence_demo_admin_page() {
		$message = '';
		if ( isset( $_POST['kdence_import_demo'] ) && check_admin_referer( 'kdence_import_demo', 'kdence_demo_nonce' ) ) {
			$count   = kdence_import_demo_content();
			$message = sprintf(
				/* translators: %d: number of imported posts */
				esc_html( _n( 'Imported %d demo article.', 'Imported %d demo articles.', $count, 'kdencetheme' ) ),
				absint( $count )
			);
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Windows Report Demo Content', 'kdencetheme' ); ?></h1>
			<?php if ( $message ) : ?>
				<div class="notice notice-success"><p><?php echo esc_html( $message ); ?></p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'Import the sample homepage articles and featured images bundled with the theme.', 'kdencetheme' ); ?></p>
			<form method="post">
				<?php wp_nonce_field( 'kdence_import_demo', 'kdence_demo_nonce' ); ?>
				<button type="submit" name="kdence_import_demo" class="button button-primary">
					<?php esc_html_e( 'Import Demo Content', 'kdencetheme' ); ?>
				</button>
			</form>
		</div>
		<?php
	}
}
