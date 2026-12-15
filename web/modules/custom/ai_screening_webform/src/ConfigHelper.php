<?php

namespace Drupal\ai_screening_webform;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\webform\WebformInterface;

/**
 * The config helper.
 */
class ConfigHelper {

  public const CONFIG_NAME = 'ai_screening_webform.settings';

  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
  ) {
  }

  /**
   * Get override values.
   */
  public function getOverrideValues(WebformInterface|string $webform, array|string $element): ?array {
    $config = $this->configFactory->get(static::CONFIG_NAME);

    $key = implode('.', $this->getWebformElementConfigPath($webform, $element));
    $value = $config->get($key);

    return (!is_array($value) || 0 == count($value))
      ? NULL
      : $value;
  }

  /**
   * Get config path.
   */
  private function getWebformElementConfigPath(WebformInterface|string $webform, array|string $element): array {
    if ($webform instanceof WebformInterface) {
      $webform = $webform->id();
    }
    if (is_array($element)) {
      $element = $element['#webform_key'] ?? NULL;
    }

    return ['webform', $webform, 'element', $element];
  }

}
