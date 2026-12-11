<?php

declare(strict_types=1);

namespace Drupal\ai_screening_webform\Form;

use Drupal\ai_screening_webform\ConfigHelper;
use Drupal\ai_screening_webform\WebformHelper;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\TypedConfigManagerInterface;
use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\WebformInterface;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Form to edit webform element.
 *
 * @phpstan-type WebformElement array{
 *   '#webform_key': string,
 *   '#webform_parent_key': string,
 *   '#webform_depth': int,
 *   '#title': string,
 *   '#help'?: string,
 * }
 */
final class WebformElementForm extends ConfigFormBase {

  public function __construct(
    ConfigFactoryInterface $config_factory,
    TypedConfigManagerInterface $typedConfigManager,
    protected readonly WebformHelper $webformHelper,
    protected readonly ConfigHelper $configHelper,
  ) {
    parent::__construct($config_factory, $typedConfigManager);
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'ai_screening_webform_webform_element';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return [ConfigHelper::CONFIG_NAME];
  }

  /**
   * Route _title_callback implementation.
   */
  public function getTitle(): TranslatableMarkup {
    ['webform' => $webform, 'element' => $element] = $this->getParameters();

    return $this->t('Edit %element on %webform', [
      '%webform' => $webform->label(),
      '%element' => $element['#title'],
    ], options: ['context' => 'ai_screening_webform']);
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    ['webform' => $webform, 'element' => $element] = $this->getParameters();

    $defaultValues = $this->configHelper->getOverrideValues($webform, $element);
    foreach ($this->webformHelper->getElementFields() as $key => $field) {
      $value = $defaultValues[$key] ?? $element['#' . $key] ?? NULL;
      if (is_array($value) && array_key_exists('value', $value)) {
        $value = $value['value'];
      }
      $value = trim((string) $value);

      // Only non-empty values can be edited.
      if ('' !== $value && $this->webformHelper->hasPermission('edit', $key)) {
        $type = $field['form_type'] ?? 'textfield';
        $textFormat = 'text_format' === $type ? $this->webformHelper->getWebformElementTextFormat($key) : NULL;
        $title = $field['title'] ?? $key;

        $form['element'][$key] = [
          '#type' => $type,
          '#format' => $textFormat,
          '#title' => $title,
          '#required' => TRUE,
          '#default_value' => $value,
        ];

        $originalValue = trim((string) ($element['#' . $key] ?? NULL));
        if ('' !== $originalValue) {
          $form['element'][$key . '_original_value'] = [
            '#type' => 'details',
            '#title' => $this->t('Original value for %title', ['%title' => $title]),
            'value' => NULL !== $textFormat
              ? [
                '#type' => 'processed_text',
                '#text' => $originalValue,
                '#format' => $textFormat,
              ]
              : [
                '#markup' => $originalValue,
              ],
          ];
        }
      }
    }

    if (0 === count($form['element'] ?? [])) {
      // No fields are editable by the user.
      throw new AccessDeniedHttpException();
    }

    // Wrap the fields in a tree.
    $form['element'] += [
      '#type' => 'container',
      '#tree' => TRUE,

      'message' => [
        '#theme' => 'status_messages',
        '#message_list' => [
          'status' => [
            $this->t('Note that you should not change the meaning of a text.', options: ['context' => 'ai_screening_webform']),
          ],
        ],
        '#weight' => -87,
      ],
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    ['webform' => $webform, 'element' => $element] = $this->getParameters();

    try {
      $elementValues = $form_state->getValue('element');
      if (NULL === $elementValues) {
        throw new \RuntimeException('No element values defined');
      }

      $configName = array_first($this->getEditableConfigNames());
      $config = $this->config($configName);
      $configKeyPathPrefix = ['webform', $webform->id(), 'element', $element['#webform_key']];
      $values = $form_state->getValue('element');
      foreach ($values as $key => $value) {
        if (is_array($value) && array_key_exists('value', $value)) {
          $value = $value['value'];
        }
        $key = implode('.', array_merge($configKeyPathPrefix, [$key]));
        $config->set($key, $value);
      }
      $config->save();

      $this->messenger()->addStatus($this->t('Element %title updated.', [
        '%title' => $element['#title'],
      ], options: ['context' => 'ai_screening_webform']));
      $form_state->setRedirect(
        'ai_screening_webform.webform_elements',
        [
          'webform' => $webform->id(),
        ],
        [
          // Add fragment ID matching the table row ID.
          'fragment' => $webform->id() . '-' . $element['#webform_key'],
        ]
      );

      parent::submitForm($form, $form_state);
    }
    catch (\Exception $exception) {
      $this->messenger()->addError($exception->getMessage());
    }
  }

  /**
   * Get request parameters.
   *
   * @return array{
   *   'webform': WebformInterface,
   *   'element': WebformElement,
   *   }
   */
  private function getParameters(): array {
    $routeMatch = $this->getRouteMatch();
    /** @var \Drupal\webform\WebformInterface $webform */
    $webform = $routeMatch->getParameter('webform');
    if (!$webform instanceof WebformInterface) {
      throw new NotFoundHttpException();
    }
    $element = $webform->getElement($routeMatch->getParameter('element'));
    if (NULL === $element) {
      throw new NotFoundHttpException();
    }

    return ['webform' => $webform, 'element' => $element];
  }

}
