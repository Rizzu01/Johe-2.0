<?php
defined('ABSPATH') || exit;
get_header();
johe_page_heading('The Journal','The JOHE Journal','Silver, style, and the small things that make a difference.','Notes from JOHE');
$edits = array(
 array('how-to-start-your-own-meaningful-jewelry-collection','A collection that tells your story.','Personal style','edit-pendant.webp'),
 array('how-to-choose-the-perfect-earrings-for-your-face-shape','Find your kind of earrings.','The styling notes','edit-earrings.webp'),
 array('the-one-piece-of-jewelry-that-instantly-elevates-any-outfit','The everyday, elevated.','Everyday rituals','edit-ring.webp')
);
$featured = array();
?>
<section class="bound page-section journal-page">
<div class="journal-grid">
<?php foreach($edits as [$slug,$title,$kicker,$image]):
$post_item = get_page_by_path($slug, OBJECT, 'post');
if (!$post_item || 'publish' !== $post_item->post_status) continue;
$featured[] = $post_item->ID;
$url = get_permalink($post_item);
?>
<article class="journal-card"><a href="<?php echo esc_url($url); ?>"><img src="<?php echo esc_url(get_theme_file_uri('assets/'.$image)); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy"></a><div><p class="eyebrow"><?php echo esc_html($kicker); ?></p><h3><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a></h3><a class="text-link" href="<?php echo esc_url($url); ?>">Read the story <?php johe_icon('arrow'); ?></a></div></article>
<?php endforeach; ?>
</div>
<?php $archive = new WP_Query(array('post_type'=>'post','post_status'=>'publish','post__not_in'=>$featured,'posts_per_page'=>12,'paged'=>max(1,get_query_var('paged'),get_query_var('page'))));
if ($archive->have_posts()): ?>
<div class="content-narrow"><h2 style="margin-bottom:20px">From the archive</h2>
<?php while($archive->have_posts()): $archive->the_post(); ?><p style="margin:18px 0"><a class="text-link" href="<?php the_permalink(); ?>"><?php the_title(); ?> <?php johe_icon('arrow'); ?></a></p><?php endwhile; ?>
<?php echo wp_kses_post(paginate_links(array('total'=>$archive->max_num_pages,'current'=>max(1,get_query_var('paged'),get_query_var('page'))))); ?>
</div><?php endif; wp_reset_postdata(); ?>
</section>
<?php get_footer(); ?>
