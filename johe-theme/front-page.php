<?php get_header(); ?>
<section class="hero">
    <?php foreach ( array(
	array( 'hero-2.webp', 'Portrait featuring an Aurelle pavé earring and Atlas ring', 1672 ),
	array( 'hero-crystal-frame.webp', 'Portrait featuring a rectangular Crystal Frame Hoop earring', 1671 ),
	array( 'hero-flutter-bloom.webp', 'Portrait featuring the pink butterfly pendant and matching stud from the Flutter Bloom Pendant Set', 1672 ),
) as $i => [ $file, $alt, $width ] ) :
	$photo = get_theme_mod( 'johe_hero' . ( $i + 1 ) );
	$attrs = array( 'class' => 'hero-photo' . ( $i ? '' : ' is-active' ), 'fetchpriority' => $i ? 'low' : 'high', 'aria-hidden' => $i ? 'true' : 'false', 'loading' => 'eager' );
	if ( $photo ) {
		echo wp_get_attachment_image( $photo, 'full', false, $attrs );
	} else { ?>
	<img class="<?php echo esc_attr( $attrs['class'] ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/' . $file ) ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="<?php echo absint( $width ); ?>" height="941" fetchpriority="<?php echo esc_attr( $attrs['fetchpriority'] ); ?>" aria-hidden="<?php echo esc_attr( $attrs['aria-hidden'] ); ?>">
	<?php } endforeach; ?>
    <div class="hero-content bound">
      <p class="eyebrow">925 Sterling Silver · The everyday edit</p>
      <h1>
<?php echo esc_html( johe_setting( 'headline', 'A little silver.' ) ); ?>
<br>
<em>
<?php echo esc_html( johe_setting( 'emphasis', 'A lot of you.' ) ); ?>
</em>
</h1>
      <div class="hero-actions">
        <a href="<?php echo esc_url( johe_link( 'product-category/women' ) ); ?>" class="button light">Shop Women <?php johe_icon( 'arrow' ); ?>
</a>
        <a href="<?php echo esc_url( johe_link( 'product-category/men' ) ); ?>" class="button ghost-light">Shop Men <?php johe_icon( 'arrow' ); ?>
</a>
      </div>
    </div>
    <div class="hero-foot">
<span>THE FEELING IS YOURS</span>
</div>
  </section>
