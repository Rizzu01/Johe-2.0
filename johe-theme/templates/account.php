<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	if ( post_password_required() ) {
		echo get_the_password_form();
		continue;
	}
	$reset = is_wc_endpoint_url( 'lost-password' );
	$preview = current_user_can( 'manage_options' ) && '/venture' === untrailingslashit( dirname( wp_parse_url( admin_url( 'admin.php' ), PHP_URL_PATH ), 2 ) ) && '1' === johe_param( 'auth_preview' ) && ! is_wc_endpoint_url();
	$guest = ! is_user_logged_in() || $preview;
	if ( $reset ) {
		johe_page_heading( 'Reset Password', 'Find your way back.', '', 'Reset Password', true );
	} elseif ( $guest ) {
		johe_page_heading( 'My Account', johe_register_mode() ? 'Make yourself at home.' : 'Welcome back.', 'A little space for the things you love.', 'Your JOHE' );
	} else {
		johe_page_heading( 'My Account', 'Your JOHE.', '', 'My account' );
	}
	?>
	<section class="bound johe-account<?php echo $guest && ! $reset ? ' johe-auth-editorial' : ''; ?>">
		<?php if ( $guest && ! $reset ) : ?><div class="johe-auth-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/edit-earrings.webp' ) ); ?>" alt="" /></div><?php endif; ?>
		<div class="<?php echo $guest || $reset ? 'auth-wrap' : 'account-area'; ?>">
		<?php
		add_filter( 'wc_get_template', 'johe_account_template', 100, 2 );
		try {
			if ( $preview ) {
				$signup = 'register' === johe_param( 'mode' );
				$base = add_query_arg( array( 'page_id' => wc_get_page_id( 'myaccount' ), 'auth_preview' => '1' ), site_url( '/index.php' ) );
				?>
				<p role="status">Admin preview — forms are disabled.</p>
				<nav class="auth-tabs" aria-label="Account preview">
					<a class="<?php echo $signup ? '' : 'active'; ?>" href="<?php echo esc_url( $base ); ?>">Sign in</a>
					<a class="<?php echo $signup ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'mode', 'register', $base ) ); ?>">Create account</a>
				</nav>
				<div class="auth-form">
					<?php if ( $signup ) : ?><label class="field">Full name<input disabled placeholder="Your name"></label><?php endif; ?>
					<label class="field">Email address<input disabled type="email" placeholder="you@example.com"></label>
					<?php if ( $signup ) : ?><label class="field">Mobile number<input disabled type="tel" placeholder="Your mobile number"></label><?php endif; ?>
					<label class="field">Password<input disabled type="password" placeholder="Password"></label>
					<button class="button full" type="button" disabled><?php echo $signup ? 'Create account' : 'Sign in'; ?></button>
					<button class="button outline full" type="button" disabled>Continue with Email OTP</button>
					<button class="button outline full" type="button" disabled>Continue with Google</button>
					<p class="auth-foot">Continue as Guest</p>
					<p class="auth-foot"><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Exit preview</a></p>
				</div>
				<?php
			} else {
				echo do_shortcode( '[woocommerce_my_account]' );
			}
		} finally {
			remove_filter( 'wc_get_template', 'johe_account_template', 100 );
		}
		if ( $reset ) : ?>
			<p class="auth-foot"><a href="<?php echo esc_url( johe_link( 'my-account' ) ); ?>">Back to my account</a></p>
		<?php endif; ?>
		</div>
	</section>
<?php endwhile; get_footer(); ?>
