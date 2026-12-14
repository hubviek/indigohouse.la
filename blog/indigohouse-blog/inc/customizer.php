<?php
/**
 * Customizer settings
 *
 * @package indigohouse-blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function indigo_blog_customize_register( WP_Customize_Manager $wp_customize ) {

	/* -----------------------------------------------------------------------
	   PANEL: Indigo House Settings
	----------------------------------------------------------------------- */
	$wp_customize->add_panel( 'indigo_panel', array(
		'title'    => esc_html__( 'Indigo House Settings', 'indigohouse-blog' ),
		'priority' => 30,
	) );

	/* -----------------------------------------------------------------------
	   SECTION: URLs
	----------------------------------------------------------------------- */
	$wp_customize->add_section( 'indigo_urls', array(
		'title'       => esc_html__( 'Site URLs', 'indigohouse-blog' ),
		'panel'       => 'indigo_panel',
		'description' => esc_html__( 'Configure links used throughout the theme.', 'indigohouse-blog' ),
	) );

	/* Main site URL */
	$wp_customize->add_setting( 'indigo_main_site_url', array(
		'default'           => 'https://indigohouse.la',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'indigo_main_site_url', array(
		'label'   => esc_html__( 'Main Site URL', 'indigohouse-blog' ),
		'section' => 'indigo_urls',
		'type'    => 'url',
	) );

	/* Booking URL */
	$wp_customize->add_setting( 'indigo_booking_url', array(
		'default'           => INDIGO_DEFAULT_BOOKING_URL,
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'indigo_booking_url', array(
		'label'   => esc_html__( 'Booking Engine URL', 'indigohouse-blog' ),
		'section' => 'indigo_urls',
		'type'    => 'url',
	) );

	/* -----------------------------------------------------------------------
	   SECTION: Contact
	----------------------------------------------------------------------- */
	$wp_customize->add_section( 'indigo_contact', array(
		'title' => esc_html__( 'Contact Details', 'indigohouse-blog' ),
		'panel' => 'indigo_panel',
	) );

	/* Phone */
	$wp_customize->add_setting( 'indigo_phone', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'indigo_phone', array(
		'label'       => esc_html__( 'Phone Number', 'indigohouse-blog' ),
		'description' => esc_html__( 'Include country code, e.g. +8562012345678', 'indigohouse-blog' ),
		'section'     => 'indigo_contact',
		'type'        => 'text',
	) );

	/* WhatsApp */
	$wp_customize->add_setting( 'indigo_whatsapp', array(
		'default'           => INDIGO_DEFAULT_WHATSAPP,
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'indigo_whatsapp', array(
		'label'       => esc_html__( 'WhatsApp Number', 'indigohouse-blog' ),
		'description' => esc_html__( 'Digits only for wa.me link, e.g. 8562012345678', 'indigohouse-blog' ),
		'section'     => 'indigo_contact',
		'type'        => 'text',
	) );

	/* -----------------------------------------------------------------------
	   SECTION: Social Links
	----------------------------------------------------------------------- */
	$wp_customize->add_section( 'indigo_social', array(
		'title' => esc_html__( 'Social Links', 'indigohouse-blog' ),
		'panel' => 'indigo_panel',
	) );

	$social_fields = array(
		'indigo_facebook'  => esc_html__( 'Facebook URL', 'indigohouse-blog' ),
		'indigo_instagram' => esc_html__( 'Instagram URL', 'indigohouse-blog' ),
		'indigo_youtube'   => esc_html__( 'YouTube URL', 'indigohouse-blog' ),
	);

	foreach ( $social_fields as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'indigo_social',
			'type'    => 'url',
		) );
	}

	/* -----------------------------------------------------------------------
	   SECTION: This week's tip (home page)
	----------------------------------------------------------------------- */
	$wp_customize->add_section( 'indigo_tip', array(
		'title'       => esc_html__( "This week's tip", 'indigohouse-blog' ),
		'panel'       => 'indigo_panel',
		'description' => esc_html__( 'A short tip shown on the home page. Change it each week. Leave the tip text empty to hide the box.', 'indigohouse-blog' ),
	) );

	$wp_customize->add_setting( 'indigo_tip_heading', array(
		'default'           => __( "This week's tip", 'indigohouse-blog' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'indigo_tip_heading', array(
		'label'   => esc_html__( 'Heading', 'indigohouse-blog' ),
		'section' => 'indigo_tip',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'indigo_tip_text', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'indigo_tip_text', array(
		'label'       => esc_html__( 'Tip text', 'indigohouse-blog' ),
		'description' => esc_html__( 'One to three sentences.', 'indigohouse-blog' ),
		'section'     => 'indigo_tip',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'indigo_tip_link', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'indigo_tip_link', array(
		'label'       => esc_html__( 'Link (optional)', 'indigohouse-blog' ),
		'description' => esc_html__( 'For example, the guide this tip comes from.', 'indigohouse-blog' ),
		'section'     => 'indigo_tip',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'indigo_tip_link_label', array(
		'default'           => __( 'Read the guide', 'indigohouse-blog' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'indigo_tip_link_label', array(
		'label'   => esc_html__( 'Link text', 'indigohouse-blog' ),
		'section' => 'indigo_tip',
		'type'    => 'text',
	) );

	/* -----------------------------------------------------------------------
	   SECTION: Stay with us
	----------------------------------------------------------------------- */
	$wp_customize->add_section( 'indigo_stay', array(
		'title'       => esc_html__( 'Stay with us', 'indigohouse-blog' ),
		'panel'       => 'indigo_panel',
		'description' => esc_html__( 'The room photo used in the "Stay with us" box on the home page and at the end of each post.', 'indigohouse-blog' ),
	) );

	$wp_customize->add_setting( 'indigo_stay_image', array(
		'default'           => INDIGO_MAIN_SITE_IMAGES . 'room-dlb-1.webp',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'indigo_stay_image', array(
		'label'   => esc_html__( 'Room photo (Deluxe Double)', 'indigohouse-blog' ),
		'section' => 'indigo_stay',
	) ) );

	$wp_customize->add_setting( 'indigo_stay_image_alt', array(
		'default'           => __( 'Deluxe Double Room with balcony, Indigo House Luang Prabang', 'indigohouse-blog' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'indigo_stay_image_alt', array(
		'label'       => esc_html__( 'Photo description (alt text)', 'indigohouse-blog' ),
		'description' => esc_html__( 'Describe the photo for people who cannot see it.', 'indigohouse-blog' ),
		'section'     => 'indigo_stay',
		'type'        => 'text',
	) );

	/* -----------------------------------------------------------------------
	   SECTION: Gallery strip (home page, above the footer)
	----------------------------------------------------------------------- */
	$wp_customize->add_section( 'indigo_gallery', array(
		'title'       => esc_html__( 'Gallery strip', 'indigohouse-blog' ),
		'panel'       => 'indigo_panel',
		'description' => esc_html__( 'Four photos shown above the footer on the home page. Square or landscape photos work best.', 'indigohouse-blog' ),
	) );

	foreach ( indigo_gallery_defaults() as $i => $photo ) {
		$wp_customize->add_setting( "indigo_gallery_{$i}", array(
			'default'           => $photo['url'],
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "indigo_gallery_{$i}", array(
			/* translators: %d: photo number */
			'label'   => sprintf( esc_html__( 'Photo %d', 'indigohouse-blog' ), $i ),
			'section' => 'indigo_gallery',
		) ) );

		$wp_customize->add_setting( "indigo_gallery_{$i}_alt", array(
			'default'           => $photo['alt'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "indigo_gallery_{$i}_alt", array(
			/* translators: %d: photo number */
			'label'   => sprintf( esc_html__( 'Photo %d description (alt text)', 'indigohouse-blog' ), $i ),
			'section' => 'indigo_gallery',
			'type'    => 'text',
		) );
	}

	/* -----------------------------------------------------------------------
	   SECTION: Newsletter
	----------------------------------------------------------------------- */
	$wp_customize->add_section( 'indigo_newsletter', array(
		'title'       => esc_html__( 'Newsletter', 'indigohouse-blog' ),
		'panel'       => 'indigo_panel',
		'description' => esc_html__( 'Each signup is emailed to this address and also listed under Tools → Journal setup.', 'indigohouse-blog' ),
	) );

	$wp_customize->add_setting( 'indigo_newsletter_to', array(
		'default'           => INDIGO_DEFAULT_NEWSLETTER_TO,
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'indigo_newsletter_to', array(
		'label'   => esc_html__( 'Send signups to', 'indigohouse-blog' ),
		'section' => 'indigo_newsletter',
		'type'    => 'email',
	) );
}
add_action( 'customize_register', 'indigo_blog_customize_register' );

/**
 * Default gallery photos (from the main hotel website), keyed 1–4.
 */
function indigo_gallery_defaults(): array {
	return array(
		1 => array(
			'url' => INDIGO_MAIN_SITE_IMAGES . 'indigo-exterior-view.webp',
			'alt' => __( 'Indigo House exterior on Sisavangvong Road, Luang Prabang', 'indigohouse-blog' ),
		),
		2 => array(
			'url' => INDIGO_MAIN_SITE_IMAGES . 'room-dldbl-7.webp',
			'alt' => __( 'Deluxe Double Room at Indigo House, Luang Prabang', 'indigohouse-blog' ),
		),
		3 => array(
			'url' => INDIGO_MAIN_SITE_IMAGES . 'cafe-1.webp',
			'alt' => __( 'Indigo Café, Luang Prabang', 'indigohouse-blog' ),
		),
		4 => array(
			'url' => INDIGO_MAIN_SITE_IMAGES . 'cafe-2.webp',
			'alt' => __( 'Freshly baked pastries at Indigo Café, Luang Prabang', 'indigohouse-blog' ),
		),
	);
}
