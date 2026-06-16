<?php
/**
 * Contact form: "Start a project".
 *
 * Self-contained, no plugin. Submissions are emailed via wp_mail and stored as a
 * private avonix_lead custom post type for a record in wp-admin.
 *
 * Recipient: define AVONIX_CONTACT_EMAIL in wp-config.php to override the admin email.
 *
 * @package Avonix_Studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the recipient email address.
 *
 * @return string
 */
function avonix_contact_email() {
	if ( defined( 'AVONIX_CONTACT_EMAIL' ) && is_email( AVONIX_CONTACT_EMAIL ) ) {
		return AVONIX_CONTACT_EMAIL;
	}
	return get_option( 'admin_email' );
}

/**
 * Register the lead custom post type.
 */
function avonix_register_lead_cpt() {
	register_post_type(
		'avonix_lead',
		array(
			'labels'              => array(
				'name'          => __( 'Leads', 'avonix-studio' ),
				'singular_name' => __( 'Lead', 'avonix-studio' ),
				'menu_name'     => __( 'Leads', 'avonix-studio' ),
				'all_items'     => __( 'All leads', 'avonix-studio' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 26,
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
			'supports'            => array( 'title' ),
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
		)
	);
}
add_action( 'init', 'avonix_register_lead_cpt' );

/**
 * Handle the contact form submission.
 */
function avonix_handle_contact() {
	// Verify nonce.
	if ( ! isset( $_POST['avonix_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['avonix_contact_nonce'] ) ), 'avonix_contact' ) ) {
		avonix_contact_redirect( 'error' );
	}

	// Honeypot: real users leave this empty.
	if ( ! empty( $_POST['avonix_website'] ) ) {
		avonix_contact_redirect( 'sent' ); // Pretend success for bots.
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$store   = isset( $_POST['store'] ) ? sanitize_text_field( wp_unslash( $_POST['store'] ) ) : '';
	$budget  = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
	$timing  = isset( $_POST['timing'] ) ? sanitize_text_field( wp_unslash( $_POST['timing'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $budget ) {
		avonix_contact_redirect( 'error' );
	}

	// Store the lead.
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'avonix_lead',
			'post_status' => 'private',
			'post_title'  => sprintf( '%s — %s', $name, $budget ),
		),
		true
	);

	if ( ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_avonix_name', $name );
		update_post_meta( $post_id, '_avonix_email', $email );
		update_post_meta( $post_id, '_avonix_store', $store );
		update_post_meta( $post_id, '_avonix_budget', $budget );
		update_post_meta( $post_id, '_avonix_timing', $timing );
		update_post_meta( $post_id, '_avonix_message', $message );
	}

	// Email the studio.
	$to      = avonix_contact_email();
	$subject = sprintf( '[Avonix] New project brief from %s', $name );
	$body    = array(
		'Name: ' . $name,
		'Email: ' . $email,
		'Store or project: ' . $store,
		'Budget: ' . $budget,
		'Timing: ' . $timing,
		'',
		'Message:',
		$message,
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	wp_mail( $to, $subject, implode( "\n", $body ), $headers );

	avonix_contact_redirect( 'sent' );
}
add_action( 'admin_post_nopriv_avonix_contact', 'avonix_handle_contact' );
add_action( 'admin_post_avonix_contact', 'avonix_handle_contact' );

/**
 * Redirect back to the contact section with a status flag.
 *
 * @param string $status 'sent' or 'error'.
 */
function avonix_contact_redirect( $status ) {
	$base = isset( $_POST['_avonix_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['_avonix_redirect'] ) ) : home_url( '/' );
	$url  = add_query_arg( 'avonix', $status, $base ) . '#start';
	wp_safe_redirect( $url );
	exit;
}

/**
 * Show lead detail in the admin (read-only meta box).
 */
function avonix_lead_metabox() {
	add_meta_box(
		'avonix_lead_detail',
		__( 'Lead detail', 'avonix-studio' ),
		'avonix_lead_metabox_render',
		'avonix_lead',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'avonix_lead_metabox' );

/**
 * Render the lead detail meta box.
 *
 * @param WP_Post $post Current lead.
 */
function avonix_lead_metabox_render( $post ) {
	$fields = array(
		'_avonix_name'    => __( 'Name', 'avonix-studio' ),
		'_avonix_email'   => __( 'Email', 'avonix-studio' ),
		'_avonix_store'   => __( 'Store / project', 'avonix-studio' ),
		'_avonix_budget'  => __( 'Budget', 'avonix-studio' ),
		'_avonix_timing'  => __( 'Timing', 'avonix-studio' ),
		'_avonix_message' => __( 'Message', 'avonix-studio' ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		printf(
			'<tr><th style="width:160px;text-align:left;">%s</th><td>%s</td></tr>',
			esc_html( $label ),
			nl2br( esc_html( $value ) )
		);
	}
	echo '</tbody></table>';
}
