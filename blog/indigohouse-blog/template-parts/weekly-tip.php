<?php
/**
 * This week's tip — short highlighted box, edited in
 * Appearance → Customize → Indigo House Settings → This week's tip.
 * Hidden while the tip text is empty.
 *
 * @package indigohouse-blog
 */

$tip_text = trim( (string) get_theme_mod( 'indigo_tip_text', '' ) );
if ( '' === $tip_text ) {
	return;
}

$tip_heading = get_theme_mod( 'indigo_tip_heading', __( "This week's tip", 'indigohouse-blog' ) );
$tip_link    = get_theme_mod( 'indigo_tip_link', '' );
$tip_label   = get_theme_mod( 'indigo_tip_link_label', __( 'Read the guide', 'indigohouse-blog' ) );
?>

<section class="weekly-tip" aria-labelledby="weekly-tip-heading">
	<h2 id="weekly-tip-heading" class="weekly-tip__heading"><?php echo esc_html( $tip_heading ); ?></h2>
	<div class="weekly-tip__body">
		<p class="weekly-tip__text"><?php echo nl2br( esc_html( $tip_text ) ); ?></p>
		<?php if ( $tip_link ) : ?>
			<a class="weekly-tip__link" href="<?php echo esc_url( $tip_link ); ?>"><?php echo esc_html( $tip_label ? $tip_label : __( 'Read more', 'indigohouse-blog' ) ); ?> <span aria-hidden="true">&rarr;</span></a>
		<?php endif; ?>
	</div>
</section>