<div class="benefits">
<div>
<?php johe_icon( 'sparkle' ); ?>
<span>925 Sterling Silver</span>
</div>
<div>
<?php johe_icon( 'truck' ); ?>
<span>
<?php echo esc_html( johe_setting( 'shipping', 'Free Shipping Across India' ) ); ?>
</span>
</div>
<a href="<?php echo esc_url( johe_link( 'refund-returns' ) ); ?>">
<?php johe_icon( 'return' ); ?>
<span>
<?php echo esc_html( johe_setting( 'returns', 'Easy 48-Hour Returns*' ) ); ?>
</span>
</a>
</div>
<section class="section bound">
<div class="section-head">
<div>
<p class="eyebrow">Find your everyday signature</p>
<h2>Shop by Category</h2>
</div>
<a href="<?php echo esc_url( johe_link( 'shop' ) ); ?>" class="text-link">All jewellery <?php johe_icon( 'arrow' ); ?>
</a>
</div>
<div class="category-slider">
<div class="category-grid" id="category-carousel" role="region" aria-label="Shop by category" tabindex="0">
<?php johe_category_cards(); ?>
</div>
</div>
</section>
<p class="quiet-line">Not just something you wear. <span>Something you feel.</span>
</p>
<section class="featured">
<div class="bound section">
<div class="section-head">
<div>
<h2>The JOHE Favourites</h2>
</div>
<a class="text-link" href="<?php echo esc_url( johe_link( 'product-category/new-arrivals' ) ); ?>">Shop New Arrivals <?php johe_icon( 'arrow' ); ?>
</a>
</div>
<div class="product-grid">
<?php johe_favourites(); ?>
</div>
</div>
</section>
<section class="section bound">
<div class="story-grid">
<a class="story-card" href="<?php echo esc_url( johe_link( 'product-category/diwali-edit' ) ); ?>">
<img src="<?php echo esc_url( get_theme_file_uri( 'assets/edit-brooch.webp' ) ); ?>" alt="Colourful statement brooch from the original editorial imagery" loading="lazy">
<div>
<div>
<p class="eyebrow">Made for your moments</p>
<h3>A little more<br>celebration.</h3>
</div>
<span class="text-link">The Diwali Edit <?php johe_icon( 'arrow' ); ?>
</span>
</div>
</a>
<a class="story-card" href="<?php echo esc_url( johe_link( 'product-category/men' ) ); ?>">
<img src="<?php echo esc_url( get_theme_file_uri( 'assets/edit-men.webp' ) ); ?>" alt="A silver signet ring styled with a notebook" loading="lazy">
<div>
<div>
<p class="eyebrow">His kind of silver</p>
<h3>Understated.<br>Unmistakable.</h3>
</div>
<span class="text-link">Explore Men <?php johe_icon( 'arrow' ); ?>
</span>
</div>
</a>
</div>
</section>
<section class="editorial">
<img src="<?php echo esc_url( get_theme_file_uri( 'assets/edit-pendant.webp' ) ); ?>" alt="A delicate silver pendant in natural light" loading="lazy" width="900" height="1000">
<div class="editorial-copy">
<p class="eyebrow">The JOHE philosophy</p>
<h2>Quiet confidence.<br>In sterling silver.</h2>
<p>
<?php echo esc_html( johe_setting( 'philosophy', 'Born from an appreciation for the effortless beauty of silver. Pieces that feel personal, refined, and comfortable enough to become part of your everyday.' ) ); ?>
</p>
<a href="<?php echo esc_url( johe_link( 'about-us' ) ); ?>" class="text-link">A little about us <?php johe_icon( 'arrow' ); ?>
</a>
</div>
</section>
<section class="section bound gifting-section" aria-labelledby="gifting-title">
    <div class="section-head">
<div>
<p class="eyebrow">Gifts in silver</p>
<h2 id="gifting-title">Something to treasure.</h2>
</div>
</div>
    <div class="gift-grid">
<?php foreach ( johe_gifts() as $key => [ $title, $caption ] ) : ?>
<a class="gift-card<?php echo 'luxury' === $key ? ' gift-card-lux' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'gift', $key, johe_link( 'shop' ) ) ); ?>">
<h3>
<?php echo esc_html( $title ); ?>
</h3>
<p>
<?php echo esc_html( $caption ); ?>
</p>
<svg class="gift-arrow" aria-hidden="true" viewBox="0 0 40 24" fill="none">
<path d="M2 12h35M27 2l10 10-10 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</a>
<?php endforeach; ?>
</div>
  </section>
<section class="section bound packaging-section">
<?php echo wp_get_attachment_image( get_theme_mod( 'johe_packaging' ), 'large' ); ?>
<div>
<p class="eyebrow">The finishing touch</p>
<h2>Beautifully chosen.<br>Thoughtfully wrapped.</h2>
<p>Rosewood boxes. Cotton pouches. Branded cards. Ivory carry bags.</p>
<p>A little care in every detail, from the piece you choose to the moment it is opened.</p>
</div>
</section>
<section class="featured">
<div class="section bound">
<div class="section-head">
<div>
<p class="eyebrow">Notes on silver & style</p>
<h2>The JOHE Journal</h2>
</div>
</div>
<?php johe_journal( get_posts( array( 'numberposts' => 3 ) ) ); ?>
<div style="display:flex;justify-content:center;margin-top:32px">
<a class="text-link" href="<?php echo esc_url( johe_link( 'blog' ) ); ?>" style="display:inline-flex;align-items:center;gap:12px;white-space:nowrap">View all articles <?php johe_icon( 'arrow' ); ?>
</a>
</div>
</div>
</section>
<?php get_footer(); ?>
