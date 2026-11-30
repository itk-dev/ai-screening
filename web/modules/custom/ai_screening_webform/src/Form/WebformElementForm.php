<?php

declare(strict_types=1);

namespace Drupal\ai_screening_webform\Form;

use Drupal\Component\Utility\NestedArray;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Link;
use Drupal\Core\Session\AccountInterface;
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
    private readonly AccountInterface $currentUser,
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
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    ['webform' => $webform, 'element' => $element] = $this->getParameters();

    $addElement = function (string $key, TranslatableMarkup $title) use (&$form, $element) {
      if ($this->currentUser->hasPermission('administer webform element ' . $key) && ($element['#' . $key] ?? NULL)) {
        $textFormat = match($key) {
          // @todo Make this configurable.
          'description', 'help' => 'simple_editor',
          default => NULL,
        };

        $form['element'][$key] = [
          '#type' => NULL !== $textFormat ? 'text_format' : 'textfield',
          '#format' => $textFormat,
          '#title' => $title,
          '#required' => TRUE,
          '#default_value' => $element['#' . $key],
        ];
      }
    };

    $addElement('title', $this->t('Title'));
    $addElement('description', $this->t('Description'));
    $addElement('help_title', $this->t('Help title'));
    $addElement('help', $this->t('Help text'));

    if (0 === count($form['element'] ?? [])) {
      // No fields are editable by the user.
      throw new AccessDeniedHttpException();
    }

    // Wrap the fields in a tree.
    $form['element'] += [
      '#type' => 'container',
      '#tree' => TRUE,
    ];

    $form['actions'] = [
      '#type' => 'actions',
      'submit' => [
        '#type' => 'submit',
        '#value' => $this->t('Update question'),
      ],
      'cancel' => Link::createFromRoute(
        $this->t('Back to question list'),
        'ai_screening_webform.webform_elements',
        [
          'webform' => $webform->id(),
        ]
      )->toRenderable() + [
          // @fixme: The action-link class (probably) depends on a specific theme.
        '#attributes' => ['class' => ['action-link']],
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
      $parents = $this->getElementParents($element, $webform);

      $currentElement = NestedArray::getValue($elements, $parents);
      foreach ($elementValues as $key => $value) {
        // Flatten formatted text values.
        $currentElement['#' . $key] = $value['value'] ?? $value;
      }
      NestedArray::setValue($elements, $parents, $currentElement);

      $webform->setElements($elements);
      $webform->save();

      $this->messenger()->addStatus($this->t('Question updated.'));
      $form_state->setRedirect('<current>');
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
  private function getElementParents(array $element, WebformInterface $webform, bool $includeSelf = TRUE): array {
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

}
