<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Rubrique « Ressources ». Contenus : config/oic-content.php (clés « docs », « faq »).
 * Recherche et filtres : Alpine.js filtre sans rechargement ; sans JavaScript, les paramètres
 * ?q=, ?categorie= et ?theme= sont traités ici.
 */
class ResourceController extends Controller
{
    private const ACTIVE = 'Ressources';

    /** Centre de documentation (Documentation.dc.html). */
    public function docs(Request $request): View
    {
        $content = config('oic-content.docs');
        $labels = array_column($content['categories'], 'label', 'slug');
        $slugs = array_keys($labels);

        $category = in_array($request->query('categorie'), $slugs, true) ? $request->query('categorie') : $slugs[0];
        $query = trim((string) $request->query('q', ''));
        $needle = self::normalize($query);

        // Sigles du glossaire : un document dont le titre contient « Document Unique de Transport » est aussi trouvé par « DUT »
        // (exemple du champ de recherche de la maquette). Forme développée = début de la définition, avant « : » ou « , ».
        $acronyms = collect($content['glossary'])
            ->mapWithKeys(function (array $g) {
                $parts = preg_split('/\s*[:,]\s/u', $g['definition'], 2);

                return count($parts) === 2 ? [$g['term'] => self::normalize($parts[0])] : [];
            })
            ->all();

        $documents = collect($content['documents'])->map(function (array $doc) use ($labels, $category, $needle, $acronyms) {
            $search = self::normalize($doc['title'].' '.$labels[$doc['category']].' '.$doc['meta'].' '.$doc['format']);
            foreach ($acronyms as $term => $expanded) {
                if (str_contains($search, $expanded)) {
                    $search .= ' '.self::normalize($term);
                }
            }

            return [
                ...$doc,
                'category_label' => $labels[$doc['category']],
                'search' => $search,
                'visible' => ($category === 'tous' || $doc['category'] === $category)
                    && ($needle === '' || str_contains($search, $needle)),
            ];
        })->all();

        return view('pages.resources.docs', [
            'active' => self::ACTIVE,
            'categories' => $content['categories'],
            'category' => $category,
            'query' => $query,
            'documents' => $documents,
            'glossary' => $content['glossary'],
            'noResults' => $content['no_results'],
        ]);
    }

    /** FAQ & Tutoriels (Faq.dc.html). */
    public function faq(Request $request): View
    {
        $content = config('oic-content.faq');
        $contact = config('oic.contact');
        $slugs = array_column($content['themes'], 'slug');

        $theme = in_array($request->query('theme'), $slugs, true) ? $request->query('theme') : $slugs[0];
        $query = trim((string) $request->query('q', ''));
        $needle = self::normalize($query);

        // Questions à plat (index global), avec leur thème ; la recherche porte sur tous les thèmes (comme la v3).
        $questions = collect($content['themes'])
            ->flatMap(fn (array $t) => collect($t['items'])->map(fn (array $item) => [
                'theme' => $t['slug'],
                'question' => $item['question'],
                'answer' => strtr($item['answer'], [':phone' => $contact['phone'], ':email' => $contact['email']]),
            ]))
            ->map(function (array $q) use ($theme, $needle) {
                $search = self::normalize($q['question'].' '.$q['answer']);

                return [
                    ...$q,
                    'search' => $search,
                    'visible' => $needle === '' ? $q['theme'] === $theme : str_contains($search, $needle),
                ];
            })
            ->values()
            ->all();

        $firstVisible = collect($questions)->search(fn (array $q) => $q['visible']);

        return view('pages.resources.faq', [
            'active' => self::ACTIVE,
            'themes' => $content['themes'],
            'theme' => $theme,
            'query' => $query,
            'questions' => $questions,
            'open' => $firstVisible === false ? -1 : $firstVisible,
            // Comme la v3 : vidéos lisibles = film institutionnel (« history.film »), vidéo du code d'éthique
            // (« transparency.ethics_video », affichée dès que la clé existera) puis tutoriels fournis (avec « src ») ;
            // les tutoriels sans « src » restent des cartes « à produire ».
            'videos' => [
                ...array_filter([
                    config('oic-content.history.film'),
                    config('oic-content.transparency.ethics_video'),
                ]),
                ...array_map(fn (array $tutorial) => [
                    'src' => $tutorial['src'],
                    'title' => $tutorial['title'],
                    'duration' => $tutorial['length'],
                    'poster' => $tutorial['poster'] ?? null,
                    'captions' => $tutorial['captions'] ?? null,
                ], array_filter($content['tutorials'], fn (array $tutorial) => isset($tutorial['src']))),
            ],
            'tutorials' => array_values(array_filter($content['tutorials'], fn (array $tutorial) => ! isset($tutorial['src']))),
            'noResults' => $content['no_results'],
        ]);
    }

    /** Texte de recherche : minuscules, sans accents (même traitement côté Alpine). */
    private static function normalize(string $text): string
    {
        return Str::of($text)->ascii()->lower()->squish()->toString();
    }
}
