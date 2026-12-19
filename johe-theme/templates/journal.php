<?php
defined('ABSPATH') || exit;
get_header();
johe_page_heading('The Journal','The JOHE Journal','Silver, style, and the small things that make a difference.','Notes from JOHE');
$base = get_option('page_for_posts') ? get_permalink(get_option('page_for_posts')) : home_url('/blog/');
$cats = get_categories(array('hide_empty'=>true));
$selected = isset($_GET['journal_category']) && is_string($_GET['journal_category']) ? sanitize_title(wp_unslash($_GET['journal_category'])) : '';
$term = $selected ? get_category_by_slug($selected) : false;
if (!$term) $selected = '';
$paged = max(1, get_query_var('paged'), get_query_var('page'));
$args = array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>9,'paged'=>$paged,'ignore_sticky_posts'=>true);
if ($term) $args['cat'] = $term->term_id;
$journal = new WP_Query($args);
?>
<section class="bound page-section journal-page johe-editorial-journal">
<nav class="journal-topics" aria-label="Journal categories">
<a href="<?php echo esc_url($base); ?>" <?php if(!$selected) echo 'aria-current="page"'; ?>>All stories</a>
<?php foreach($cats as $cat): ?>
<a href="<?php echo esc_url(add_query_arg('journal_category',$cat->slug,$base)); ?>" <?php if($selected===$cat->slug) echo 'aria-current="page"'; ?>><?php echo esc_html($cat->name); ?></a>
<?php endforeach; ?>
</nav>
<?php if(!$selected && 1===$paged && $journal->have_posts()): $journal->the_post(); $categories=get_the_category(); ?>
<article class="journal-feature">
<a class="journal-feature-image" href="<?php the_permalink(); ?>"><?php if(has_post_thumbnail()) the_post_thumbnail('large'); ?></a>
<div class="journal-feature-copy"><p class="eyebrow">Featured story<?php if($categories) echo ' · '.esc_html($categories[0]->name); ?></p>
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()),35)); ?></p>
<a class="text-link" href="<?php the_permalink(); ?>">Read the story <?php johe_icon('arrow'); ?></a></div>
</article>
<?php endif; ?>
<div class="section-head journal-list-heading"><div><p class="eyebrow">Notes on silver &amp; style</p><h2><?php echo esc_html($term ? $term->name : 'Latest stories'); ?></h2></div><span><?php echo absint($journal->found_posts); ?> stories</span></div>
<div class="journal-grid">
<?php while($journal->have_posts()): $journal->the_post(); $categories=get_the_category(); ?>
<article class="journal-card"><a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>"><?php if(has_post_thumbnail()) the_post_thumbnail('large',array('loading'=>'lazy')); ?></a>
<div><p class="eyebrow"><?php echo esc_html($categories ? $categories[0]->name : 'Notes from JOHE'); ?></p>
<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<p class="journal-excerpt"><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()),20)); ?></p>
<a class="text-link" href="<?php the_permalink(); ?>">Read the story <?php johe_icon('arrow'); ?></a></div></article>
<?php endwhile; ?>
</div>
<?php if(!$journal->post_count): ?><p>New stories are coming soon.</p><?php endif; ?>
<nav class="journal-archive-link" aria-label="Journal pages"><?php echo wp_kses_post(paginate_links(array('total'=>$journal->max_num_pages,'current'=>$paged,'add_args'=>$selected?array('journal_category'=>$selected):false))); ?></nav>
<?php wp_reset_postdata(); ?>
</section>
<?php get_footer(); ?>
