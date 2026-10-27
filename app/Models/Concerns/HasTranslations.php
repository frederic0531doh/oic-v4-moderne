<?php

namespace App\Models\Concerns;

use App\Support\Localization;

/**
 * Traductions d'un contenu géré dans l'administration (colonne JSON « translations »,
 * ex. ['en' => ['title' => '…']]). Le français reste dans les colonnes habituelles ;
 * une traduction absente ou vide affiche le français.
 */
trait HasTranslations
{
    /**
     * Champs traduisibles (formulaire « Version anglaise » de l'administration).
     *
     * @return list<string>
     */
    abstract public static function translatableAttributes(): array;

    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(['translations' => 'array']);
    }

    /**
     * Valeur d'un champ dans la langue demandée (langue courante par défaut).
     */
    public function translated(string $attribute, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();

        if (! Localization::isDefault($locale)) {
            $value = $this->translations[$locale][$attribute] ?? null;

            if (filled($value)) {
                return $value;
            }
        }

        return $this->getAttribute($attribute);
    }

    /**
     * Ne garde que les champs traduisibles renseignés, par langue (null si aucune traduction).
     *
     * @param  array<string, array<string, mixed>>|null  $translations
     * @return array<string, array<string, string>>|null
     */
    public static function cleanTranslations(?array $translations): ?array
    {
        $clean = [];

        foreach (Localization::LOCALES as $locale) {
            if (Localization::isDefault($locale)) {
                continue;
            }

            $values = array_filter(
                array_intersect_key($translations[$locale] ?? [], array_flip(static::translatableAttributes())),
                fn (mixed $value): bool => filled($value),
            );

            if ($values !== []) {
                $clean[$locale] = array_map(fn (mixed $value): string => trim((string) $value), $values);
            }
        }

        return $clean ?: null;
    }
}
