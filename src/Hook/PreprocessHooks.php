<?php

declare(strict_types=1);

namespace Drupal\kraken\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Extension\ThemeSettingsProvider;
use Drupal\Core\Render\Markup;
use Drupal\Component\Utility\Html;
use Drupal\file\Entity\File;

/**
 * Page preprocess hooks for kraken.
 */
class PreprocessHooks
{

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_html')]
    public function preprocessHtml(array &$variables): void
    {
        $themeSettingsProvider = \Drupal::service(ThemeSettingsProvider::class);

        if (!empty($variables['page']['featured'])) {
            $variables['attributes']['class'][] = 'featured';
        }

        if ($themeSettingsProvider->getSetting('clf_faculty', 'kraken') == TRUE) {
            $variables['attributes']['class'][] = 'show-faculty';
        }

        /* add a body class if we are using the bootstrap js framework */
        $variables['attributes']['class'][] = 'js-bootstrap';
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_page')]
    public function preprocessPage(array &$variables): void
    {
        // Since the title and the shortcut link are both block level elements,
        // positioning them next to each other is much simpler with a wrapper div.
        if (!empty($variables['title_suffix']['add_or_remove_shortcut']) && $variables['title']) {
            // Add a wrapper div using the title_prefix and title_suffix render
            // elements.
            $variables['title_prefix']['shortcut_wrapper'] = [
                '#markup' => '<div class="clearfix shortcut-wrapper">',
                '#weight' => 100,
            ];
            $variables['title_suffix']['shortcut_wrapper'] = [
                '#markup' => '</div>',
                '#weight' => -99,
            ];
            // Make sure the shortcut link is the first item in title_suffix.
            $variables['title_suffix']['add_or_remove_shortcut']['#weight'] = -100;
        }

        // Add in our custom theme variables so we can use them in page.twig
        // general options.
        $themeSettingsProvider = \Drupal::service(ThemeSettingsProvider::class);
        $variables['clf_sticky'] = (bool) $themeSettingsProvider->getSetting('clf_sticky', 'kraken');
        $variables['color_version'] = $themeSettingsProvider->getSetting('clf_version', 'kraken');
        $variables['clf_version'] = $themeSettingsProvider->getSetting('clf_version', 'kraken');
        $variables['cwl_option'] = $themeSettingsProvider->getSetting('cwl_site', 'kraken');
        $variables['layout_option'] = $themeSettingsProvider->getSetting('clf_layout', 'kraken');
        $variables['campus_option'] = $themeSettingsProvider->getSetting('clf_unit_campus', 'kraken');
        $variables['faculty_option'] = $themeSettingsProvider->getSetting('clf_faculty', 'kraken') ? FALSE : TRUE;
        $variables['faculty_name'] = $themeSettingsProvider->getSetting('clf_faculty_name', 'kraken');
        $variables['unit_name'] = $themeSettingsProvider->getSetting('clf_unitname', 'kraken');

        // Search options.
        $variables['searchlabel_option'] = $themeSettingsProvider->getSetting('clf_searchlabel', 'kraken');
        $variables['searchdomain_option'] = $themeSettingsProvider->getSetting('clf_searchdomain', 'kraken');

        // Footer options.
        $variables['address_option'] = $themeSettingsProvider->getSetting('clf_streetaddr', 'kraken');
        $variables['locality_option'] = $themeSettingsProvider->getSetting('clf_locality', 'kraken');
        $variables['region_option'] = $themeSettingsProvider->getSetting('clf_region', 'kraken');
        $variables['country_option'] = $themeSettingsProvider->getSetting('clf_country', 'kraken');
        $variables['postal_option'] = $themeSettingsProvider->getSetting('clf_postal', 'kraken');
        $variables['phone_option'] = $themeSettingsProvider->getSetting('clf_telephone', 'kraken');
        $variables['fax_option'] = $themeSettingsProvider->getSetting('clf_fax', 'kraken');
        $variables['email_option'] = $themeSettingsProvider->getSetting('clf_email', 'kraken');
        $variables['website_option'] = $themeSettingsProvider->getSetting('clf_website', 'kraken');

        // Social media options.
        $variables['facebook_option'] = $themeSettingsProvider->getSetting('clf_social_facebook', 'kraken');
        $variables['instagram_option'] = $themeSettingsProvider->getSetting('clf_social_instagram', 'kraken');
        $variables['linkedin_option'] = $themeSettingsProvider->getSetting('clf_social_linkedin', 'kraken');
        $variables['twitter_option'] = $themeSettingsProvider->getSetting('clf_social_twitter', 'kraken');
        $variables['youtube_option'] = $themeSettingsProvider->getSetting('clf_social_youtube', 'kraken');

        // Svg options.
        $variables['icon_cart'] = $themeSettingsProvider->getSetting('svg_icon_cart', 'kraken') ? TRUE : FALSE;
        $variables['icon_clock'] = $themeSettingsProvider->getSetting('svg_icon_clock', 'kraken') ? TRUE : FALSE;
        $variables['icon_discussion'] = $themeSettingsProvider->getSetting('svg_icon_discussion', 'kraken') ? TRUE : FALSE;
        $variables['icon_facebook'] = $themeSettingsProvider->getSetting('svg_icon_facebook', 'kraken') ? TRUE : FALSE;
        $variables['icon_home'] = $themeSettingsProvider->getSetting('svg_icon_home', 'kraken') ? TRUE : FALSE;
        $variables['icon_instagram'] = $themeSettingsProvider->getSetting('svg_icon_instagram', 'kraken') ? TRUE : FALSE;
        $variables['icon_linkedin'] = $themeSettingsProvider->getSetting('svg_icon_linkedin', 'kraken') ? TRUE : FALSE;
        $variables['icon_location'] = $themeSettingsProvider->getSetting('svg_icon_location', 'kraken') ? TRUE : FALSE;
        $variables['icon_mail'] = $themeSettingsProvider->getSetting('svg_icon_mail', 'kraken') ? TRUE : FALSE;
        $variables['icon_pencil'] = $themeSettingsProvider->getSetting('svg_icon_pencil', 'kraken') ? TRUE : FALSE;
        $variables['icon_phone'] = $themeSettingsProvider->getSetting('svg_icon_phone', 'kraken') ? TRUE : FALSE;
        $variables['icon_play'] = $themeSettingsProvider->getSetting('svg_icon_play', 'kraken') ? TRUE : FALSE;
        $variables['icon_settings'] = $themeSettingsProvider->getSetting('svg_icon_settings', 'kraken') ? TRUE : FALSE;
        $variables['icon_speech'] = $themeSettingsProvider->getSetting('svg_icon_speech', 'kraken') ? TRUE : FALSE;
        $variables['icon_star'] = $themeSettingsProvider->getSetting('svg_icon_star', 'kraken') ? TRUE : FALSE;
        $variables['icon_twitter'] = $themeSettingsProvider->getSetting('svg_icon_twitter', 'kraken') ? TRUE : FALSE;
        $variables['icon_user'] = $themeSettingsProvider->getSetting('svg_icon_user', 'kraken') ? TRUE : FALSE;
        $variables['icon_vimeo'] = $themeSettingsProvider->getSetting('svg_icon_vimeo', 'kraken') ? TRUE : FALSE;
        $variables['icon_youtube'] = $themeSettingsProvider->getSetting('svg_icon_youtube', 'kraken') ? TRUE : FALSE;

        $unit_signature = $themeSettingsProvider->getSetting('unit_signature', 'kraken');
        if (!empty($unit_signature) && ($sig = File::load($unit_signature[0]))) {
            $variables['sig_url'] = \Drupal::service('file_url_generator')->generateAbsoluteString($sig->getFileUri());
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_maintenance_page')]
    public function preprocessMaintentancePage(array &$variables): void
    {
        // By default, site_name is set to Drupal if no db connection is available
        // or during site installation. Setting site_name to an empty string makes
        // the site and update pages look cleaner.
        // @see template_preprocess_maintenance_page
        if (!$variables['db_is_active']) {
            $variables['site_name'] = '';
        }

        // kraken has custom styling for the maintenance page.
        $variables['#attached']['library'][] = 'kraken/maintenance_page';
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_node')]
    public function preprocessNode(array &$variables): void
    {
        // Remove the "Add new comment" link on teasers or when the comment form is
        // displayed on the page.
        if ($variables['teaser'] || !empty($variables['content']['comments']['comment_form'])) {
            unset($variables['content']['links']['comment']['#links']['comment-add']);
        }

        // Set event date variables in node event templates
        $node = $variables['node'];
        $node_type = $node->getType();

        if ((($node_type == 'ubc_event') && ($node->hasField('field_event_date') && !$node->get('field_event_date')->isEmpty()))) {

            $timezone = date_default_timezone_get();
            $formatter = \Drupal::service('date.formatter');
            $date = $node->get('field_event_date')->getValue();

            $start_date_value = $date[0]['value'];
            $end_date_value = $date[0]['end_value'];
            $stime = strtotime($start_date_value . ' UTC');
            $etime = strtotime($end_date_value . ' UTC');

            $startvalue = $formatter->format($stime, 'custom', 'Ymd', $timezone);
            $endvalue = $formatter->format($etime, 'custom', 'Ymd', $timezone);
            $startyear = $formatter->format($stime, 'custom', 'Y', $timezone);
            $endyear = $formatter->format($etime, 'custom', 'Y', $timezone);
            $startday = $formatter->format($stime, 'custom', 'F j', $timezone);
            $endday = $formatter->format($etime, 'custom', 'F j', $timezone);
            $starttime = $formatter->format($stime, 'custom', 'g:i a', $timezone);
            $endtime = $formatter->format($etime, 'custom', 'g:i a', $timezone);

            $variables['startvalue'] = $startvalue;
            $variables['endvalue'] = $endvalue;
            $variables['startyear'] = $startyear;
            $variables['endyear'] = $endyear;
            $variables['startday'] = $startday;
            $variables['endday'] = $endday;
            $variables['starttime'] = $starttime;
            $variables['endtime'] = $endtime;
            $variables['end_date_value'] = $end_date_value;
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_block')]
    public function preprocessBlock(array &$variables): void
    {
        // Add a clearfix class to system branding blocks.
        if ($variables['plugin_id'] == 'system_branding_block') {
            $variables['attributes']['class'][] = 'clearfix';
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_field')]
    public function preprocessField(array &$variables): void
    {
        $element = $variables['element'];
        if ($element['#field_type'] == 'taxonomy_term_reference') {
            $variables['title_attributes']['class'][] = 'field-label';
            if ($variables['element']['#label_display'] == 'inline') {
                $variables['title_attributes']['class'][] = 'inline';
            }
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_breadcrumb')]
    public function preprocessBreadcrumb(array &$variables): void
    {
        if (($node = \Drupal::request()->attributes->get('node')) && $variables['breadcrumb'] && (!str_contains($_SERVER['REQUEST_URI'], "revisions"))) {
            $variables['breadcrumb'][] = [
            'text' => $node->getTitle()
            ];
            // need to cache via path
            $variables['#cache']['contexts'][] = 'url.path';
            $variables['#cache']['tags'][] = "node:{$node->nid->value}";
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_links')]
    public function preprocessLinks(array &$variables): void
    {
        if (isset($variables['links']['node-readmore']['link'])) {
            $variables['links']['node-readmore']['link']['#options']['attributes']['class'][] = 'unit-button unit-button--simple unit-button--has-icon-right unit-button--animate-icon mt-4';
            $variables['links']['node-readmore']['link']['#title'] = Markup::create('Explore <svg role="img" class="unit-button__icon" viewBox="0 0 64 64"><use xlink:href="#icon-caret"></use></svg>');
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_form_element')]
    public function preprocessFormElement(array &$variables): void
    {
        $element = $variables['element'];
        // Modify the label classes per element type (alaso see form-element-label.html.twig)
        // Ensure the label attribute array exists.
        if (empty($variables['label']['#attributes']['class'])) {
            $variables['label']['#attributes']['class'] = [];
        }

        // Base classes for all form labels.
        $base_classes = ['form-label', 'js-form-label'];

        // Type-specific classes.
        $type_classes = [
            'checkbox' => ['form-label--checkbox', 'flex-1', 'ms-2'],
            'checkboxes' => ['form-label--checkboxes', 'pb-1'],
            'radio' => ['form-label--radio', 'flex-1', 'ms-2'],
            'radios' => ['form-label--radios', 'pb-1'],
        ];

        // Default/fallback classes (when no type-specific set is found).
        $default_classes = ['form-label--default', 'pb-1'];

        // Merge base classes first.
        $variables['label']['#attributes']['class'] = array_merge(
            $variables['label']['#attributes']['class'],
            $base_classes
        );

        // Determine the element type, if present.
        $type = $element['#type'] ?? NULL;

        if ($type && isset($type_classes[$type])) {
            // Merge in type-specific classes.
            $variables['label']['#attributes']['class'] = array_merge(
            $variables['label']['#attributes']['class'],
            $type_classes[$type]
            );
        }
        else {
            // Fallback: merge in default classes.
            $variables['label']['#attributes']['class'] = array_merge(
            $variables['label']['#attributes']['class'],
            $default_classes
            );
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_entity_embed_container')]
    public function preprocessEntityEmbedContainer(array &$variables): void
    {
        if (!empty($variables['attributes']['class'][1])) {
            $class_custom = $variables['attributes']['class'][1];
            unset($variables['attributes']['class'][1]);
            $html_string = $variables['children']->__toString();
            $DOM_object = Html::load($html_string);
            foreach ($DOM_object->getElementsByTagName('img') as $img) {
            $class = $img->getAttribute('class');
            if (!empty($class)) {
                $img->setAttribute('class', $class . ' ' . $class_custom);
            } else {
                $img->setAttribute('class', $class_custom);
            }
            }
            $html_string = Html::serialize($DOM_object);
            $variables['children'] = $variables['children']->create($html_string);
        }
    }

    /**
     * Implements hook_preprocess_HOOK().
     */
    #[Hook('preprocess_image_widget')]
    public function preprocessImageWidget(array &$variables): void
    {
        $data = &$variables['data'];

        // This prevents image widget templates from rendering preview container HTML
        // to users that do not have permission to access these previews.
        // @todo revisit in https://drupal.org/node/953034
        // @todo revisit in https://drupal.org/node/3114318
        if (isset($data['preview']['#access']) && $data['preview']['#access'] === FALSE) {
            unset($data['preview']);
        }
    }
}

