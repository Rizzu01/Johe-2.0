<?php
defined( 'ABSPATH' ) || exit;

function johe_wishlist() {
	return is_callable( array( 'WPCleverWoosw', 'get_count' ) ) && is_callable( array( 'WPCleverWoosw', 'get_url' ) ) && shortcode_exists( 'woosw' );
}

function johe_heart( $item, $class ) {
	if ( ! johe_wishlist() ) {
		return;
	}
	$id = $item->get_id();
	?>
	<button type="button" class="icon-button <?php echo esc_attr( $class ); ?> woosw-btn woosw-btn-has-icon woosw-btn-<?php echo absint( $id ); ?>"
		data-id="<?php echo absint( $id ); ?>" data-name="<?php echo esc_attr( $item->get_name() ); ?>"
		aria-pressed="false" aria-label="<?php echo esc_attr( 'Wishlist – ' . $item->get_name() ); ?>"><?php johe_icon( 'heart' ); ?></button>
	<?php
}

function johe_options( $attribute ) {
	if ( $attribute->is_taxonomy() ) {
		return wp_list_pluck( $attribute->get_terms() ?: array(), 'name', 'slug' );
	}
	return array_combine( $attribute->get_options(), $attribute->get_options() );
}

/* Only options represented by an active, purchasable, in-stock variation. */
function johe_available_options( $item, $attr, $variations ) {
	$options = johe_options( $attr );
	$key = wc_variation_attribute_name( $attr->get_name() );
	$allowed = array();
	foreach ( $variations as $v ) {
		if ( ! $v->is_purchasable() || ! $v->is_in_stock() || ! $v->variation_is_active() ) { continue; }
		$attrs = $v->get_variation_attributes();
		if ( ! array_key_exists( $key, $attrs ) ) { continue; }
		if ( '' === $attrs[$key] ) { return $options; }
		$allowed[] = (string) $attrs[$key];
	}
	return array_filter( $options, function( $value ) use ( $allowed ) { return in_array( (string) $value, $allowed, true ); }, ARRAY_FILTER_USE_KEY );
}

function johe_quick_button( $item, $class = 'quick-add' ) {
	$enabled = $item->is_purchasable() && $item->is_in_stock();
	if ( ! $item->is_type( array( 'simple', 'variable' ) ) ) {
		printf( '<a class="%s" href="%s">View piece</a>', esc_attr( $class ), esc_url( $item->get_permalink() ) );
		return;
	}
	?>
	<button type="button" class="<?php echo esc_attr( $class ); ?>" data-quick-add="<?php echo absint( $item->get_id() ); ?>"
		data-type="<?php echo esc_attr( $item->get_type() ); ?>" <?php disabled( ! $enabled ); ?>>
		<?php echo $enabled ? 'Add to Cart' : 'Out of Stock'; johe_icon( 'bag' ); ?></button>
	<?php
}

function johe_category_name( $item ) {
	$terms = get_the_terms( $item->get_id(), 'product_cat' );
	$slugs = $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
	foreach ( johe_categories() as [ $label, $children ] ) {
		if ( array_intersect( $children, $slugs ) ) {
			return $label;
		}
	}
	return is_array( $terms ) && $terms ? $terms[0]->name : '925 Sterling Silver';
}

function johe_card( $item ) {
	if ( ! $item || ! $item->is_visible() || post_password_required( $item->get_id() ) ) {
		return;
	}
	$url = $item->get_permalink();
	$counts = array();
	$variations = $item->is_type( 'variable' ) ? $item->get_available_variations( 'objects' ) : array();
	$groups = array();
	?>
	<article class="product-card"><div class="product-photo">
	<a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $item->get_name() ); ?>"><?php echo $item->get_image(); ?></a>
	<?php johe_heart( $item, 'product-fav' );
	if ( ! $item->is_in_stock() || has_term( 'new-arrivals', 'product_cat', $item->get_id() ) ) : ?>
		<span class="pill product-badge"><?php echo $item->is_in_stock() ? 'New arrival' : 'Out of stock'; ?></span>
	<?php endif; johe_quick_button( $item ); ?></div>
	<div class="product-info"><p class="product-category"><?php echo esc_html( johe_category_name( $item ) ); ?></p>
	<a class="product-title" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $item->get_name() ); ?></a>
	<?php foreach ( $item->get_attributes() as $attr ) {
		if ( ! $attr->get_variation() || ! $item->is_type( 'variable' ) ) { continue; }
		$group = johe_group( wc_attribute_label( $attr->get_name(), $item ) );
		if ( ! in_array( $group, array( 'colour', 'size' ), true ) ) { continue; }
		foreach ( johe_available_options( $item, $attr, $variations ) as $name ) {
			$groups[$group][strtolower( trim( $name ) )] = $name;
		}
	}
	if ( ! empty( $groups['colour'] ) ) {
		echo '<div class="colour-swatches">';
		foreach ( $groups['colour'] as $colour ) { johe_swatch( $colour ); }
		echo '</div>';
	}
	foreach ( $groups as $group => $options ) {
		$n = count( $options );
		if ( $n ) { $counts[] = $n . ' ' . $group . ( 1 === $n ? '' : 's' ) . ' available'; }
	} ?>
	<p class="product-price"><?php echo wp_kses_post( $item->get_price_html() ); ?></p>
	<?php if ( $counts ) : ?><p class="product-options"><?php echo esc_html( implode( ' · ', $counts ) ); ?></p><?php endif; ?>
	</div></article>
	<?php
}

