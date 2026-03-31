<?php

namespace Drupal\content_entity_example\Entity\Node;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Url;
use Drupal\file\Entity\File;
use Drupal\media\MediaInterface;
use Drupal\node\Entity\Node;

/**
 * Abstract base for share-enabled node bundles.
 *
 * Assumes the presence of site-configured fields:
 * - field_share_image (Media—Image)
 * - field_share_summary (Text—plain)
 */
abstract class ShareableNodeBase extends Node {
  /**
   * Returns an array of fields.
   */
  abstract protected function getShareFieldMap(): array;

  /**
   * Returns a title suitable for sharing.
   */
  public function getShareTitle(): string {
    $map = $this->getShareFieldMap();
    $summary_field = $map['summary'] ?? '';
    if ($summary_field && $this->hasField($summary_field) && !$this->get($summary_field)->isEmpty()) {
      return $this->get($summary_field)->value;
    }

    return $this->label();
  }

  /**
   * Returns the share image file entity if present.
   */
  public function getShareImageFile(): ?File {
    $map = $this->getShareFieldMap();
    $image_field = $map['image'] ?? null;
    if (!$this->hasField($image_field) || $this->get($image_field)->isEmpty()) {
      return NULL;
    }

    /** @var \Drupal\media\MediaInterface $media */
    $media = $this->get($image_field)->entity;
    if ($media instanceof MediaInterface && $media->hasField($image_field) && !$media->get($image_field)->isEmpty()) {
      return $media->get($image_field)->entity;
    }

    return NULL;
  }

  /**
   * Returns the canonical URL for sharing.
   */
  public function getShareUrl(): Url {
    return $this->toUrl('canonical', ['absolute' => TRUE]);
  }

  /**
   * Builds a JSON-LD script tag with share metadata.
   *
   * @return array
   *   Render array of a JSON-LD <script> tag.
   */
  public function buildShareMeta(): array {
    $image = $this->getShareImageFile();

    $data = [
      '@context' => 'https://schema.org',
      '@type' => 'WebPage',
      'headline' => $this->getShareTitle(),
      'url' => $this->getShareUrl()->toString(),
    ];

    if ($image) {
      $data['image'] = file_create_url($image->getFileUri());
    }

    $build = [
      '#type' => 'html_tag',
      '#tag' => 'script',
      '#attributes' => [
        'type' => 'application/ld+json',
      ],
      '#value' => Json::encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
    ];

    // Collect and apply cacheability in one place.
    $cache = CacheableMetadata::createFromObject($this);
    if ($image) {
      $cache->addCacheableDependency($image);
    }
    $cache->applyTo($build);

    return $build;
  }

}
