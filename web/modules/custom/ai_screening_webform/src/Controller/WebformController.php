<?php

declare(strict_types=1);

namespace Drupal\ai_screening_webform\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Link;
use Drupal\Core\Render\Element;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\WebformInterface;

/**
 * Webform controller.
 */
final class WebformController extends ControllerBase {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityManager,
  ) {
  }

  /**
   * Builds the response.
   */
  public function index(): array {
    $webforms = $this->loadWebforms();
    $header = [
      'title' => $this->t('Title'),
      'actions' => $this->t('Actions'),
    ];
    $rows = array_map(fn (WebformInterface $webform): array => [
      'title' => $webform->label(),
      'actions' => Link::createFromRoute(
        $this->t('Show questions'), 'ai_screening_webform.webform_elements',
        [
          'webform' => $webform->id(),
        ],
      ),
    ], $webforms);

    $build['content'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
    ];

    return $build;
  }

  /**
   * Builds the response.
   */
  public function elements(WebformInterface $webform): array {
    $elements = $webform->getElementsDecoded();
    $header = [
      'title' => $this->t('Title'),
      'actions' => $this->t('Actions'),
    ];
    $rows = [];

    $appendRows = function (array $element, int $level = 0, ?string $elementKey = NULL) use ($webform, &$rows, &$appendRows) {
      $children = Element::children($element);
      $row = [
        'title' => [
          'data' => $element['#title'] ?? $elementKey,
          // @todo There must be a better way to do this!
          'style' => sprintf('padding-left: %dem', $level + 2),
        ],
      ];
      if (count($children) > 0) {
        $row['title'] += [
          'header' => TRUE,
          'colspan' => 2,
        ];
      }
      else {
        $row += [
          'actions' => Link::createFromRoute(
            $this->t('Edit'), 'ai_screening_webform.webform_element',
            [
              'webform' => $webform->id(),
              'element' => $elementKey,
            ],
          ),
        ];
      }
      $rows[] = $row;

      foreach ($children as $child) {
        $appendRows($element[$child], level: $level + 1, elementKey: $child);
      }
    };

    foreach ($elements as $element) {
      $appendRows($element);
    }

    $build['actions'] = [
      'cancel' => Link::createFromRoute(
          $this->t('Back to webform list'),
          'ai_screening_webform.webform_index',
      )->toRenderable() + [
          // @fixme: The action-link class (probably) depends on a specific theme.
        '#attributes' => ['class' => ['action-link']],
      ],
    ];

    if ($webform->access('update')) {
      $build['actions']['edit_webform'] = Link::createFromRoute(
        $this->t('Edit webform'),
        'entity.webform.edit_form',
        [
          'webform' => $webform->id(),
        ],
      )->toRenderable() + [
          // @fixme: The action-link class (probably) depends on a specific theme.
        '#attributes' => ['class' => ['action-link']],
      ];
    }

    $build['content'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
    ];

    return $build;
  }

  /**
   * Route _title_callback implementation.
   */
  public function elementsTitle(WebformInterface $webform): TranslatableMarkup {
    return $this->t('Questions on %webform', [
      '%webform' => $webform->label(),
    ]);
  }

  /**
   * Load webforms.
   *
   * @return \Drupal\webform\WebformInterface[]
   *   The webforms.
   */
  private function loadWebforms(): array {
    $storage = $this->entityManager->getStorage('webform');

    return $storage->loadMultiple();
  }

}
