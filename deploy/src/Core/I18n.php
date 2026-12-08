<?php

namespace App\Core;

/**
 * Internationalization (i18n) handling
 */
class I18n
{
    private string $locale;
    private string $fallbackLocale;
    private array $translations = [];

    public function __construct()
    {
        $this->locale = $_ENV['APP_DEFAULT_LOCALE'] ?? 'ar';
        $this->fallbackLocale = $_ENV['APP_FALLBACK_LOCALE'] ?? 'en';

        // Load from session if available
        if (\App\Core\Session::has('locale')) {
            $this->setLocale(\App\Core\Session::get('locale'));
        }

        // Load translations
        $this->loadTranslations($this->locale);
        if ($this->locale !== $this->fallbackLocale) {
            $this->loadTranslations($this->fallbackLocale);
        }
    }

    public function setLocale(string $locale): void
    {
        $available = $this->getAvailableLocales();
        if (in_array($locale, $available, true)) {
            $this->locale = $locale;
            \App\Core\Session::set('locale', $locale);
            $this->loadTranslations($locale);
        }
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function getFallbackLocale(): string
    {
        return $this->fallbackLocale;
    }

    public function translate(string $key, array $replace = []): string
    {
        // Try current locale
        $translation = $this->getTranslation($key, $this->locale);

        // Fallback to fallback locale
        if ($translation === $key && $this->locale !== $this->fallbackLocale) {
            $translation = $this->getTranslation($key, $this->fallbackLocale);
        }

        // If still not found, return key
        if ($translation === $key) {
            return $key;
        }

        // Replace placeholders
        foreach ($replace as $placeholder => $value) {
            $translation = str_replace(':' . $placeholder, $value, $translation);
        }

        return $translation;
    }

    public function has(string $key, ?string $locale = null): bool
    {
        $locale = $locale ?? $this->locale;
        return isset($this->translations[$locale][$key]);
    }

    public function getAvailableLocales(): array
    {
        $locales = [];
        $dir = LANG_PATH;

        if (is_dir($dir)) {
            $files = @scandir($dir, SCANDIR_SORT_NONE);
            if ($files !== false) {
                foreach ($files as $file) {
                    if ($file === '.' || $file === '..') continue;
                    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                        $locales[] = pathinfo($file, PATHINFO_FILENAME);
                    }
                }
            }
        }

        return $locales;
    }

    private function loadTranslations(string $locale): void
    {
        $file = LANG_PATH . '/' . $locale . '.php';
        if (file_exists($file)) {
            $this->translations[$locale] = require $file;
        } else {
            $this->translations[$locale] = [];
        }
    }

    private function getTranslation(string $key, string $locale): string
    {
        $keys = explode('.', $key);
        $translations = $this->translations[$locale] ?? [];

        foreach ($keys as $k) {
            if (isset($translations[$k])) {
                $translations = $translations[$k];
            } else {
                return $key;
            }
        }

        return is_string($translations) ? $translations : $key;
    }
}