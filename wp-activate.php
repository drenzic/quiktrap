<?php
/**
 * Confirms that the activation key that is sent in an email after a user signs
 * up for a new site matches the key for that user and then displays confirmation.
 *
 * @package WordPress
 * @since 3.0.0
 */

define( 'WP_INSTALLING', true );

/** Sets up the WordPress Environment. */
// Docker-friendly path resolution - handles containerized environments
$wp_root = __DIR__;
if ( isset( $_ENV['WORDPRESS_ROOT'] ) ) {
	$wp_root = rtrim( $_ENV['WORDPRESS_ROOT'], '/' );
} elseif ( isset( $_SERVER['DOCUMENT_ROOT'] ) && strpos( __DIR__, $_SERVER['DOCUMENT_ROOT'] ) === 0 ) {
	$wp_root = __DIR__;
}

$wp_load_path = $wp_root . '/wp-load.php';
if ( ! file_exists( $wp_load_path ) ) {
	$wp_load_path = __DIR__ . '/wp-load.php';
}
require $wp_load_path;

$wp_blog_header_path = ( defined( 'ABSPATH' ) ? ABSPATH : $wp_root . '/' ) . 'wp-blog-header.php';
if ( ! file_exists( $wp_blog_header_path ) ) {
	$wp_blog_header_path = __DIR__ . '/wp-blog-header.php';
}
require $wp_blog_header_path;

// Redirect non-multisite installations to registration page.
if ( ! is_multisite() ) {
	wp_redirect( wp_registration_url() );
	die();
}

// Define valid error codes that should be displayed to users.
$valid_error_codes = array( 'already_active', 'blog_taken' );

// Get the activation path and cookie name.
$request_uri     = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
$activate_path   = $request_uri ? strtok( $request_uri, '?' ) : '/';
$activate_cookie = 'wp-activate-' . COOKIEHASH;

$key    = '';
$result = null;

// Validate activation key from GET or POST request.
// Prevent CSRF by checking if both GET and POST keys exist but don't match.
if ( isset( $_GET['key'] ) && isset( $_POST['key'] ) && $_GET['key'] !== $_POST['key'] ) {
	wp_die(
		__( 'A key value mismatch has been detected. Please follow the link provided in your activation email.' ),
		__( 'An error occurred during the activation' ),
		array( 'response' => 400 )
	);
} elseif ( ! empty( $_GET['key'] ) ) {
	$key = sanitize_text_field( wp_unslash( $_GET['key'] ) );
} elseif ( ! empty( $_POST['key'] ) ) {
	$key = sanitize_text_field( wp_unslash( $_POST['key'] ) );
}

// Process the activation key.
if ( $key ) {
	$redirect_url = remove_query_arg( 'key' );

	// If we have other query parameters, store key in cookie and redirect to clean URL.
	if ( remove_query_arg( false ) !== $redirect_url ) {
		setcookie( $activate_cookie, $key, 0, $activate_path, COOKIE_DOMAIN, is_ssl(), true );
		wp_safe_redirect( $redirect_url );
		exit;
	} else {
		// Attempt to activate the signup.
		$result = wpmu_activate_signup( $key );
	}
}

// Check for activation key in cookie if not already processed.
if ( null === $result && isset( $_COOKIE[ $activate_cookie ] ) ) {
	$key    = sanitize_text_field( wp_unslash( $_COOKIE[ $activate_cookie ] ) );
	$result = wpmu_activate_signup( $key );
	// Clear the activation cookie.
	setcookie( $activate_cookie, ' ', time() - YEAR_IN_SECONDS, $activate_path, COOKIE_DOMAIN, is_ssl(), true );
}

if ( null === $result || ( is_wp_error( $result ) && 'invalid_key' === $result->get_error_code() ) ) {
	status_header( 404 );
} elseif ( is_wp_error( $result ) ) {
	$error_code = $result->get_error_code();

	if ( ! in_array( $error_code, $valid_error_codes, true ) ) {
		status_header( 400 );
	}
}

nocache_headers();

if ( is_object( $wp_object_cache ) ) {
	$wp_object_cache->cache_enabled = false;
}

// Fix for page title.
$wp_query->is_404 = false;

