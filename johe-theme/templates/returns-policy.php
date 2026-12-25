<?php
/**
 * Template Name: JOHÉ Returns & Exchange Policy
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
wp_register_style( 'johe-returns-policy', false, array(), null );
wp_enqueue_style( 'johe-returns-policy' );
wp_add_inline_style( 'johe-returns-policy', <<<'CSS'
#main .johe-policy { padding-bottom: clamp(42px, 7vw, 92px); }
#main .johe-policy .breadcrumbs { margin-bottom: 4px; }
#main .johe-policy-title {
  max-width: 850px; margin: 0 auto; padding: 20px 0 28px;
  border-bottom: 1px solid var(--line, #e5ded8);
}
#main .johe-policy-title h1 {
  font: 400 clamp(32px, 4.5vw, 54px)/1.12 var(--serif, Georgia, serif);
  letter-spacing: -.025em; color: var(--ink, #211c18); margin: 0;
  overflow-wrap: anywhere;
}
#main .johe-policy-copy {
  max-width: 850px; margin: 0 auto; padding-top: 28px;
  color: var(--ink, #211c18); font: 400 15px/1.8 var(--sans, Arial, sans-serif);
  overflow-wrap: anywhere;
}
#main .johe-policy-copy h2 {
  font: 400 clamp(21px, 2.5vw, 26px)/1.3 var(--serif, Georgia, serif);
  color: var(--brand, #68251b); margin: 32px 0 13px;
  padding-top: 22px; border-top: 1px solid var(--line, #e5ded8);
}
#main .johe-policy-copy h2 u {
  text-decoration-thickness: 1px; text-underline-offset: 4px;
}
#main .johe-policy-copy p { margin: 0 0 15px; }
#main .johe-policy-copy ul {
  list-style: disc; padding-left: 24px; margin: 8px 0 18px;
}
#main .johe-policy-copy li { margin-bottom: 5px; }
#main .johe-policy-copy strong { font-weight: 600; }
#main .johe-policy-copy a {
  color: var(--brand, #68251b); text-decoration: underline; text-underline-offset: 3px;
}
#main .johe-policy-copy p:last-child { margin-bottom: 0; }
@media (max-width: 760px) {
  #main .johe-policy-title { padding: 12px 0 20px; }
  #main .johe-policy-copy { padding-top: 20px; font-size: 14px; line-height: 1.75; }
  #main .johe-policy-copy h2 { margin-top: 24px; padding-top: 18px; }
}
CSS
);
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="bound johe-policy">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( get_the_title() ); ?></span>
		</nav>
		<header class="johe-policy-title">
			<h1><?php echo esc_html( get_the_title() ); ?></h1>
		</header>
		<article class="johe-policy-copy">
			<?php
			if ( post_password_required() ) {
				echo get_the_password_form();
			} else {
				// Keep the published WordPress page editable without rendering legacy builder markup.
				echo wp_kses_post( get_post_field( 'post_content', get_the_ID(), 'raw' ) );
			}
			?>
		</article>
	</section>
	<?php
endwhile;
get_footer();
