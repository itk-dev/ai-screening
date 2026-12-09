<?php

declare(strict_types=1);

namespace Drupal\ai_screening_webform;

use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Callback for dynamic permissions.
 */
class Permissions {
  use StringTranslationTrait;

  public function __construct(
    private readonly WebformHelper $helper,
  ) {
  }

  /**
   * {@inheritdoc}
   */
  public function __invoke(): array {
    $permissions = [];

    $keys = $this->helper->getElementFields();

    foreach ($keys as $key => $_) {
      $permission = $this->helper->getPermissionName('edit', $key);
      $permissions[$permission] = [
        'title' => $this->t('Edit webform element @field', ['@field' => $key]),
      ];
    }

    return $permissions;
  }

}
