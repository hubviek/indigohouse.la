<?php
/**
 * Tools → Journal setup: one-time setup actions for the Indigo House Journal.
 *
 * (a) Create the 5 categories and a header menu for them.
 * (b) Set the site title and tagline.
 * (c) Turn paragraphs that contain only bold text into real H2 headings
 *     (preview first; each changed post keeps a revision you can restore).
 * (d) List newsletter signups.
 *
 * @package indigohouse-blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INDIGO_JOURNAL_TITLE', 'Indigo House Journal' );
define( 'INDIGO_JOURNAL_TAGLINE', 'Travel stories from the heart of Luang Prabang' );

function indigo_setup_menu_page(): void {
	add_management_page(
		__( 'Journal setup', 'indigohouse-blog' ),
		__( 'Journal setup', 'indigohouse-blog' ),
		'manage_options',
		'indigo-journal-setup',
		'indigo_setup_render_page'
	);
}
add_action( 'admin_menu', 'indigo_setup_menu_page' );

function indigo_setup_page_url( array $args = array() ): string {
	return add_query_arg( $args, admin_url( 'tools.php?page=indigo-journal-setup' ) );
}

/* -------------------------------------------------------------------------
   Bold paragraph → H2 conversion
------------------------------------------------------------------------- */

/**
 * Whether a piece of bold text looks like a section title.
 */
function indigo_is_heading_text( string $text ): bool {
	$plain = trim( html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $plain || mb_strlen( $plain ) > 120 ) {
		return false;
	}
	return '.' !== mb_substr( $plain, -1 );
}

/**
 * Convert bold-only paragraphs in post content to H2 headings.
 *
 * @param string $content Post content.
 * @param array  $found   Receives the heading texts that were converted.
 * @return string Converted content.
 */
function indigo_convert_bold_paragraphs( string $content, array &$found = array() ): string {
	$found = array();

	$callback = static function ( array $m, bool $block ) use ( &$found ) {
		$text = trim( $m['text'] );
		if ( ! indigo_is_heading_text( $text ) ) {
			return $m[0];
		}
		$found[] = wp_strip_all_tags( $text );
		if ( $block ) {
			return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $text . "</h2>\n<!-- /wp:heading -->";
		}
		return '<h2>' . $text . '</h2>';
	};

	if ( false !== strpos( $content, '<!-- wp:' ) ) {
		// Block editor content: only whole paragraph blocks, so block markup stays valid.
		return preg_replace_callback(
			'#<!-- wp:paragraph(?: \{[^}]*\})? -->\s*<p(?:\s[^>]*)?>\s*<(strong|b)>(?<text>[^<]+)</\1>\s*</p>\s*<!-- /wp:paragraph -->#u',
			static function ( $m ) use ( $callback ) {
				return $callback( $m, true );
			},
			$content
		);
	}

	// Classic editor content: <p><strong>…</strong></p> …
	$content = preg_replace_callback(
		'#<p(?:\s[^>]*)?>\s*<(strong|b)>(?<text>[^<]+)</\1>\s*</p>#u',
		static function ( $m ) use ( $callback ) {
			return $callback( $m, false );
		},
		$content
	);

	// … or a line holding only <strong>…</strong> (the editor adds the <p> on display).
	return preg_replace_callback(
		'#(?<=^|\n)[ \t]*<(strong|b)>(?<text>[^<\n]+)</\1>[ \t]*(?=\r?\n|$)#u',
		static function ( $m ) use ( $callback ) {
			return $callback( $m, false );
		},
		$content
	);
}

/**
 * Posts that contain bold-only paragraphs: [ post_id => [ heading texts ] ].
 */
function indigo_find_bold_paragraph_posts(): array {
	$results = array();
	$posts   = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	foreach ( $posts as $post ) {
		$found = array();
		indigo_convert_bold_paragraphs( $post->post_content, $found );
		if ( $found ) {
			$results[ $post->ID ] = $found;
		}
	}
	return $results;
}

/* -------------------------------------------------------------------------
   Actions
------------------------------------------------------------------------- */

function indigo_setup_check( string $action ): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'indigohouse-blog' ) );
	}
	check_admin_referer( $action );
}

function indigo_setup_done( string $notice ): void {
	wp_safe_redirect( indigo_setup_page_url( array( 'indigo_done' => $notice ) ) );
	exit;
}

