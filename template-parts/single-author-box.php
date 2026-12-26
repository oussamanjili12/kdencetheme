<?php
/**
 * Author bio box above related posts and comments.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$author_id   = (int) get_the_author_meta( 'ID' );
$author_name = get_the_author();
$author_bio  = get_the_author_meta( 'description' );
if ( ! $author_bio ) {
	$author_bio = __( 'Writes practical guides, troubleshooting tips and tech coverage for FixGeekGuide.', 'kdencetheme' );
}
?>
<section class="wr-author-box" aria-labelledby="wr-author-box-name">
	<div class="wr-author-box__avatar" aria-hidden="true">
		<?php echo get_avatar( $author_id, 64, '', $author_name, array( 'class' => 'wr-author-box__avatar-img' ) ); ?>
	</div>
	<div class="wr-author-box__content">
		<h2 class="wr-author-box__name" id="wr-author-box-name"><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( $author_name ); ?></a></h2>
		<p class="wr-author-box__bio"><?php echo esc_html( $author_bio ); ?></p>
		<a class="wr-author-box__guidelines" href="<?php echo esc_url( home_url( '/editorial-guidelines/' ) ); ?>"><?php esc_html_e( 'Editorial Guidelines', 'kdencetheme' ); ?></a>
	</div>
</section>
