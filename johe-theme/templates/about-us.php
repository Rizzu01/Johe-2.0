<?php
/**
 * Template Name: JOHÉ About Us
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	if ( post_password_required() ) {
		echo get_the_password_form();
		continue;
	}
	johe_page_heading( 'About Us', 'A feeling, in silver.', 'Quiet confidence. Personal by nature.', 'Our Story' );
	?>
	<section class="bound johe-about">
		<div class="about-split">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/edit-pendant.webp' ) ); ?>" alt="A silver pendant in a pool of natural light" fetchpriority="high">
			<div>
				<p class="eyebrow">The JOHE philosophy</p>
				<h2>Quiet confidence,<br>engineered in silver.</h2>
				<p>We are drawn to silver for its effortless beauty. JOHE is a design concept inspired by the belief that luxury can feel personal, refined, and comfortable enough to wear every day.</p>
				<p>The original brand’s story is rooted in Jaipur’s jewellery and design traditions. This storefront carries that appreciation for 925 sterling silver into a calmer, more considered shopping experience.</p>
				<a href="<?php echo esc_url( johe_link( 'shop' ) ); ?>" class="text-link">Find your everyday signature <?php johe_icon( 'arrow' ); ?></a>
			</div>
		</div>
		<div class="content-narrow prose">
			<p class="lead">More than jewellery. A way to feel like yourself.</p>
			<p>Our pieces are here for the smallest details and the moments that matter. Explore the shapes, textures and finishes that feel personal to you.</p>
			<h2>Designed around your everyday.</h2>
			<p>From a quiet ring to a statement bracelet, your jewellery should sit comfortably within your own rhythm. Keep it simple, make it expressive, or find your own balance.</p>
		</div>
	</section>
<?php endwhile; get_footer(); ?>
