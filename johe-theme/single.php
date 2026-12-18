<?php get_header(); while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'bound' ); ?>>
<header class="page-title"><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h1><?php the_title(); ?></h1></header>
<div class="page-section prose"><?php the_post_thumbnail( 'large' ); the_content(); wp_link_pages(); ?></div>
</article>
<?php endwhile; get_footer(); ?>
