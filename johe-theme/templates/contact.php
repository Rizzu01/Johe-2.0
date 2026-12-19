<?php
defined( 'ABSPATH' ) || exit;
get_header();
johe_page_heading( 'Contact', 'A little help, whenever.', 'For questions about sizing, styling, or the pieces you love.', 'Contact JOHE' );
?>
<section class="bound">
<div class="contact-layout">
<div class="contact-details">
<h2>Let’s talk silver.</h2>
<p>Find answers to common questions in our care guide and FAQs, or get in touch with our team.</p>
<p>Monday–Saturday<br>10:00 AM–6:00 PM IST</p>
<p><a href="mailto:hello@johe.in">hello@johe.in</a><br><a href="https://wa.me/919251163122" target="_blank" rel="noopener noreferrer">+91 9251163122</a></p>
<a class="text-link" href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Read the FAQs →</a>
</div>
<form id="contact-form">
<div class="form-grid">
<label class="field">Your name<input name="name" placeholder="Your name" required autocomplete="name"></label>
<label class="field">Email address<input type="email" name="email" placeholder="you@example.com" required autocomplete="email"></label>
<label class="field span-all">What can we help with?<select name="subject"><option>Sizing &amp; styling</option><option>Order help</option><option>Returns &amp; exchanges</option><option>Something else</option></select></label>
<label class="field span-all">Order number (optional)<input name="order" placeholder="Order number"></label>
<label class="field span-all">Your message<textarea name="message" placeholder="Tell us a little more…" required minlength="10"></textarea></label>
<button class="button span-all" type="submit">Open email draft →</button>
</div>
<p class="field-hint">Opens your email app with your message. Nothing is sent automatically.</p>
</form>
<script>
document.getElementById('contact-form').addEventListener('submit',function(e){
 e.preventDefault();
 const d=new FormData(this);
 const body=['Name: '+d.get('name'),'Email: '+d.get('email'),'Order: '+d.get('order'),'',''+d.get('message')].join('\n');
 window.location.href='mailto:hello@johe.in?subject='+encodeURIComponent(d.get('subject'))+'&body='+encodeURIComponent(body);
});
</script>
</div>
</section>
<?php get_footer(); ?>
