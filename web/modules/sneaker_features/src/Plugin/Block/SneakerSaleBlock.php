<?php

namespace Drupal\sneaker_features\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Toont een informatiebalk over verzending.
 *
 * @Block(
 * id = "sneaker_sale_block",
 * admin_label = @Translation("Sneaker Shipping Info Block"),
 * category = @Translation("Chater Sneakers Custom"),
 * )
 */
class SneakerSaleBlock extends BlockBase {
  public function build() {
    return [
      '#markup' => $this->t('📦 Gratis verzending vanaf €100<br>⚡ Voor 22:00 besteld, morgen in huis<br>🔄 30 dagen bedenktijd'),
    ];
  }
}