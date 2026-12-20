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
	$guest = ! is_user_logged_in();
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
			echo do_shortcode( '[woocommerce_my_account]' );
		} finally {
			remove_filter( 'wc_get_template', 'johe_account_template', 100 );
		}
		if ( $reset ) : ?>
			<p class="auth-foot"><a href="<?php echo esc_url( johe_link( 'my-account' ) ); ?>">Back to my account</a></p>
		<?php endif; ?>
		</div>
	</section>
<?php endwhile; get_footer(); ?>
