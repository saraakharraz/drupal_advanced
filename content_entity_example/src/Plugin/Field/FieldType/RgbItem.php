<?php

namespace Drupal\content_entity_example\Plugin\Field\FieldType;

use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\TypedData\DataDefinition;
use Drupal\Core\Field\Attribute\FieldType;

#[FieldType(
  id : "field_example_rgb",
  label : new TranslatableMarkup("Example Color RGB"),
  module : "content_entity_example",
  description : new TranslatableMarkup("Demonstrates a field composed of an RGB color."),
  default_widget : "field_example_text",
  default_formatter : "field_example_simple_text"
)]
class RgbItem extends FieldItemBase {

  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition) {
    $properties['value'] = DataDefinition::create('string')
      ->setLabel(new TranslatableMarkup('Hex value'));

    return $properties;
  }
  public function isEmpty(){
    $value = $this->get('value')->getValue();
    return $value === NULL || $value === '';
  }
  // schema()--> comment la donnée est stockée en base de données
  public static function schema(FieldStorageDefinitionInterface $field_definition) {
    return [
      'columns' => [
        'value' => [
          'type' => 'text',
          'size' => 'tiny',
          'not null'=> FALSE,
        ],
      ],
    ];
  }
}
