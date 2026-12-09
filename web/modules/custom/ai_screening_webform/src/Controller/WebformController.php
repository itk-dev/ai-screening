<?php

declare(strict_types=1);

namespace Drupal\ai_screening_webform\Controller;

use Drupal\ai_screening_webform\ConfigHelper;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Link;
use Drupal\Core\Render\Element;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Url;
use Drupal\webform\WebformInterface;

/**
 * Webform controller.
 */
final class WebformController extends ControllerBase {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityManager,
    private readonly ConfigHelper $configHelper,
  ) {
  }

  /**
   * Builds the response.
   */
  public function index(): array {
    $webforms = $this->loadWebforms();
    $header = [
      'title' => $this->t('Title', options: ['context' => 'ai_screening_webform']),
      'description' => $this->t('Description', options: ['context' => 'ai_screening_webform']),
      'actions' => $this->t('Actions', options: ['context' => 'ai_screening_webform']),
    ];
    $rows = array_map(fn (WebformInterface $webform): array => [
      'title' => $webform->label(),
      'description' => [
        'data' => [
          '#markup' => $webform->getDescription(),
        ],
      ],
      'actions' => [
        'data' => [
          '#type' => 'operations',
          '#dropbutton_type' => 'small',
          '#links' => [
            'show_elements' => [
              'title' => $this->t('Show elements', options: ['context' => 'ai_screening_webform']),
              'url' => Url::fromRoute(
              'ai_screening_webform.webform_elements',
              [
                'webform' => $webform->id(),
              ],
              ),
            ],
          ],
        ],
      ],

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
      'title' => $this->t('Title', options: ['context' => 'ai_screening_webform']),
      'actions' => $this->t('Actions', options: ['context' => 'ai_screening_webform']),
    ];
    $rows = [];

    $appendRows = function (array $element, string $elementKey, int $level = 0) use ($webform, $header, &$rows, &$appendRows) {
      $overriddenValues = $this->configHelper->getOverrideValues($webform, $elementKey);
      $children = Element::children($element);
      $row = [
        'title' => [
          'data' => [
            // @todo There must be a better way to indent content!
            '#type' => 'container',
            'title' => [
              '#markup' => $overriddenValues['title'] ?? $element['#title'] ?? $elementKey,
            ],
            '#attributes' => [
              'style' => sprintf('padding-left: %dem', $level),
            ],
          ],
        ],
      ];
      if (count($children) > 0) {
        $row['title'] += [
          'header' => TRUE,
          'colspan' => count($header),
        ];
      }
      else {
        $row += [
          'actions' => [
            'data' => [
              '#type' => 'operations',
              '#dropbutton_type' => 'small',
              '#links' => [
                'edit' => [
                  'title' => $this->t('Edit', options: ['context' => 'ai_screening_webform']),
                  'url' => Url::fromRoute(
                    'ai_screening_webform.webform_element',
                    [
                      'webform' => $webform->id(),
                      'element' => $elementKey,
                    ],
                  ),
                ],
              ],
            ],
          ],
        ];
      }
      $rows[] = [
        'data' => $row,
        'id' => $webform->id() . '-' . $elementKey,
      ];

      foreach ($children as $child) {
        $appendRows($element[$child], level: $level + 1, elementKey: $child);
      }
    };

    foreach ($elements as $elementKey => $element) {
      $appendRows($element, elementKey: $elementKey);
    }

    if ($webform->access('update')) {
      $build['actions']['edit_webform'] = Link::createFromRoute(
        $this->t('Edit webform', options: ['context' => 'ai_screening_webform']),
        'entity.webform.edit_form',
        [
          'webform' => $webform->id(),
        ],
      )->toRenderable() + [
          // @fixme: The action-link class (probably) depends on a specific theme.
        '#attributes' => ['class' => ['action-link']],
      ];
    }

    // https://api.drupal.org/api/drupal/core%21lib%21Drupal%21Core%21Render%21Element%21Table.php/class/Table/11.x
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
  public function indexTitle(): TranslatableMarkup {
    return $this->t('Webforms', options: ['context' => 'ai_screening_webform']);
  }

  /**
   * Route _title_callback implementation.
   */
  public function elementsTitle(WebformInterface $webform): TranslatableMarkup {
    return $this->t('Elements on %webform', [
      '%webform' => $webform->label(),
    ], options: ['context' => 'ai_screening_webform']);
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
