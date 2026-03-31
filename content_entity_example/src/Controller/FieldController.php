<?php

namespace Drupal\content_entity_example\Controller;

use Drupal\Core\Controller\ControllerBase;

class FieldController extends ControllerBase {

  public function getFieldDefinitions(){
    try{


    $field_definitions = \Drupal::service('entity_field.manager')->getFieldDefinitions('node','article');

    $rows =[];

    foreach ($field_definitions as $field_name => $field_definition) {
      $rows[] =[
        $field_definition->getLabel(),
        $field_definition->getType(),
      ];
    }

    return [
      '#type' => 'table',
      '#header' => ['Label', 'Type' ],
      '#rows' => $rows,
    ];
    } catch (\Exception $exception) {
      return [
        '#markup' => '<p style="color:red;">Erreur: ' . $exception->getMessage() . '</p>',
      ];
    }
  }
}