/**
 * Fires before the Site Activation page is loaded.
 *
 * @since 3.0.0
 */
do_action( 'activate_header' );

/**
 * Adds an action hook specific to this page.
 *
 * Fires on {@see 'wp_head'}.
 *
 * @since MU (3.0.0)
 */
function do_activate_header() {
	/**
	 * Fires within the `<head>` section of the Site Activation page.
	 *
	 * Fires on the {@see 'wp_head'} action.
	 *
	 * @since 3.0.0
	 */
	do_action( 'activate_wp_head' );
}
add_action( 'wp_head', 'do_activate_header' );

/**
 * Loads styles specific to this page.
 *
 * @since MU (3.0.0)
 */
function wpmu_activate_stylesheet() {
	?>
	<style type="text/css">
		.wp-activate-container {
			width: 90%;
			max-width: 600px;
			margin: 2em auto;
			padding: 2em;
			background: #fff;
			border-radius: 8px;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
		}
		.wp-activate-container h2 {
			margin-top: 0;
			color: #23282d;
			font-size: 1.8em;
		}
		.wp-activate-container form {
			margin-top: 2em;
		}
		.wp-activate-container label {
			display: block;
			margin-bottom: 0.5em;
			font-weight: 600;
			color: #23282d;
		}
		#submit, #key {
			width: 100%;
			font-size: 18px;
			padding: 0.75em;
			box-sizing: border-box;
			border: 1px solid #ddd;
			border-radius: 4px;
		}
		#key {
			margin-bottom: 1em;
		}
		#submit {
			background: #0073aa;
			color: #fff;
			border: none;
			cursor: pointer;
			font-weight: 600;
			transition: background 0.2s ease;
		}
		#submit:hover {
			background: #005a87;
		}
		#submit:active {
			background: #004368;
		}
		#language {
			margin-top: 0.5em;
		}
		.wp-activate-container .error {
			background: #f66;
			color: #fff;
			padding: 1em;
			border-radius: 4px;
			margin: 1em 0;
		}
		.wp-activate-container .lead-in {
			font-size: 1.1em;
			line-height: 1.6;
			color: #555;
		}
		.wp-activate-container .view {
			margin-top: 2em;
			padding: 1em;
			background: #f0f0f1;
			border-left: 4px solid #0073aa;
			border-radius: 4px;
		}
		#signup-welcome {
			background: #f0f0f1;
			padding: 1.5em;
			border-radius: 4px;
			margin: 1.5em 0;
		}
		#signup-welcome p {
			margin: 0.5em 0;
			font-size: 1.1em;
		}
		span.h3 {
			padding: 0 8px 0 0;
			font-size: 1em;
			font-weight: 700;
			color: #23282d;
		}
		@media screen and (max-width: 768px) {
			.wp-activate-container {
				width: 95%;
				padding: 1.5em;
				margin: 1em auto;
			}
			#submit, #key {
				font-size: 16px;
			}
		}
	</style>
	<?php
}
add_action( 'wp_head', 'wpmu_activate_stylesheet' );
add_action( 'wp_head', 'wp_strict_cross_origin_referrer' );
add_filter( 'wp_robots', 'wp_robots_sensitive_page' );

get_header( 'wp-activate' );

$blog_details = get_site();
?>

