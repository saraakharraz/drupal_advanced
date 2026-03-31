<?php

declare(strict_types=1);

namespace Drupal\content_entity_example\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\ContentEntityDeleteForm;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\Form\DeleteMultipleForm;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\content_entity_example\Form\TestEntityUpdateModForm;
use Drupal\content_entity_example\Routing\TestEntityUpdateModHtmlRouteProvider;
use Drupal\content_entity_example\TestEntityUpdateModInterface;
use Drupal\content_entity_example\TestEntityUpdateModListBuilder;
use Drupal\user\EntityOwnerTrait;
use Drupal\views\EntityViewsData;

/**
 * Defines the test_entity_update_mod entity class.
 */
#[ContentEntityType(
  id: 'content_entity_example_test_entity_update_mod',
  label: new TranslatableMarkup('test_entity_update_mod'),
  label_collection: new TranslatableMarkup('test_entity_update_mods'),
  label_singular: new TranslatableMarkup('test_entity_update_mod'),
  label_plural: new TranslatableMarkup('test_entity_update_mods'),
  entity_keys: [
    'id' => 'id',
    'label' => 'label',
    'owner' => 'uid',
    'published' => 'status',
    'uuid' => 'uuid',
  ],
  handlers: [
    'list_builder' => TestEntityUpdateModListBuilder::class,
    'views_data' => EntityViewsData::class,
    'form' => [
      'add' => TestEntityUpdateModForm::class,
      'edit' => TestEntityUpdateModForm::class,
      'delete' => ContentEntityDeleteForm::class,
      'delete-multiple-confirm' => DeleteMultipleForm::class,
    ],
    'route_provider' => [
      'html' => TestEntityUpdateModHtmlRouteProvider::class,
    ],
  ],
  links: [
    'collection' => '/admin/content/test-entity-update-mod',
    'add-form' => '/test-entity-update-mod/add',
    'canonical' => '/test-entity-update-mod/{content_entity_example_test_entity_update_mod}',
    'edit-form' => '/test-entity-update-mod/{content_entity_example_test_entity_update_mod}',
    'delete-form' => '/test-entity-update-mod/{content_entity_example_test_entity_update_mod}/delete',
    'delete-multiple-form' => '/admin/content/test-entity-update-mod/delete-multiple',
  ],
  admin_permission: 'administer content_entity_example_test_entity_update_mod',
  base_table: 'content_entity_example_test_entity_update_mod',
  label_count: [
    'singular' => '@count test_entity_update_mods',
    'plural' => '@count test_entity_update_mods',
  ],
  field_ui_base_route: 'entity.content_entity_example_test_entity_update_mod.settings',
)]
class TestEntityUpdateMod extends ContentEntityBase implements TestEntityUpdateModInterface {

  use EntityChangedTrait;
  use EntityOwnerTrait;

  /**
   * {@inheritdoc}
   */
  public function preSave(EntityStorageInterface $storage): void {
    parent::preSave($storage);
    if (!$this->getOwnerId()) {
      // If no owner has been set explicitly, make the anonymous user the owner.
      $this->setOwnerId(0);
    }
  }

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {

    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['label'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Label'))
      ->setRequired(TRUE)
      ->setSetting('max_length', 255)
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => -5,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('view', [
        'label' => 'hidden',
        'type' => 'string',
        'weight' => -5,
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['status'] = BaseFieldDefinition::create('boolean')
      ->setLabel(t('Status'))
      ->setDefaultValue(TRUE)
      ->setSetting('on_label', 'Enabled')
      ->setDisplayOptions('form', [
        'type' => 'boolean_checkbox',
        'settings' => [
          'display_label' => FALSE,
        ],
        'weight' => 0,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('view', [
        'type' => 'boolean',
        'label' => 'above',
        'weight' => 0,
        'settings' => [
          'format' => 'enabled-disabled',
        ],
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['description'] = BaseFieldDefinition::create('text_long')
      ->setLabel(t('Description'))
      ->setDisplayOptions('form', [
        'type' => 'text_textarea',
        'weight' => 10,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('view', [
        'type' => 'text_default',
        'label' => 'above',
        'weight' => 10,
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['uid'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Author'))
      ->setSetting('target_type', 'user')
      ->setDefaultValueCallback(self::class . '::getDefaultEntityOwner')
      ->setDisplayOptions('form', [
        'type' => 'entity_reference_autocomplete',
        'settings' => [
          'match_operator' => 'CONTAINS',
          'size' => 60,
          'placeholder' => '',
        ],
        'weight' => 15,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'author',
        'weight' => 15,
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Authored on'))
      ->setDescription(t('The time that the test_entity_update_mod was created.'))
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'timestamp',
        'weight' => 20,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('form', [
        'type' => 'datetime_timestamp',
        'weight' => 20,
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'))
      ->setDescription(t('The time that the test_entity_update_mod was last edited.'));

    return $fields;
  }

}