function johe_purchase( $item, $quick = false ) {
	$is_ring = false;
	foreach ( (array) get_the_terms( $item->get_id(), 'product_cat' ) as $term ) {
		if ( isset( $term->name ) && preg_match( '/\brings?\b/i', $term->name ) ) $is_ring = true;
	}
	if ( preg_match( '/\brings?\b/i', $item->get_name() ) ) $is_ring = true;
	$guide_shown = false;
	$variable = $item->is_type( 'variable' );
	$choices = array();
	$variations = $variable ? $item->get_available_variations( 'objects' ) : array();
	if ( $variable ) {
		foreach ( $variations as $v ) {
			if ( ! $v->is_purchasable() || ! $v->is_in_stock() || ! $v->variation_is_active() ) {
				continue;
			}
			$choices[] = array(
				'id' => $v->get_id(), 'attrs' => $v->get_variation_attributes(),
				'price' => wp_kses_post( $v->get_price_html() ), 'stock' => wp_kses_post( wc_get_stock_html( $v ) ),
				'image' => wp_get_attachment_image_url( $v->get_image_id(), 'full' ),
				'sku' => $v->get_sku(), 'max' => $v->get_max_purchase_quantity(),
			);
		}
	}
	$enabled = $item->is_purchasable() && $item->is_in_stock() && ( ! $variable || $choices );
	if ( $quick ) : ?>
		<div class="quick-preview"><?php echo $item->get_image(); ?><div><h3><?php echo esc_html( $item->get_name() ); ?></h3>
		<p id="quick-price"><?php echo wp_kses_post( $item->get_price_html() ); ?></p></div></div>
	<?php endif; ?>
	<form method="post" id="<?php echo $quick ? 'quick-form' : 'product-form'; ?>" data-purchase data-options="<?php echo esc_attr( wp_json_encode( $choices ) ); ?>">
	<input type="hidden" name="id" value="<?php echo absint( $item->get_id() ); ?>">
	<input type="hidden" name="variation" value="0">
	<?php foreach ( $item->get_attributes() as $attr ) :
		if ( ! $attr->get_variation() ) {
			continue;
		}
		$label = wc_attribute_label( $attr->get_name(), $item );
		?>
		<fieldset class="variant-group"><legend><?php echo esc_html( ( $quick ? 'Choose ' : '' ) . $label ); ?>
		<?php if ( ! $quick && $is_ring && 'size' === johe_group( $label ) ) :  $guide_shown = true; ?><button type="button" data-open="size"><?php johe_icon( 'ruler' ); ?>Size Guide</button><?php endif; ?></legend>
		<div class="options"><?php foreach ( johe_available_options( $item, $attr, $variations ) as $value => $name ) : ?>
			<label class="option"><input type="radio" required name="<?php echo esc_attr( wc_variation_attribute_name( $attr->get_name() ) ); ?>" value="<?php echo esc_attr( $value ); ?>">
			<span><?php if ( 'colour' === johe_group( $label ) ) { johe_swatch( $name ); } echo esc_html( $name ); ?></span></label>
		<?php endforeach; ?></div></fieldset>
	<?php endforeach; ?>
	<?php if ( ! $quick && $is_ring && ! $guide_shown ) : ?><div class="detail-actions"><button type="button" data-open="size"><?php johe_icon( 'ruler' ); ?>Size Guide</button></div><?php endif; ?>
	<?php if ( $variable ) : ?><button class="text-link" type="reset">Clear options</button><div class="preview-note" role="status" data-status>Choose your options to see availability.</div><?php endif; ?>
	<div class="<?php echo $quick ? 'quick-submit' : 'product-purchase'; ?>">
	<?php if ( ! $quick ) : ?>
		<div class="quantity"><button type="button" data-step="-1" aria-label="Decrease quantity">−</button>
		<output>1</output><input type="hidden" name="qty" value="1" data-max="<?php echo (int) $item->get_max_purchase_quantity(); ?>">
		<button type="button" data-step="1" aria-label="Increase quantity">+</button></div>
	<?php endif; ?>
	<button type="submit" class="button full" <?php disabled( ! $enabled || $variable ); ?>><?php echo $enabled ? ( $quick ? 'Add to Cart' : 'Add to Bag' ) : 'Out of Stock'; johe_icon( $quick ? 'bag' : 'arrow' ); ?></button>
	</div></form>
	<?php
}