/** (a) Categories + header menu. */
function indigo_setup_categories_action(): void {
	indigo_setup_check( 'indigo_setup_categories' );

	$created = 0;
	$items   = array();
	foreach ( indigo_journal_categories() as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term ) {
			$new = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			if ( is_wp_error( $new ) ) {
				continue;
			}
			$term = get_term( $new['term_id'], 'category' );
			$created++;
		}
		$items[] = $term;
	}

	if ( ! empty( $_POST['make_menu'] ) && $items ) {
		$menu_name = 'Journal categories';
		$menu      = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $menu_name );

		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $old ) {
				wp_delete_post( $old->ID, true );
			}
			foreach ( $items as $position => $term ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $term->name,
						'menu-item-object'    => 'category',
						'menu-item-object-id' => $term->term_id,
						'menu-item-type'      => 'taxonomy',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $position + 1,
					)
				);
			}
			$locations            = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	indigo_setup_done( 'categories-' . $created );
}
add_action( 'admin_post_indigo_setup_categories', 'indigo_setup_categories_action' );

/** (b) Site title and tagline. */
function indigo_setup_identity_action(): void {
	indigo_setup_check( 'indigo_setup_identity' );
	update_option( 'blogname', INDIGO_JOURNAL_TITLE );
	update_option( 'blogdescription', INDIGO_JOURNAL_TAGLINE );
	indigo_setup_done( 'identity' );
}
add_action( 'admin_post_indigo_setup_identity', 'indigo_setup_identity_action' );

/** (c) Apply the heading fix. */
function indigo_setup_headings_action(): void {
	indigo_setup_check( 'indigo_setup_headings' );

	$changed = 0;
	foreach ( array_keys( indigo_find_bold_paragraph_posts() ) as $post_id ) {
		$post  = get_post( $post_id );
		$found = array();
		$new   = indigo_convert_bold_paragraphs( $post->post_content, $found );
		if ( $new === $post->post_content ) {
			continue;
		}
		// Save the current (original) content as a revision first, so the change
		// can be undone from the post's Revisions screen. wp_update_post alone
		// only stores the new version. Skipped if the latest revision already matches.
		wp_save_post_revision( $post_id );

		$result = wp_update_post(
			wp_slash(
				array(
					'ID'           => $post_id,
					'post_content' => $new,
				)
			),
			true
		);
		if ( ! is_wp_error( $result ) ) {
			$changed++;
		}
	}
	indigo_setup_done( 'headings-' . $changed );
}
add_action( 'admin_post_indigo_setup_headings', 'indigo_setup_headings_action' );

/* -------------------------------------------------------------------------
   Page
------------------------------------------------------------------------- */

