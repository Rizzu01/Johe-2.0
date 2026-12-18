<?php
/** WooCommerce myaccount/form-login.php presentation, based on API version 9.9.0. */
defined( 'ABSPATH' ) || exit;
$signup = johe_register_mode();
$login  = wc_get_page_permalink( 'myaccount' );
$create = add_query_arg( 'mode', 'register', $login );
$allow  = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
do_action( 'woocommerce_before_customer_login_form' );
if ( $allow ) : ?>
	<nav class="auth-tabs" aria-label="Account options">
		<a href="<?php echo esc_url( $login ); ?>" <?php if ( ! $signup ) { echo 'class="active" aria-current="page"'; } ?>>Sign in</a>
		<a href="<?php echo esc_url( $create ); ?>" <?php if ( $signup ) { echo 'class="active" aria-current="page"'; } ?>>Create account</a>
	</nav>
<?php endif; ?>
<?php if ( ! $signup ) : ?>
	<form class="auth-form woocommerce-form woocommerce-form-login login" method="post">
		<?php do_action( 'woocommerce_login_form_start' ); ?>
		<label class="field" for="username">Email address or username
			<input id="username" class="input-text" name="username" type="text" value="<?php echo esc_attr( johe_input( 'username' ) ); ?>" placeholder="you@example.com" required autocomplete="username">
		</label>
		<label class="field" for="password">Password
			<input id="password" class="input-text" type="password" name="password" required autocomplete="current-password">
		</label>
		<?php do_action( 'woocommerce_login_form' ); ?>
		<div class="form-footer">
			<label><input name="rememberme" type="checkbox" id="rememberme" value="forever"> Remember me</label>
			<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>">Forgot password?</a>
		</div>
		<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
		<button class="button full woocommerce-form-login__submit" type="submit" name="login" value="Sign in">Sign in <?php johe_icon( 'arrow' ); ?></button>
		<?php do_action( 'woocommerce_login_form_end' ); ?>
	</form>
	<?php if ( $allow ) : ?><p class="auth-foot">New to JOHE? <a href="<?php echo esc_url( $create ); ?>">Create an account</a></p><?php endif; ?>
<?php else : ?>
	<form class="auth-form woocommerce-form woocommerce-form-register register" method="post" <?php do_action( 'woocommerce_register_form_tag' ); ?>>
		<?php do_action( 'woocommerce_register_form_start' ); ?>
		<label class="field" for="johe-name">Your name
			<input type="text" id="johe-name" name="johe_name" maxlength="60" value="<?php echo esc_attr( johe_input( 'johe_name' ) ); ?>" required autocomplete="name">
		</label>
		<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
			<label class="field" for="reg_username">Username
				<input class="input-text" type="text" id="reg_username" name="username" value="<?php echo esc_attr( johe_input( 'username' ) ); ?>" required autocomplete="username">
			</label>
		<?php endif; ?>
		<label class="field" for="reg_email">Email address
			<input class="input-text" type="email" id="reg_email" name="email" placeholder="you@example.com" value="<?php echo esc_attr( johe_input( 'email' ) ); ?>" required autocomplete="email">
		</label>
		<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
			<label class="field" for="reg_password">Password
				<input class="input-text" type="password" name="password" id="reg_password" required autocomplete="new-password">
			</label>
		<?php else : ?>
			<p class="form-footer">We’ll email you a link to set your password.</p>
		<?php endif; ?>
		<?php do_action( 'woocommerce_register_form' ); ?>
		<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
		<button class="button full woocommerce-form-register__submit" type="submit" name="register" value="Register">Create account <?php johe_icon( 'arrow' ); ?></button>
		<?php do_action( 'woocommerce_register_form_end' ); ?>
	</form>
	<p class="auth-foot">Already part of JOHE? <a href="<?php echo esc_url( $login ); ?>">Sign in</a></p>
<?php endif; do_action( 'woocommerce_after_customer_login_form' ); ?>
