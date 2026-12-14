<?php

declare(strict_types=1);

namespace Drupal\kraken\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Form hooks for mytheme.
 */
class FormHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_form_FORM_ID_alter() for search_block_form.
   */
  #[Hook('form_search_block_form_alter')]
  public function searchBlockFormAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    $form['keys']['#theme_wrappers'] = NULL;
    $form['keys']['#prefix'] = '<div class="flex">';
    $form['keys']['#attributes']['placeholder'] = t('Search...');
    $form['keys']['#attributes']['class'][] = 'flex-1 mt-6';
    $form['actions']['#theme_wrappers'] = NULL;
    $form['actions']['submit']['#attributes']['class'][] = 'flex-no-grow';
    $form['actions']['#suffix'] = '</div>';
  }

  /**
   * Implements hook_form_FORM_ID_alter() for user_login_form.
   */
  #[Hook('form_user_login_form_alter')]
  public function userLoginFormAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    $form['actions']['#theme_wrappers'] = NULL;
    $form['actions']['submit']['#attributes']['class'][] = 'mt-6';
    $form['actions']['submit']['#value'] = t('Drupal login');
  }

  /**
   * Implements hook_form_FORM_ID_alter() for views_exposed_form.
   */
  #[Hook('form_views_exposed_form_alter')]
  public function viewsExposedFormAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    $form['actions']['#theme_wrappers'] = NULL;
    $form['actions']['submit']['#attributes']['class'][] = 'mt-6';
    $form['actions']['submit']['#value'] = t('Drupal login');
  }

}