function indigo_setup_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$done    = isset( $_GET['indigo_done'] ) ? sanitize_key( wp_unslash( $_GET['indigo_done'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$preview = ! empty( $_GET['preview_headings'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$post_url = admin_url( 'admin-post.php' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Journal setup', 'indigohouse-blog' ); ?></h1>
		<p><?php esc_html_e( 'One-time setup steps for the Indigo House Journal. Back up the site before running them on the live site.', 'indigohouse-blog' ); ?></p>

		<?php if ( $done ) : ?>
			<div class="notice notice-success is-dismissible"><p>
			<?php
			if ( 'identity' === $done ) {
				esc_html_e( 'Site title and tagline updated.', 'indigohouse-blog' );
			} elseif ( 0 === strpos( $done, 'categories-' ) ) {
				/* translators: %d: number of categories created */
				printf( esc_html__( 'Categories ready (%d new).', 'indigohouse-blog' ), (int) substr( $done, 11 ) );
			} elseif ( 0 === strpos( $done, 'headings-' ) ) {
				/* translators: %d: number of posts changed */
				printf( esc_html__( 'Headings fixed in %d posts. Each post has a revision you can restore.', 'indigohouse-blog' ), (int) substr( $done, 9 ) );
			}
			?>
			</p></div>
		<?php endif; ?>

		<hr>
		<h2><?php esc_html_e( '1. Categories and header menu', 'indigohouse-blog' ); ?></h2>
		<p>
			<?php
			$names = array();
			foreach ( indigo_journal_categories() as $slug => $name ) {
				$names[] = $name . ( get_term_by( 'slug', $slug, 'category' ) ? ' ✓' : '' );
			}
			echo esc_html( implode( ' · ', $names ) );
			?>
		</p>
		<form method="post" action="<?php echo esc_url( $post_url ); ?>">
			<input type="hidden" name="action" value="indigo_setup_categories">
			<?php wp_nonce_field( 'indigo_setup_categories' ); ?>
			<p><label><input type="checkbox" name="make_menu" value="1" checked> <?php esc_html_e( 'Also create a "Journal categories" menu and use it as the header menu (replaces the current header menu).', 'indigohouse-blog' ); ?></label></p>
			<?php submit_button( __( 'Create categories', 'indigohouse-blog' ), 'secondary', 'submit', false ); ?>
		</form>
		<p class="description"><?php esc_html_e( 'Then move each post into its category under Posts → All Posts (Quick Edit).', 'indigohouse-blog' ); ?></p>

		<hr>
		<h2><?php esc_html_e( '2. Site title and tagline', 'indigohouse-blog' ); ?></h2>
		<p>
			<?php
			/* translators: 1: current title, 2: current tagline */
			printf( esc_html__( 'Now: "%1$s" — "%2$s"', 'indigohouse-blog' ), esc_html( get_bloginfo( 'name' ) ), esc_html( get_bloginfo( 'description' ) ) );
			?>
			<br>
			<?php
			/* translators: 1: new title, 2: new tagline */
			printf( esc_html__( 'New: "%1$s" — "%2$s"', 'indigohouse-blog' ), esc_html( INDIGO_JOURNAL_TITLE ), esc_html( INDIGO_JOURNAL_TAGLINE ) );
			?>
		</p>
		<form method="post" action="<?php echo esc_url( $post_url ); ?>">
			<input type="hidden" name="action" value="indigo_setup_identity">
			<?php wp_nonce_field( 'indigo_setup_identity' ); ?>
			<?php submit_button( __( 'Update title and tagline', 'indigohouse-blog' ), 'secondary', 'submit', false ); ?>
		</form>

		<hr>
		<h2><?php esc_html_e( '3. Turn bold section titles into headings', 'indigohouse-blog' ); ?></h2>
		<p><?php esc_html_e( 'Finds paragraphs that contain only bold text (up to 120 characters, not ending in a full stop) and turns them into H2 headings.', 'indigohouse-blog' ); ?></p>

		<?php if ( ! $preview ) : ?>
			<p><a class="button" href="<?php echo esc_url( indigo_setup_page_url( array( 'preview_headings' => 1 ) ) ); ?>"><?php esc_html_e( 'Preview changes', 'indigohouse-blog' ); ?></a></p>
		<?php else : ?>
			<?php $matches = indigo_find_bold_paragraph_posts(); ?>
			<?php if ( ! $matches ) : ?>
				<p><strong><?php esc_html_e( 'Nothing to change: no bold-only paragraphs found.', 'indigohouse-blog' ); ?></strong></p>
			<?php else : ?>
				<table class="widefat striped" style="max-width:900px">
					<thead><tr><th><?php esc_html_e( 'Post', 'indigohouse-blog' ); ?></th><th><?php esc_html_e( 'Will become H2', 'indigohouse-blog' ); ?></th></tr></thead>
					<tbody>
					<?php foreach ( $matches as $post_id => $texts ) : ?>
						<tr>
							<td><a href="<?php echo esc_url( get_edit_post_link( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></td>
							<td><ul style="margin:0"><?php foreach ( $texts as $text ) : ?><li><?php echo esc_html( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ); ?></li><?php endforeach; ?></ul></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<form method="post" action="<?php echo esc_url( $post_url ); ?>" style="margin-top:1em">
					<input type="hidden" name="action" value="indigo_setup_headings">
					<?php wp_nonce_field( 'indigo_setup_headings' ); ?>
					<?php submit_button( __( 'Apply to these posts', 'indigohouse-blog' ), 'primary', 'submit', false ); ?>
				</form>
			<?php endif; ?>
		<?php endif; ?>

		<hr>
		<h2 id="signups"><?php esc_html_e( '4. Newsletter signups', 'indigohouse-blog' ); ?></h2>
		<?php
		$signups = get_option( 'indigo_newsletter_signups', array() );
		$signups = is_array( $signups ) ? array_reverse( $signups ) : array();
		?>
		<?php if ( ! $signups ) : ?>
			<p><?php esc_html_e( 'No signups yet.', 'indigohouse-blog' ); ?></p>
		<?php else : ?>
			<p>
				<?php
				/* translators: %s: recipient email */
				printf( esc_html__( 'Each signup is also emailed to %s. "Email sent: no" means the email failed — check your mail (SMTP) settings.', 'indigohouse-blog' ), esc_html( indigo_newsletter_recipient() ) );
				?>
			</p>
			<p><label for="indigo-signup-list"><?php esc_html_e( 'All addresses, ready to copy into your mailing list:', 'indigohouse-blog' ); ?></label><br>
			<textarea id="indigo-signup-list" readonly rows="4" style="width:100%;max-width:900px"><?php echo esc_textarea( implode( ', ', wp_list_pluck( $signups, 'email' ) ) ); ?></textarea></p>
			<table class="widefat striped" style="max-width:900px">
				<thead><tr>
					<th><?php esc_html_e( 'Email', 'indigohouse-blog' ); ?></th>
					<th><?php esc_html_e( 'Date', 'indigohouse-blog' ); ?></th>
					<th><?php esc_html_e( 'Email sent', 'indigohouse-blog' ); ?></th>
				</tr></thead>
				<tbody>
				<?php foreach ( $signups as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['email'] ?? '' ); ?></td>
						<td><?php echo esc_html( $row['date'] ?? '' ); ?></td>
						<td><?php echo ! empty( $row['mailed'] ) ? esc_html__( 'yes', 'indigohouse-blog' ) : esc_html__( 'no', 'indigohouse-blog' ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}
