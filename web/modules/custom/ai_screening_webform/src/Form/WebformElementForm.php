<?php

declare(strict_types=1);

namespace Drupal\ai_screening_webform\Form;

use Drupal\ai_screening_webform\WebformHelper;
use Drupal\Component\Utility\NestedArray;
use Drupal\Core\Form\FormBase;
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
final class WebformElementForm extends FormBase {

  public function __construct(
    protected readonly WebformHelper $helper,
  ) {
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'ai_screening_webform_webform_element';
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
    ['element' => $element] = $this->getParameters();

    foreach ($this->helper->getElementFields() as $key => $field) {
      $value = trim((string) ($element['#' . $key] ?? NULL));
      // Only non-empty values can be edited.
      if ('' !== $value && $this->helper->hasPermission('edit', $key)) {
        $type = $field['form_type'] ?? 'textfield';
        $textFormat = 'text_format' === $type ? $this->helper->getWebformElementTextFormat($key) : NULL;

        $form['element'][$key] = [
          '#type' => $type,
          '#format' => $textFormat,
          '#title' => $field['title'] ?? $key,
          '#required' => TRUE,
          '#default_value' => $value,
        ];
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

    $form['actions'] = [
      '#type' => 'actions',
      'submit' => [
        '#type' => 'submit',
        '#value' => $this->t('Update element', options: ['context' => 'ai_screening_webform']),
      ],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    ['webform' => $webform, 'element' => $element] = $this->getParameters();

    try {
      $elementValues = $form_state->getValues()['element'] ?? NULL;
      if (NULL === $elementValues) {
        throw new \RuntimeException('Not element values defined');
      }

      $elements = $webform->getElementsDecoded();
      $parents = $this->helper->getElementParents($element, $webform);

      $currentElement = NestedArray::getValue($elements, $parents);
      foreach ($elementValues as $key => $value) {
        // Flatten formatted text values.
        $currentElement['#' . $key] = $value['value'] ?? $value;
      }
      NestedArray::setValue($elements, $parents, $currentElement);

      $webform->setElements($elements);
      $webform->save();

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
