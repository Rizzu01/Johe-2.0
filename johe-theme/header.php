<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#5e2316">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); $count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
<a href="#main" class="skip">Skip to content</a>
<header class="header" id="header">
<div class="masthead bound">
<button class="mobile-toggle icon-button" data-open="menu" aria-label="Open navigation">
<?php johe_icon( 'menu' ); ?>
</button>
<button class="header-search" data-open="search">
<?php johe_icon( 'search' ); ?>
<span>Find your silver</span>
</button>
<a class="wordmark" href="<?php echo esc_url( johe_link( '' ) ); ?>" aria-label="JOHE home">
<img src="<?php echo esc_url( wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) ?: get_theme_file_uri( 'assets/johe-logo.webp' ) ); ?>" alt="" width="426" height="396">
</a>
<div class="header-actions">
<button class="icon-button mobile-search" data-open="search" aria-label="Search jewellery">
<?php johe_icon( 'search' ); ?>
</button>
<a class="icon-button account-icon" href="<?php echo esc_url( johe_link( 'my-account' ) ); ?>" aria-label="My account">
<?php johe_icon( 'person' ); ?>
</a>
<?php if ( johe_wishlist() ) : ?>
<a class="icon-button header-wishlist" href="<?php echo esc_url( johe_link( 'wishlist' ) ); ?>" aria-label="Wishlist">
<?php johe_icon( 'heart' ); ?>
<?php $wish_count = absint( WPCleverWoosw::get_count() ); ?>
<span class="count" data-wish-count <?php echo $wish_count ? '' : 'hidden'; ?>><?php echo $wish_count; ?></span>
</a>
<?php endif; ?>
<button class="icon-button" data-open="bag" aria-label="Shopping bag, <?php echo absint( $count ); ?> items">
<?php johe_icon( 'bag' ); ?>
<span class="count" id="bag-count">
<?php echo absint( $count ); ?>
</span>
</button>
</div>
</div>
<nav class="main-nav" aria-label="Main navigation">
<a href="<?php echo esc_url( johe_link( '' ) ); ?>">Home</a>
<div class="mega">
<button class="mega-toggle" aria-expanded="false" aria-controls="mega-menu">Store <?php johe_icon( 'down' ); ?>
</button>
<div class="mega-menu" id="mega-menu" hidden>
<div>
<h3>The silver edit</h3>
<a href="<?php echo esc_url( johe_link( 'product-category/new-arrivals' ) ); ?>">New Arrivals</a>
<a class="nav-shop" href="<?php echo esc_url( johe_link( 'shop' ) ); ?>">Shop all products <?php johe_icon( 'arrow' ); ?>
</a>
</div>
<div>
<h3>
<a href="<?php echo esc_url( johe_link( 'product-category/men' ) ); ?>">Men</a>
</h3>
<?php johe_store_links( 'men' ); ?>
</div>
<div>
<h3>
<a href="<?php echo esc_url( johe_link( 'product-category/women' ) ); ?>">Women</a>
</h3>
<?php johe_store_links( 'women' ); ?>
</div>
</div>
</div>
<a class="nav-about" href="<?php echo esc_url( johe_link( 'about-us' ) ); ?>">About Us</a>
<a class="nav-contact" href="<?php echo esc_url( johe_link( 'contact' ) ); ?>">Contact</a>
</nav>
</header>
<main id="main" tabindex="-1">
