<?php

namespace Drupal\content_entity_example\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Field\Annotation\FieldFormatter;

/**
 * @FieldFormatter(
 *   id = "field_example_simple_text",
 *   label = @Translation("RGB display"),
 *   field_types = {
 *     "field_example_rgb"
 *   }
 * )
 */
class RgbFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];

    foreach ($items as $delta => $item) {
      $color = $item->value;

      $elements[$delta] = [
        '#markup' => '<span style="display:inline-block;width:20px;height:20px;background-color:' . htmlspecialchars($color) . ';margin-right:5px;"></span>' . htmlspecialchars($color),
      ];
    }

    return $elements;
  }

}
