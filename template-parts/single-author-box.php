<?php
/**
 * Author box after tags and inline newsletter.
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
<section class="fgg-author-box" aria-labelledby="fgg-author-box-name">
	<div class="fgg-author-box__avatar" aria-hidden="true">
		<?php echo get_avatar( $author_id, 80, '', $author_name, array( 'class' => 'fgg-author-box__avatar-img' ) ); ?>
	</div>
	<div class="fgg-author-box__content">
		<h2 class="fgg-author-box__name" id="fgg-author-box-name"><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( $author_name ); ?></a></h2>
		<p class="fgg-author-box__bio"><?php echo esc_html( $author_bio ); ?></p>
	</div>
</section>
