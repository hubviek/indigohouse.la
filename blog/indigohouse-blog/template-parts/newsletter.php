<?php
/**
 * Newsletter signup. Posts to admin-post.php (see indigo_newsletter_handle()
 * in inc/journal.php), which emails the hotel and stores the signup.
 *
 * @package indigohouse-blog
 */

$status   = indigo_newsletter_status();
$messages = array(
	'ok'      => __( 'Thank you. You are on the list for our next letter.', 'indigohouse-blog' ),
	'invalid' => __( 'Please check your email address and try again.', 'indigohouse-blog' ),
	'error'   => __( 'Sorry, something went wrong. Please try again later, or message us on WhatsApp.', 'indigohouse-blog' ),
);
?>

<section class="newsletter" id="newsletter" aria-labelledby="newsletter-heading">
	<div class="newsletter__inner">
		<div class="newsletter__intro">
			<h2 id="newsletter-heading" class="newsletter__title"><?php esc_html_e( 'Get our monthly Luang Prabang letter', 'indigohouse-blog' ); ?></h2>
			<p class="newsletter__text"><?php esc_html_e( 'One email a month with our newest guides, festival dates and seasonal tips from the team at Indigo House.', 'indigohouse-blog' ); ?></p>
		</div>

		<form class="newsletter__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="indigo_newsletter">

			<label class="newsletter__label" for="newsletter-email"><?php esc_html_e( 'Your email address', 'indigohouse-blog' ); ?></label>
			<div class="newsletter__row">
				<input class="newsletter__input"
				       type="email"
				       id="newsletter-email"
				       name="email"
				       required
				       autocomplete="email"
				       inputmode="email"
				       placeholder="<?php esc_attr_e( 'you@example.com', 'indigohouse-blog' ); ?>"
				       <?php echo 'invalid' === $status ? 'aria-invalid="true" aria-describedby="newsletter-message"' : ''; ?>>
				<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Sign up', 'indigohouse-blog' ); ?></button>
			</div>

			<!-- Spam trap: hidden from people, bots fill it in. -->
			<div class="hp-field" aria-hidden="true">
				<label for="newsletter-website"><?php esc_html_e( 'Leave this field empty', 'indigohouse-blog' ); ?></label>
				<input type="text" id="newsletter-website" name="website" tabindex="-1" autocomplete="off">
			</div>

			<p class="newsletter__privacy">
				<?php esc_html_e( 'We only use your email to send the letter. Unsubscribe any time.', 'indigohouse-blog' ); ?>
				<a href="<?php echo esc_url( indigo_privacy_url() ); ?>"><?php esc_html_e( 'Privacy policy', 'indigohouse-blog' ); ?></a>
			</p>

			<p id="newsletter-message"
			   class="newsletter__message<?php echo $status ? ' newsletter__message--' . esc_attr( $status ) : ''; ?>"
			   role="status"
			   tabindex="-1"><?php echo $status ? esc_html( $messages[ $status ] ) : ''; ?></p>
		</form>
	</div>
</section>
