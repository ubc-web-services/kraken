<?php

declare(strict_types=1);

namespace Drupal\kraken\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Page preprocess hooks for kraken.
 */
class ThemeSuggestionHooks
{

    /**
     * Implements hook_theme_suggestions_HOOK_alter().
     */
    #[Hook('theme_suggestions_block_alter')]
    public function blockSuggestionsAlter(array &$suggestions, array $variables): void
    {
        // Block suggestions for custom block bundles.
        if (isset($variables['elements']['content']['#block_content'])) {
            array_splice($suggestions, 1, 0, 'block__bundle__' . $variables['elements']['content']['#block_content']->bundle());
        }
    }

    /**
     * Implements hook_theme_suggestions_HOOK_alter().
     */
    #[Hook('theme_suggestions_search_form_alter')]
    public function searchFormSuggestionsAlter(array &$suggestions, array $variables): void
    {
        $form['basic']['#attributes']['class'][] = 'sm--flex';
        $form['basic']['keys']['#attributes']['placeholder'] = t('Search...');
        $form['basic']['keys']['#attributes']['class'][] = 'py-[.65em]';
        $form['basic']['submit']['#attributes']['class'][] = 'unit-button--dark self-end flex-none mt-6 sm--mt-0';
        $form['help_link']['#options']['attributes']['class'] = 'unit-button--light text-xs mt-6';
        $form['advanced']['submit']['#attributes']['class'][] = 'unit-button--dark';
    }

    /**
     * Implements hook_theme_suggestions_HOOK_alter().
     */
    #[Hook('theme_suggestions_page_alter')]
    public function pageSuggestionsAlter(array &$suggestions, array $variables): void
    {
        // Get current node.
        // Added check for revisions path due to fatal error as per https://www.drupal.org/forum/support/theme-development/2015-07-02/how-to-add-in-drupal-8-a-custom-suggestion-page-template
        if (($node = \Drupal::request()->attributes->get('node')) && (!str_contains($_SERVER['REQUEST_URI'], "revisions"))) {
            array_splice($suggestions, 1, 0, 'page__node_type__' . $node->getType());
        }
        // check the system path
        $route_name = \Drupal::routeMatch()->getRouteName();
        switch ($route_name) {
            case 'system.401':
                // Unauthorized Access.
                $error = 401;
                break;

            case 'system.403':
                // Access Denied.
                $error = 403;
                break;

            case 'system.404':
                // Page Not Found.
                $error = 404;
                break;
        }
        // Add the Error Type as a template suggestion.
        if (isset($error)) {
            $suggestions[] = 'page__' . $error;
        }
    }

    /**
     * Implements hook_theme_suggestions_HOOK_alter().
     */
    #[Hook('theme_suggestions_form_element_alter')]
    public function formElementSuggestionsAlter(array &$suggestions, array $variables): void
    {
        $element = $variables['element'];

        // Add suggestion based on element type
        if (isset($element['#type'])) {
            $suggestions[] = 'form_element__' . $element['#type'];
        }

        // Add suggestion based on element name
        if (isset($element['#name'])) {
            $suggestions[] = 'form_element__' . str_replace('-', '_', $element['#name']);
        }

        // Add suggestion based on form ID
        if (isset($element['#array_parents'][0])) {
            $suggestions[] = 'form_element__' . $element['#array_parents'][0];
        }

        // Combine form ID and element type
        if (isset($element['#array_parents'][0]) && isset($element['#type'])) {
            $suggestions[] = 'form_element__' . $element['#array_parents'][0] . '__' . $element['#type'];
        }
    }

    /**
     * Implements hook_theme_suggestions_HOOK_alter() for views_view.
     */ 
    /*#[Hook('theme_suggestions_views_view_alter')]
    public function viewsViewSuggestionsAlter(array $variables): array
    {
        $suggestions = [];
        $view = $variables['view'];

        // theme view more link
        $variables['more']['#options']['attributes']['class'][] = 'text-sm unit-button unit-button--light';

        $suggestions[] = 'views_view__' . $view->id();
        $suggestions[] = 'views_view__' . $view->current_display;
        $suggestions[] = 'views_view__' . $view->id() . '__' . $view->current_display;

        return $suggestions;
    }
    */

}