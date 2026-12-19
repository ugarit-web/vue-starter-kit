<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Localization;

/**
 * One language file of a language code: the packaged lines, and the overlay written by the panel.
 *
 * `key` addresses it in a route (`i18n.locale`, `validation`, `json`). The JSON group is the
 * application's `{locale}.json`. Other groups are PHP files.
 */
final class LanguageFile
{
    /**
     * @param  array<string, string>  $baseline  Packaged lines, dotted keys.
     * @param  array<string, string>  $override  Panel overlay, dotted keys.
     */
    public function __construct(
        public string $key,
        public string $namespace,
        public string $group,
        public string $locale,
        public array $baseline,
        public array $override,
        public bool $detailed = false,
    ) {}

    /**
     * A copy that carries its lines, for the file page.
     */
    public function detailed(): self
    {
        $copy = clone $this;
        $copy->detailed = true;

        return $copy;
    }

    /**
     * The label a person reads (`i18n::locale`, `validation`, `json`).
     */
    public function label(): string
    {
        if ($this->group === 'json') {
            return $this->locale.'.json';
        }

        return $this->namespace === '*' ? $this->group : $this->namespace.'::'.$this->group;
    }

    /**
     * Packaged lines covered by the overlay.
     *
     * @return array<string, string>
     */
    public function lines(): array
    {
        return array_replace($this->baseline, $this->override);
    }

    /**
     * The document a download offers and an upload sends back.
     *
     * @return array{namespace: string, group: string, locale: string, lines: array<string, string>}
     */
    public function document(): array
    {
        return [
            'namespace' => $this->namespace,
            'group' => $this->group,
            'locale' => $this->locale,
            'lines' => $this->lines(),
        ];
    }

    /**
     * Suggested download name.
     */
    public function filename(): string
    {
        $namespace = $this->namespace === '*' ? 'app' : $this->namespace;

        return $this->locale.'-'.$namespace.'-'.$this->group.'.json';
    }

    /**
     * One row per line. Placeholders come from the packaged line when it exists.
     *
     * @return list<array<string, mixed>>
     */
    public function rows(): array
    {
        $merged = $this->lines();
        $keys = array_values(array_unique([
            ...array_keys($this->baseline),
            ...array_keys($this->override),
        ]));
        sort($keys);

        $rows = [];

        foreach ($keys as $key) {
            $baseline = $this->baseline[$key] ?? null;
            $value = $merged[$key] ?? '';
            $source = is_string($baseline) ? $baseline : $value;

            $rows[] = [
                'key' => $key,
                'baseline' => $baseline,
                'value' => $value,
                'overridden' => array_key_exists($key, $this->override),
                'placeholders' => Placeholders::names($source),
                'plural_warning' => is_string($baseline) && Placeholders::pluralChanged($baseline, $value),
            ];
        }

        return $rows;
    }
}