<div id="signup-content" class="widecolumn">
	<div class="wp-activate-container">
	<?php if ( ! $key ) { ?>

		<h2><?php _e( 'Activation Key Required' ); ?></h2>
		<form name="activateform" id="activateform" method="post" action="<?php echo esc_url( network_site_url( $blog_details->path . 'wp-activate.php' ) ); ?>">
			<?php
			// Add nonce field for security.
			wp_nonce_field( 'activate-key', '_wpnonce_activate' );
			?>
			<p>
				<label for="key"><?php _e( 'Activation Key:' ); ?></label>
				<input type="text" name="key" id="key" value="" size="50" maxlength="60" autofocus="autofocus" autocomplete="off" required />
			</p>
			<p class="submit">
				<input id="submit" type="submit" name="Submit" class="submit" value="<?php esc_attr_e( 'Activate' ); ?>" />
			</p>
		</form>

		<?php
	} else {
		if ( is_wp_error( $result ) && in_array( $result->get_error_code(), $valid_error_codes, true ) ) {
			$signup = $result->get_error_data();
			?>
			<h2><?php _e( 'Your account is now active!' ); ?></h2>
			<?php
			echo '<p class="lead-in">';
			if ( '' === $signup->domain . $signup->path ) {
				printf(
					/* translators: 1: Login URL, 2: Username, 3: User email address, 4: Lost password URL. */
					__( 'Your account has been activated. You may now <a href="%1$s">log in</a> to the site using your chosen username of &#8220;%2$s&#8221;. Please check your email inbox at %3$s for your password and login instructions. If you do not receive an email, please check your junk or spam folder. If you still do not receive an email within an hour, you can <a href="%4$s">reset your password</a>.' ),
					esc_url( network_site_url( $blog_details->path . 'wp-login.php', 'login' ) ),
					esc_html( $signup->user_login ),
					esc_html( $signup->user_email ),
					esc_url( wp_lostpassword_url() )
				);
			} else {
				// Build the site URL with proper protocol detection.
				$site_url_full = ( is_ssl() ? 'https://' : 'http://' ) . $signup->domain . $blog_details->path;
				printf(
					/* translators: 1: Site URL, 2: Username, 3: User email address, 4: Lost password URL. */
					__( 'Your site at %1$s is active. You may now log in to your site using your chosen username of &#8220;%2$s&#8221;. Please check your email inbox at %3$s for your password and login instructions. If you do not receive an email, please check your junk or spam folder. If you still do not receive an email within an hour, you can <a href="%4$s">reset your password</a>.' ),
					sprintf( '<a href="%1$s">%2$s</a>', esc_url( $site_url_full ), esc_html( $signup->domain . $blog_details->path ) ),
					esc_html( $signup->user_login ),
					esc_html( $signup->user_email ),
					esc_url( wp_lostpassword_url() )
				);
			}
			echo '</p>';
		} elseif ( null === $result || is_wp_error( $result ) ) {
			?>
			<h2><?php _e( 'An error occurred during the activation' ); ?></h2>
			<div class="error">
			<?php if ( is_wp_error( $result ) ) : ?>
				<p><?php echo esc_html( $result->get_error_message() ); ?></p>
			<?php else : ?>
				<p><?php _e( 'The activation key you provided is invalid or has expired. Please check your email for the correct activation link, or contact the site administrator for assistance.' ); ?></p>
			<?php endif; ?>
			</div>
			<?php
		} else {
			$url  = isset( $result['blog_id'] ) ? esc_url( get_home_url( (int) $result['blog_id'] ) ) : '';
			$user = get_userdata( (int) $result['user_id'] );
			?>
			<h2><?php _e( 'Your account is now active!' ); ?></h2>

			<div id="signup-welcome">
				<p><span class="h3"><?php _e( 'Username:' ); ?></span> <?php echo esc_html( $user->user_login ); ?></p>
				<p><span class="h3"><?php _e( 'Password:' ); ?></span> <?php echo esc_html( $result['password'] ); ?></p>
			</div>

			<p class="lead-in">
				<?php _e( 'Please save your password in a secure location. You will need it to log in.' ); ?>
			</p>

			<?php
			if ( $url && network_home_url( '', 'http' ) !== $url ) :
				switch_to_blog( (int) $result['blog_id'] );
				$login_url = wp_login_url();
				restore_current_blog();
				?>
				<p class="view">
				<?php
					/* translators: 1: Site URL, 2: Login URL. */
					printf( __( 'Your account is now activated. <a href="%1$s">View your site</a> or <a href="%2$s">Log in</a>' ), esc_url( $url ), esc_url( $login_url ) );
				?>
				</p>
			<?php else : ?>
				<p class="view">
				<?php
					printf(
						/* translators: 1: Login URL, 2: Network home URL. */
						__( 'Your account is now activated. <a href="%1$s">Log in</a> or go back to the <a href="%2$s">homepage</a>.' ),
						esc_url( network_site_url( $blog_details->path . 'wp-login.php', 'login' ) ),
						esc_url( network_home_url( $blog_details->path ) )
					);
				?>
				</p>
				<?php
				endif;
		}
	}
	?>
	</div>
</div>
<?php
get_footer( 'wp-activate' );
