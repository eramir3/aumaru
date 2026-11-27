<?php
/**
 * Run once per WordPress environment with:
 * wp eval-file wp-content/themes/aumaru/scripts/migrate-product-categories.php
 *
 * Safe to rerun; existing categories keep their term IDs and product assignments.
 */

if (!defined('ABSPATH') || !taxonomy_exists('product_cat')) {
  throw new RuntimeException('Load WordPress with WooCommerce active before running this migration.');
}

$categories = array(
  'fruit-pulp' => 'Fruit Pulp',
  'dried-fruits' => 'Dried Fruits',
);

foreach ($categories as $slug => $name) {
  $term = get_term_by('slug', $slug, 'product_cat');

  if ($term && $term->name === $name) {
    continue;
  }

  if ($term) {
    $result = wp_update_term($term->term_id, 'product_cat', array('name' => $name));
  } else {
    $result = wp_insert_term($name, 'product_cat', array('slug' => $slug));
  }

  if (is_wp_error($result)) {
    throw new RuntimeException($result->get_error_message());
  }

  echo ($term ? 'Updated ' : 'Created ') . $name . " (" . $slug . ").\n";
}
