<?php
defined('ABSPATH') || exit;
get_header();
johe_page_heading('FAQs','A little clarity.','The details that make choosing your silver easier.','Frequently Asked Questions');
$faqs = array(
'What is the jewellery made from?' => 'The published catalog describes 925 sterling silver. Refer to each product’s specifications for its finish, stone and other details.',
'How should I care for silver?' => 'Keep it dry and away from fragrance, lotions and chemicals. Store each piece separately. Natural tarnishing is a characteristic of silver.',
'How long does delivery take?' => 'The published delivery policy estimates dispatch within 2 business days, followed by around 4–5 business days in transit within India. Courier and location can affect timings.',
'Can I return a piece?' => 'The dedicated returns policy allows eligible requests within 48 hours of delivery. Items must be unused and in original packaging. A continuous unboxing video is required. Earrings are excluded unless damaged, defective or incorrect. Read the full Refund Policy for conditions.',
'How do I track an order?' => 'Use the Track Your Order page with your order number and billing email.',
'Which payment methods are available?' => 'Available payment methods are shown at checkout.',
'Can I exchange a ring for another size?' => 'The published return policy permits one eligible exchange per order, subject to availability. Check the full policy and the product’s size information.',
'Will my wishlist be saved?' => 'Save your favourite pieces using the heart icon and view them on your Wishlist page.'
);
?>
<section class="bound page-section"><div class="content-narrow faq">
<?php foreach($faqs as $q=>$a): ?><details><summary><?php echo esc_html($q); ?></summary><p><?php echo esc_html($a); ?></p></details><?php endforeach; ?>
<a class="button" style="margin-top:25px" href="<?php echo esc_url(johe_link('contact')); ?>">We’re here to help <?php johe_icon('arrow'); ?></a>
</div></section>
<?php get_footer(); ?>
