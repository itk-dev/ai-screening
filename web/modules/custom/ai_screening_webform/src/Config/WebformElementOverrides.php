<?php

namespace Drupal\ai_screening_webform\Config;

use Drupal\ai_screening_webform\ConfigHelper;
use Drupal\Component\Serialization\Yaml;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\ConfigFactoryOverrideInterface;
use Drupal\Core\Config\StorageInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Example configuration override.
 */
class WebformElementOverrides implements ConfigFactoryOverrideInterface {

  public function __construct(
    private readonly RequestStack $requestStack,
    private readonly ConfigFactoryInterface $configFactory,
    private readonly ConfigHelper $configHelper,
  ) {
  }

  /**
   * The name we're currently processing.
   *
   * Used to prevent infinite recursion.
   *
   * @var string|null
   */
  private ?string $currentName = NULL;

  /**
   * {@inheritdoc}
   */
  public function loadOverrides($names) {
    if (!$this->shouldOverride()) {
      return [];
    }

    $overrides = [];
    $webformNames = array_filter(
        $names,
        static fn (string $name): bool => str_starts_with($name, 'webform.webform.'),
    );
    foreach ($webformNames as $name) {
      if ($this->currentName !== $name) {
        $this->currentName = $name;
        $o = $this->getOverrides($name);
        if (NULL !== $o) {
          $overrides[$name] = $o;
        }
        $this->currentName = NULL;
      }
    }

    return $overrides;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheSuffix() {
    return 'ai_screening_webform_WebformElementOverrides';
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheableMetadata($name) {
    return new CacheableMetadata();
  }

  /**
   * {@inheritdoc}
   */
  public function createConfigObject($name, $collection = StorageInterface::DEFAULT_COLLECTION) {
    return NULL;
  }

  /**
   * Get overrides.
   */
  private function getOverrides(string $name): ?array {
    $config = $this->configFactory->get($name);
    if (!preg_match('/^webform\.webform\.(?P<webform>.+)$/', $name, $matches)) {
      return NULL;
    }
    $webform = $matches['webform'];

    $key = 'elements';
    $yaml = $config->get($key);
    if (is_string($yaml)) {
      $data = (array) Yaml::decode($yaml);
      $data = $this->applyOverrides($data, $webform);
    }

    return [$key => Yaml::encode($data)];
  }

  /**
   * Apply overrides to config.
   *
   * @see https://stackoverflow.com/a/40483953
   */
  private function applyOverrides(array $data, string $webform) {
    $arrayIterator = new \RecursiveArrayIterator($data);
    $iterator = new \RecursiveIteratorIterator($arrayIterator, \RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($iterator as $elementKey => $element) {
      if (is_array($element) && array_key_exists('#type', $element)) {
        $overrideValues = $this->configHelper->getOverrideValues($webform, $elementKey);
        if ($overrideValues) {
          foreach ($overrideValues as $overrideKey => $overrideValue) {
            $overrideKey = '#' . $overrideKey;
            if (isset($overrideValue['value'])) {
              $overrideValue = $overrideValue['value'];
            }
            if (array_key_exists($overrideKey, $element)) {
              $element[$overrideKey] = $overrideValue;
            }
          }

          // Set a good default value for "More title".
          if (isset($element['#more']) && !isset($element['#more_title'])) {
            $element['#more_title'] = (new TranslatableMarkup('Help on response for @title', ['@title' => $element['#title']]))->render();
          }

          // Get the current depth and traverse back up the tree, saving the
          // modifications.
          $currentDepth = $iterator->getDepth();
          for ($subDepth = $currentDepth; $subDepth >= 0; $subDepth--) {
            // Get the current level iterator.
            $subIterator = $iterator->getSubIterator($subDepth);
            // If we are on the level we want to change, use the replacements
            // ($value) otherwise set the key to the parent iterators value.
            $subIterator->offsetSet($subIterator->key(), ($subDepth === $currentDepth ? $element : $iterator->getSubIterator(($subDepth + 1))->getArrayCopy()));
          }

        }
      }
    }

    return $arrayIterator->getArrayCopy();
  }

  /**
   * Decide if overrides should be applied.
   *
   * We cannot use the route matcher (it has not yet been set up when config
   * overrides are loaded), so we inspect the request path to see if we should
   * override config.
   */
  private function shouldOverride(): bool {
    $requestPath = $this->requestStack->getCurrentRequest()?->getRequestUri();

    // We use `x` (PCRE_EXTENDED) to make the regex a little easier to read (cf.
    // https://www.php.net/manual/en/reference.pcre.pattern.modifiers.php)
    return preg_match('@^
      /webform/[^/]+                                    # Filling in a webform
      |                                                 # or
      /admin/structure/webform/manage/[^/]+/submission/ # Editing a webform submission
    @x', $requestPath);
  }

}
