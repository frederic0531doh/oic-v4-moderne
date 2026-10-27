<?php

namespace App\Routing;

use App\Support\Localization;
use Illuminate\Routing\UrlGenerator;

/**
 * Générateur d'URL du site (repris de la v3) : route('nom') donne la version de la langue
 * courante quand elle existe (« en.nom » sous /en). Les routes sans version anglaise
 * (administration) sont inchangées.
 */
class LocalizedUrlGenerator extends UrlGenerator
{
    /**
     * Reprend l'état du générateur du framework (requête, routes, résolveurs de session et de clé).
     */
    public static function fromGenerator(UrlGenerator $url): static
    {
        $localized = new static($url->routes, $url->request, $url->assetRoot);

        foreach (get_object_vars($url) as $property => $value) {
            $localized->{$property} = $value;
        }

        return $localized;
    }

    public function route($name, $parameters = [], $absolute = true)
    {
        if (is_string($name) && ! Localization::isDefault()) {
            $localizedName = Localization::routeName($name, app()->getLocale());

            if ($this->routes->hasNamedRoute($localizedName)) {
                $name = $localizedName;
            }
        }

        return parent::route($name, $parameters, $absolute);
    }
}
