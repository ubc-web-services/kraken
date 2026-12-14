<?php

declare(strict_types=1);

namespace Drupal\kraken\Hook;

use Drupal\Core\Extension\ThemeExtensionList;
use Drupal\Core\Extension\ThemeSettingsProvider;
use Drupal\Core\Hook\Attribute\Hook;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Page hooks for kraken.
 */
class PageHooks
{

    public function __construct(
        protected ThemeSettingsProvider $themeSettings,
        #[Autowire(service: 'extension.list.theme')]
        protected ThemeExtensionList $themeList,
    ) {}

    /**
     * Implements hook_page_attachments_alter().
     */
    #[Hook('page_attachments_alter')]
    public function pageAttachmentsAlter(array &$attachments): void
    {
        $this->attachLibraries($attachments);
        $this->attachMetaTags($attachments);
        $this->attachLinkTags($attachments);
        $this->attachStyle($attachments);
        $attachments['#cache']['tags'][] = 'config:kraken.settings';
    }

    /**
     * Gets a kraken theme setting.
     */
    protected function setting(string $name): mixed
    {
        return $this->themeSettings->getSetting($name, 'kraken');
    }

    /**
     * Attaches libraries based on theme settings.
     */
    protected function attachLibraries(array &$attachments): void
    {
        $version = $this->setting('clf_version');
        $libraries = ['kraken/clf-' . $version];

        if ($this->setting('clf_dark_mode')) {
            $libraries[] = 'kraken/clf-dark-mode';
        }
        if ($version != '8' && $this->setting('clf_widen')) {
            $libraries[] = 'kraken/clf-legacy--widen';
        }
        if ($version != '8' && $this->setting('clf_widen_more')) {
            $libraries[] = 'kraken/clf-legacy--widen-more';
        }
        if ($this->setting('clf_sticky')) {
            $libraries[] = 'kraken/sticky-header';
        }

        $fonts = $this->setting('clf_fonts');
        if ($fonts == 'legacy-dev') {
            $libraries[] = 'kraken/clf-whitney-dev';
        }
        if ($fonts == 'legacy-prod') {
            $libraries[] = 'kraken/clf-whitney-prod';
        }

        foreach ($libraries as $library) {
            $attachments['#attached']['library'][] = $library;
        }
    }

    /**
     * Attaches meta tags.
     */
    protected function attachMetaTags(array &$attachments): void
    {
        $path = base_path() . $this->themeList->getPath('kraken');

        $meta = [
            'viewport' => 'width=device-width, initial-scale=1',
            'theme-color' => '#002145',
            'msapplication-TileColor' => '#002145',
            'msapplication-config' => $path . '/img/favicons/browserconfig.xml',
        ];
        if ($this->setting('clf_noindex')) {
            $meta['robots'] = 'noindex, nofollow';
        }
        if ($code = $this->setting('clf_google_verify')) {
            $meta['google-site-verification'] = $code;
        }
        if ($code = $this->setting('clf_bing_verify')) {
            $meta['msvalidate.01'] = $code;
        }

        foreach ($meta as $name => $content) {
            $attachments['#attached']['html_head'][] = [
                ['#tag' => 'meta', '#attributes' => ['name' => $name, 'content' => $content]],
                $name,
            ];
        }
    }

    /**
     * Attaches link tags for icons and fonts.
     */
    protected function attachLinkTags(array &$attachments): void
    {
        $path = base_path() . $this->themeList->getPath('kraken') . '/img/favicons/';

        $links = [
            'shortcut-icon' => ['rel' => 'icon', 'sizes' => 'any', 'href' => $path . 'favicon.ico'],
            'svg-icon' => ['rel' => 'icon', 'type' => 'image/svg+xml', 'href' => $path . 'favicon.svg'],
            'apple-touch-icon' => ['rel' => 'apple-touch-icon', 'sizes' => '180x180', 'href' => $path . 'apple-touch-icon.png'],
            'mask-icon' => ['rel' => 'mask-icon', 'color' => '#002145', 'href' => $path . 'safari-pinned-tab.svg'],
        ];
        if ($this->setting('clf_fonts') == 'default') {
            $links['google-fonts-preconnect'] = ['rel' => 'preconnect', 'href' => 'https://themes.googleusercontent.com/'];
            $links['google-fonts-preconnect2'] = ['rel' => 'preconnect', 'href' => 'https://fonts.gstatic.com/'];
            $links['google-fonts'] = ['rel' => 'stylesheet', 'href' => 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Merriweather:wght@400;700&display=swap'];
        }

        foreach ($links as $key => $attributes) {
            $attachments['#attached']['html_head'][] = [
                ['#tag' => 'link', '#attributes' => $attributes],
                $key,
            ];
        }
    }

    /**
     * Attaches the inline CSS custom properties.
     */
    protected function attachStyle(array &$attachments): void
    {
        $fonts = $this->setting('clf_fonts');
        $sans = 'Arial, sans-serif';
        $serif = 'var(--text-font-stack)';

        if ($fonts == 'default') {
            $sans = 'open sans, Arial, sans-serif';
            $serif = 'merriweather, georgia, cambria, "Times New Roman", times, serif';
        } elseif ($fonts == 'legacy-dev' || $fonts == 'legacy-prod') {
            $sans = '"Whitney SSm A", "Whitney SSm B", Arial, sans-serif';
        }

        $css = ':root {
        --default-color-link: ' . $this->setting('clf_theme_link_colour') . ';
        --default-color-link-hover: ' . $this->setting('clf_theme_link_hover_colour') . ';
        --default-color-link-active: ' . $this->setting('clf_theme_link_active_colour') . ';
        --leading: ' . $this->setting('clf_theme_leading') . ';
        --base-font-size: ' . $this->setting('clf_theme_base_font_size') . ';
        --text-font-stack: ' . $sans . ';
        --alternate-font-stack: ' . $serif . ';
        --code-font-stack: menlo, monaco, consolas, "Liberation Mono", "Courier New", monospace;
        }
        #ubc7-unit { background-color: ' . $this->setting('clf_theme_unitbar_colour') . ' !important; }';

        $attachments['#attached']['html_head'][] = [
            ['#tag' => 'style', '#value' => $css],
            'unit-colour-css',
        ];
    }
}
