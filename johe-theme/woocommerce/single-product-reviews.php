<?php
defined('ABSPATH') || exit;
global $product;
if (!comments_open()) return;
?>
<div id="reviews" class="woocommerce-Reviews johe-clean-reviews">
<div id="comments">
<p class="eyebrow">Your experience, in your words</p>
<h2 class="woocommerce-Reviews-title">Reviews</h2>
<p class="johe-review-summary"><?php echo esc_html($product->get_review_count() ? $product->get_average_rating().' / 5 · '.$product->get_review_count().' reviews' : 'No reviews yet. Share your experience with this piece.'); ?></p>
<?php
$reviews = get_comments(array('post_id'=>$product->get_id(),'status'=>'approve','type'=>'review','orderby'=>'comment_date_gmt','order'=>'DESC'));
if($reviews): ?>
<div class="johe-review-scroll" tabindex="0" aria-label="Customer reviews">
<?php foreach($reviews as $review): $rating = (int)get_comment_meta($review->comment_ID,'rating',true); ?>
<article class="johe-review-entry"><div class="johe-review-meta"><strong><?php echo esc_html(get_comment_author($review)); ?></strong><time><?php echo esc_html(get_comment_date('', $review)); ?></time></div>
<?php if($rating): ?><p class="johe-review-stars" aria-label="<?php echo esc_attr($rating.' out of 5 stars'); ?>"><?php echo esc_html(str_repeat('★',min(5,$rating)).str_repeat('☆',max(0,5-$rating))); ?></p><?php endif; ?>
<div class="johe-review-text"><?php echo wp_kses_post(wpautop(get_comment_text($review))); ?></div></article>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<div id="review_form_wrapper"><div id="review_form">
<?php if ('yes' === get_option('woocommerce_review_rating_verification_required') && !wc_customer_bought_product('',get_current_user_id(),$product->get_id())): ?>
<p>Only verified customers who purchased this product may leave a review.</p>
<?php else:
$commenter=wp_get_current_commenter();
$required=get_option('require_name_email');
$fields=array(
'author'=>'<p class="comment-form-author"><label for="author">Your name</label><input id="author" name="author" autocomplete="name" value="'.esc_attr($commenter['comment_author']).'" '.($required?'required':'').'></p>',
'email'=>'<p class="comment-form-email"><label for="email">Your email</label><input type="email" id="email" name="email" autocomplete="email" value="'.esc_attr($commenter['comment_author_email']).'" '.($required?'required':'').'></p>'
);
$rating_field='';
if(wc_review_ratings_enabled()){
$rating_field='<fieldset class="johe-rating-choices"><legend>Your rating</legend>';
for($i=1;$i<=5;$i++) $rating_field.='<label><input type="radio" name="rating" value="'.$i.'" '.(wc_review_ratings_required()?'required':'').'><span>'.$i.' ★</span></label>';
$rating_field.='</fieldset>';
}
$args=array('title_reply'=>'Write a review','title_reply_to'=>'Reply to %s','comment_notes_before'=>'<p class="johe-review-note">Your review will be submitted for moderation.</p>','comment_notes_after'=>'','fields'=>$fields,'comment_field'=>$rating_field.'<p class="comment-form-comment"><label for="comment">Your review</label><textarea id="comment" name="comment" rows="5" required></textarea></p>','label_submit'=>'Submit review','class_submit'=>'submit button');
comment_form(apply_filters('woocommerce_product_review_comment_form_args',$args));
endif; ?>
</div></div>
</div>
<script>
(function(){var list=document.querySelector('.johe-review-scroll');if(!list)return;function size(){var rows=list.querySelectorAll('.johe-review-entry');if(rows.length>3){list.style.maxHeight=(rows[2].offsetTop+rows[2].offsetHeight-rows[0].offsetTop)+'px';}else{list.style.maxHeight='none';}}size();if(window.ResizeObserver){var ro=new ResizeObserver(size);Array.from(list.children).slice(0,3).forEach(function(el){ro.observe(el);});}window.addEventListener('resize',size);})();
</script>
