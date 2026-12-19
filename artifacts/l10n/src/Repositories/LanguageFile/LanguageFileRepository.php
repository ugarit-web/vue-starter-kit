<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Repositories\LanguageFile;

use Heritage\Support\Facades\File;
use Ugarit\Artifacts\L10n\Contracts\Repositories\LanguageFile\LanguageFileRepositoryInterface;
use Ugarit\Artifacts\L10n\Localization\LanguageFile;
use Ugarit\Artifacts\L10n\Localization\Placeholders;
use Ugarit\Artifacts\L10n\Models\Locale;
use UnexpectedValueException;

/**
 * Language files the translator loads for a language code.
 *
 * Packaged PHP and JSON stay untouched. The panel writes an overlay the loader already merges:
 * `lang/overrides/{locale}/` for application files (the path is registered when i18n boots)
 * and `lang/vendor/{namespace}/{locale}/` for an artifact namespace.
 */
class LanguageFileRepository implements LanguageFileRepositoryInterface
{
    /**
     * The language code whose files this locale edits (`ar` for `ar` and for `ar-PS`).
     */
    public function languageCode(Locale $locale): string
    {
        $locale->loadMissing('language');
        $code = $locale->language?->code;

        if (! is_string($code) || $code === '' || ! preg_match('/^[A-Za-z0-9_-]+$/', $code)) {
            throw new UnexpectedValueException('This locale has no language code.');
        }

        return $code;
    }

    /**
     * Every language file of the locale's language, without its lines.
     *
     * @return list<LanguageFile>
     */
    public function catalog(Locale $locale): array
    {
        $files = [];

        foreach ($this->sources($this->languageCode($locale)) as $source) {
            $files[] = $this->read($source);
        }

        usort($files, fn (LanguageFile $a, LanguageFile $b) => $a->label() <=> $b->label());

        return $files;
    }

    /**
     * One file with its lines, or null when the key is not a file of this language.
     */
    public function find(Locale $locale, string $key): ?LanguageFile
    {
        $source = $this->source($this->languageCode($locale), $key);

        return $source === null ? null : $this->read($source)->detailed();
    }

    /**
     * Placeholder names an edited value would drop.
     *
     * @param  array<string, string|null>  $lines
     * @return array<string, string>
     */
    public function placeholderErrors(Locale $locale, string $key, array $lines): array
    {
        $file = $this->find($locale, $key);

        if ($file === null) {
            return ['file' => 'This language file does not exist.'];
        }

        $errors = [];

        foreach ($lines as $line => $value) {
            if (! is_string($line) || ! $this->validKey($line)) {
                $errors['lines.'.(string) $line] = 'This key cannot be stored.';

                continue;
            }

            if ($value === null) {
                continue;
            }

            $baseline = $file->baseline[$line] ?? null;

            if (! is_string($baseline)) {
                continue;
            }

            $missing = Placeholders::missing($baseline, $value);

            if ($missing !== []) {
                $errors['lines.'.$line] = 'Keep the placeholders: '.implode(', ', array_map(
                    fn (string $name) => ':'.$name,
                    $missing,
                ));
            }
        }

        return $errors;
    }

    /**
     * Replace the overlay with the uploaded lines.
     *
     * @param  array<string, mixed>  $lines  Dotted or nested.
     */
    public function replace(Locale $locale, string $key, array $lines): LanguageFile
    {
        $code = $this->languageCode($locale);
        $source = $this->source($code, $key);

        if ($source === null) {
            throw new UnexpectedValueException('This language file does not exist.');
        }

        $flat = $this->flatten($lines);
        $errors = $this->placeholderErrors($locale, $key, $flat);

        if ($errors !== []) {
            throw new UnexpectedValueException($errors['file'] ?? reset($errors) ?: 'Invalid language file.');
        }

        $baseline = $this->readMap($source['baseline'], $source['kind']);
        $override = [];

        foreach ($flat as $line => $value) {
            if (($baseline[$line] ?? null) !== $value) {
                $override[$line] = $value;
            }
        }

        $this->write($source, $override);

        return $this->read($source)->detailed();
    }

    /**
     * Write one overlay line. Null removes it.
     */
    public function saveLine(Locale $locale, string $key, string $line, ?string $value): LanguageFile
    {
        if (! $this->validKey($line)) {
            throw new UnexpectedValueException('This key cannot be stored.');
        }

        $code = $this->languageCode($locale);
        $source = $this->source($code, $key);

        if ($source === null) {
            throw new UnexpectedValueException('This language file does not exist.');
        }

        $file = $this->read($source);
        $override = $file->override;

        if ($value === null || ($file->baseline[$line] ?? null) === $value) {
            unset($override[$line]);
        } else {
            $baseline = $file->baseline[$line] ?? null;

            if (is_string($baseline)) {
                $missing = Placeholders::missing($baseline, $value);

                if ($missing !== []) {
                    throw new UnexpectedValueException('Keep the placeholders: '.implode(', ', $missing));
                }
            }

            $override[$line] = $value;
        }

        $this->write($source, $override);

        return $this->read($source)->detailed();
    }

