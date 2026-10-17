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
		'default'           => 'https://live.ipms247.com/booking/book-rooms-288738',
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
		'default'           => '',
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
}
add_action( 'customize_register', 'indigo_blog_customize_register' );
