<?php

namespace Drupal\ai_screening_webform;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\webform\WebformInterface;

/**
 * The webform helper.
 */
class WebformHelper {
  use StringTranslationTrait;

  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly AccountInterface $account,
  ) {
  }

  /**
   * Get info on all editable webform element fields.
   *
   * @return array<string, array{
   *   title: TranslatableMarkup,
   *   form_type?: string,
   *   } the fields.
   */
  public function getElementFields(): array {
    $fields = [];

    $fields['title'] = [
      'title' => $this->t('Title'),
    ];

    $fields['description'] = [
      'title' => $this->t('Description'),
      'form_type' => 'text_format',
    ];

    $fields['help_title'] = [
      'title' => $this->t('Help title'),
    ];

    $fields['help'] = [
      'title' => $this->t('Help text'),
      'form_type' => 'text_format',
    ];

    $fields['more'] = [
      // "Hjælpespørgsmål"
      'title' => $this->t('Help on response'),
      'form_type' => 'text_format',
    ];

    $fields['text_yes'] = [
      'title' => $this->t('Yes text'),
      'form_type' => 'text_format',
    ];

    $fields['text_no'] = [
      'title' => $this->t('No text'),
      'form_type' => 'text_format',
    ];

    return $fields;
  }

  /**
   * Get name for permission for operation on webform element key.
   */
  public function getPermissionName(string $operation, string $key): string {
    return sprintf('ai_screening_webform %s webform element %s', $operation, $key);
  }

  /**
   * Check if an account has permission to operate on webform element key.
   */
  public function hasPermission(string $operation, string $key, ?AccountInterface $account = NULL): bool {
    $account ??= $this->account;
    $permission = $this->getPermissionName($operation, $key);

    return $account->hasPermission($permission);
  }

  /**
   * Get parents for element in webform elements array.
   *
   * @param WebformElement $element
   *   The webform element.
   * @param \Drupal\webform\WebformInterface $webform
   *   The webform.
   * @param bool $includeSelf
   *   If set, the elements key will be included in the result.
   *
   * @return non-empty-array
   *   The parents for the element, i.e. the path to the element in the
   *   webform's elements array.
   */
  public function getElementParents(array $element, WebformInterface $webform, bool $includeSelf = TRUE): array {
    $depth = $element['#webform_depth'] ?? 0;
    $path = [];
    if ($includeSelf) {
      array_unshift($path, $element['#webform_key']);
    }
    $current = $element;
    while (NULL !== $current && $depth > 0) {
      $parentKey = $current['#webform_parent_key'];
      array_unshift($path, $parentKey);
      $current = $webform->getElement($parentKey);
      $depth--;
    }

    return $path;
  }

  /**
   * Get the webform element text format.
   *
   * The format is set on
   * /admin/structure/webform/config/elements#edit-html-editor under "Element
   * text format".
   *
   * @code
   * drush config:get webform.settings html_editor.element_format
   * #endcode
   */
  public function getWebformElementTextFormat(string $key): string {
    $webformElementFormat = $this->configFactory->get('webform.settings')->get('html_editor')['element_format'] ?? NULL;
    if (NULL === $webformElementFormat) {
      throw new \RuntimeException('Cannot get webform element text format');
    }

    return $webformElementFormat;
  }

}