    /**
     * @return list<array{key: string, namespace: string, group: string, locale: string, baseline: string, override: string, kind: string}>
     */
    protected function sources(string $code): array
    {
        $sources = [];
        $directory = lang_path($code);

        if (is_dir($directory)) {
            foreach (File::files($directory) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $group = $file->getFilenameWithoutExtension();

                if (! $this->validKey($group)) {
                    continue;
                }

                $sources[] = $this->describe('*', $group, $code, 'php', $file->getPathname());
            }
        }

        $json = lang_path($code.'.json');

        if (is_file($json)) {
            $sources[] = $this->describe('*', 'json', $code, 'json', $json);
        }

        $loader = app('translator')->getLoader();

        if (! method_exists($loader, 'namespaces')) {
            return $sources;
        }

        foreach ($loader->namespaces() as $namespace => $hint) {
            if (! is_string($namespace) || ! $this->validKey($namespace) || ! is_string($hint)) {
                continue;
            }

            $namespaced = rtrim($hint, '/\\').DIRECTORY_SEPARATOR.$code;

            if (! is_dir($namespaced)) {
                continue;
            }

            foreach (File::files($namespaced) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $group = $file->getFilenameWithoutExtension();

                if (! $this->validKey($group)) {
                    continue;
                }

                $sources[] = $this->describe($namespace, $group, $code, 'php', $file->getPathname());
            }
        }

        return $sources;
    }

    /**
     * @return array{key: string, namespace: string, group: string, locale: string, baseline: string, override: string, kind: string}|null
     */
    protected function source(string $code, string $key): ?array
    {
        foreach ($this->sources($code) as $source) {
            if ($source['key'] === $key) {
                return $source;
            }
        }

        return null;
    }

    /**
     * @return array{key: string, namespace: string, group: string, locale: string, baseline: string, override: string, kind: string}
     */
    protected function describe(string $namespace, string $group, string $code, string $kind, string $baseline): array
    {
        $key = $namespace === '*' ? $group : $namespace.'.'.$group;

        $override = $namespace === '*'
            ? ($kind === 'json' ? lang_path('overrides/'.$code.'.json') : lang_path('overrides/'.$code.'/'.$group.'.php'))
            : lang_path('vendor/'.$namespace.'/'.$code.'/'.$group.'.php');

        return [
            'key' => $key,
            'namespace' => $namespace,
            'group' => $group,
            'locale' => $code,
            'baseline' => $baseline,
            'override' => $override,
            'kind' => $kind,
        ];
    }

    /**
     * @param  array{key: string, namespace: string, group: string, locale: string, baseline: string, override: string, kind: string}  $source
     */
    protected function read(array $source): LanguageFile
    {
        return new LanguageFile(
            key: $source['key'],
            namespace: $source['namespace'],
            group: $source['group'],
            locale: $source['locale'],
            baseline: $this->readMap($source['baseline'], $source['kind']),
            override: is_file($source['override']) ? $this->readMap($source['override'], $source['kind']) : [],
        );
    }

    /**
     * @param  array{override: string, kind: string}  $source
     * @param  array<string, string>  $override
     */
    protected function write(array $source, array $override): void
    {
        $path = $source['override'];

        if ($override === []) {
            if (is_file($path)) {
                File::delete($path);
            }

            return;
        }

        File::ensureDirectoryExists(dirname($path));
        ksort($override);

        if ($source['kind'] === 'json') {
            File::put($path, json_encode($override, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)."\n");

            return;
        }

        $export = var_export($this->expand($override), true);
        File::put($path, "<?php\n\nreturn {$export};\n");

        if (function_exists('opcache_invalidate')) {
            opcache_invalidate($path, true);
        }
    }

    /**
     * @return array<string, string>
     */
    protected function readMap(string $path, string $kind): array
    {
        if (! is_file($path)) {
            return [];
        }

        if ($kind === 'json') {
            $decoded = json_decode(File::get($path), true);

            return is_array($decoded) ? $this->flatten($decoded) : [];
        }

        $loaded = File::getRequire($path);

        return is_array($loaded) ? $this->flatten($loaded) : [];
    }

    /**
     * @param  array<mixed, mixed>  $tree
     * @return array<string, string>
     */
    protected function flatten(array $tree, string $prefix = ''): array
    {
        $flat = [];

        foreach ($tree as $key => $value) {
            $segment = (string) $key;
            $full = $prefix === '' ? $segment : $prefix.'.'.$segment;

            if (is_array($value)) {
                if (! preg_match('/^[A-Za-z0-9_-]+$/', $segment)) {
                    continue;
                }

                $flat += $this->flatten($value, $full);

                continue;
            }

            if (! $this->validKey($full)) {
                continue;
            }

            if (is_string($value) || is_int($value) || is_float($value)) {
                $flat[$full] = (string) $value;
            }
        }

        return $flat;
    }

    /**
     * @param  array<string, string>  $dotted
     * @return array<string, mixed>
     */
    protected function expand(array $dotted): array
    {
        $tree = [];

        foreach ($dotted as $key => $value) {
            $parts = explode('.', $key);
            $last = array_pop($parts);
            $cursor = &$tree;

            foreach ($parts as $segment) {
                if (! isset($cursor[$segment]) || ! is_array($cursor[$segment])) {
                    $cursor[$segment] = [];
                }

                $cursor = &$cursor[$segment];
            }

            $cursor[$last] = $value;
            unset($cursor);
        }

        return $tree;
    }

    protected function validKey(string $key): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9_-]+(\.[A-Za-z0-9_-]+)*$/', $key);
    }
}
