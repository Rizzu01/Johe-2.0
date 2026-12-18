<?php get_header(); ?>
<section class="section bound"><div class="page-title"><h1><?php
if ( is_search() ) {
	echo esc_html( 'Results for “' . get_search_query( false ) . '”' );
} elseif ( is_archive() ) {
	the_archive_title();
} else {
	echo 'The JOHE Journal';
}
?></h1></div>
<?php johe_archive(); ?></section>
<?php get_footer(); ?>
