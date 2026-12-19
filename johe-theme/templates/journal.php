<?php
defined('ABSPATH') || exit;
get_header();
johe_page_heading('The Journal','The JOHE Journal','Silver, style, and the small things that make a difference.','Notes from JOHE');
$paged = max(1, get_query_var('paged'), get_query_var('page'));
$journal = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>9,'paged'=>$paged));
?>
<section class="bound page-section journal-page">
<div class="journal-grid">
<?php while($journal->have_posts()): $journal->the_post();
$categories = get_the_category();
?>
<article class="journal-card">
<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
<?php if(has_post_thumbnail()): the_post_thumbnail('large',array('loading'=>'lazy')); else: ?>
<div class="journal-image-placeholder" aria-hidden="true" style="width:100%;height:100%;background:#f5eee9"></div>
<?php endif; ?>
</a>
<div><p class="eyebrow"><?php echo esc_html($categories ? $categories[0]->name : 'Notes from JOHE'); ?></p>
<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<a class="text-link" href="<?php the_permalink(); ?>">Read the story <?php johe_icon('arrow'); ?></a></div>
</article>
<?php endwhile; ?>
</div>
<?php if(!$journal->post_count): ?><p class="content-narrow">New stories are coming soon.</p><?php endif; ?>
<nav class="journal-archive-link" aria-label="Journal pages"><?php echo wp_kses_post(paginate_links(array('total'=>$journal->max_num_pages,'current'=>$paged))); ?></nav>
<?php wp_reset_postdata(); ?>
</section>
<?php get_footer(); ?>
