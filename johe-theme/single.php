<?php get_header(); while ( have_posts() ) : the_post();
$journal_url = get_option('page_for_posts') ? get_permalink(get_option('page_for_posts')) : home_url('/blog/');
$cats = get_the_category();
$protected = post_password_required();
$minutes = max(1, (int) ceil(str_word_count(wp_strip_all_tags(strip_shortcodes(get_the_content()))) / 220));
?>
<nav class="breadcrumbs bound" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span><a href="<?php echo esc_url($journal_url); ?>">The Journal</a><span>/</span><span aria-current="page"><?php the_title(); ?></span></nav>
<article <?php post_class('bound johe-journal-article'); ?>>
<header class="page-title journal-article-heading">
<p class="eyebrow"><?php echo esc_html($cats ? $cats[0]->name : 'Notes from JOHE'); ?></p>
<h1><?php the_title(); ?></h1>
<?php if (!$protected && has_excerpt()): ?><p class="journal-intro"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
<p class="journal-meta"><?php echo esc_html(get_the_date()); ?><?php if(!$protected): ?> · <?php echo esc_html($minutes); ?> min read<?php endif; ?></p>
</header>
<?php if (!$protected && has_post_thumbnail()): ?><figure class="journal-article-hero"><?php the_post_thumbnail('full',array('fetchpriority'=>'high')); ?></figure><?php endif; ?>
<div class="journal-reading-layout">
<div class="journal-article-body prose"><?php the_content(); wp_link_pages(); ?></div>
<?php if (!$protected): ?><aside class="journal-article-aside"><p class="eyebrow">The JOHE Journal</p><p>Silver, style, and the small things that make a difference.</p><a class="text-link" href="<?php echo esc_url($journal_url); ?>">Explore all stories <?php johe_icon('arrow'); ?></a><div class="journal-share"><p class="eyebrow">Share this story</p><a href="<?php echo esc_url('https://wa.me/?text='.rawurlencode(get_the_title().' '.get_permalink())); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a><a href="<?php echo esc_url('mailto:?subject='.rawurlencode(get_the_title()).'&body='.rawurlencode(get_permalink())); ?>">Email</a></div></aside><?php endif; ?>
</div>
<?php if (!$protected): ?>
<div class="journal-article-end"><a class="text-link" href="<?php echo esc_url($journal_url); ?>">Back to the Journal <?php johe_icon('arrow'); ?></a><a class="button" href="<?php echo esc_url(johe_link('shop')); ?>">Explore the collection <?php johe_icon('arrow'); ?></a></div>
<?php $related_args=array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>3,'post__not_in'=>array(get_the_ID()),'ignore_sticky_posts'=>true); if($cats) $related_args['category__in']=wp_list_pluck($cats,'term_id'); $related=new WP_Query($related_args); if($related->have_posts()): ?>
<section class="section journal-related"><div class="section-head"><div><p class="eyebrow">More from JOHE</p><h2>Continue reading.</h2></div></div><div class="journal-grid">
<?php while($related->have_posts()): $related->the_post(); $related_cats=get_the_category(); ?>
<article class="journal-card"><a href="<?php the_permalink(); ?>"><?php if(has_post_thumbnail()) the_post_thumbnail('large',array('loading'=>'lazy')); ?></a><div><p class="eyebrow"><?php echo esc_html($related_cats?$related_cats[0]->name:'Notes from JOHE'); ?></p><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><a class="text-link" href="<?php the_permalink(); ?>">Read the story <?php johe_icon('arrow'); ?></a></div></article>
<?php endwhile; ?></div></section><?php endif; wp_reset_postdata(); endif; ?>
</article>
<?php endwhile; get_footer(); ?>
