<?php

declare(strict_types=1);

namespace Drupal\osu_paragraphs\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hooks for the OSU Paragraphs Module.
 */
class OsuParagraphHooks {

  /**
   * Implements hook_preprocess_HOOK().
   */
  #[Hook('preprocess_paragraph_osu_tab_wrapper')]
  public function tabWrapper(&$variables): void {
    // Attach the library to your specific paragraphs bundle.
    $variables['#attached']['library'][] = 'osu_paragraphs/vertical-tabs';
  }

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme($existing, $type, $theme, $path): array {
    // Need to register our paragraph templates here so they get picked up.
    return [
      'paragraph__osu_tab_content' => [
        'base hook' => 'paragraph',
      ],
      'paragraph__osu_tab_wrapper' => [
        'base hook' => 'paragraph',
      ],
    ];
  }

  /**
   * Implements hook_theme_suggestions_HOOK_alter().
   */
  #[Hook('theme_suggestions_paragraph_alter')]
  public function themeParagraphSuggestionsAlter(array &$suggestions, array &$variables): void {
    $paragraph = $variables['elements']['#paragraph'];
    $bundle = $paragraph->bundle();
    $suggestions[] = 'paragraph__osu_paragraphs__' . $bundle;
  }

}
