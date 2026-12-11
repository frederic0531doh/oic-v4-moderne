<?php

namespace App\Support;

/**
 * Recherche documentaire du chatbot « Assistant virtuel » (reprise de l'Assistant OIC, oic-gpt).
 *
 * Lit les documents texte du dossier config('oic.chatbot.documents'), plus les actualités publiées du site
 * (lues en base, OicNews::chatbotDocument()), les découpe en extraits aux titres « ## »,
 * et retrouve les extraits les plus proches d'une question avec l'algorithme BM25 (mots-clés pondérés).
 * Aucune base vectorielle ni modèle d'embedding.
 *
 * Format d'un document (.txt) :
 *
 *     ---
 *     titre: Titre complet du document
 *     court: Nom court
 *     version: 12/01/2026
 *     classification: Non classifié
 *     remarque: (facultatif) précaution à signaler au visiteur
 *     ---
 *
 *     ## Titre de la première section
 *     Texte de la section…
 *
 * Seuls les documents « Non classifié » sont consultés par le chatbot public (config oic.chatbot.classifications).
 */
class OicDocumentSearch
{
    private const EXCERPT_LENGTH = 1500;

    private const K1 = 1.4;

    private const B = 0.75;

    private const STOP_WORDS = [
        'a', 'au', 'aux', 'avec', 'ce', 'ces', 'cet', 'cette', 'dans', 'de', 'des', 'du', 'elle', 'en', 'et', 'est',
        'il', 'ils', 'je', 'la', 'le', 'les', 'leur', 'leurs', 'lui', 'ma', 'mais', 'me', 'meme', 'mes', 'moi', 'mon',
        'ne', 'nos', 'notre', 'nous', 'on', 'ou', 'par', 'pas', 'pour', 'qu', 'que', 'qui', 'sa', 'se', 'ses', 'son',
        'sont', 'sur', 'ta', 'te', 'tes', 'toi', 'ton', 'tu', 'un', 'une', 'vos', 'votre', 'vous', 'c', 'd', 'j', 'l',
        'm', 'n', 's', 't', 'y', 'ete', 'etre', 'avoir', 'fait', 'faire', 'comme', 'si', 'plus', 'tout', 'tous',
        'toute', 'toutes', 'aussi', 'ainsi', 'quel', 'quelle', 'quels', 'quelles', 'comment', 'combien', 'quoi',
        'est-ce', 'oic', 'office', 'ivoirien', 'chargeurs', 'peut', 'doit', 'selon', 'entre', 'dont', 'lors',
    ];

    /**
     * Vocabulaire de l'OIC : un mot de la question fait aussi chercher ces mots (avec un poids réduit).
     * Complétez la liste si une question ne trouve pas le bon passage.
     */
    private const SYNONYMS = [
        'antennes' => 'implantations délégations siège',
        'trouve' => 'implantations adresse',
        'trouvent' => 'implantations adresse',
        'situé' => 'implantations adresse siège',
        'adresse' => 'siège implantations',
        'ia' => 'intelligence artificielle',
        'dg' => 'directeur général',
        'directeur' => 'direction',
        'objectifs' => 'cibles indicateurs',
        'cible' => 'indicateurs objectifs',
        'cibles' => 'indicateurs objectifs',
        'indicateurs' => 'cibles',
        'mail' => 'messagerie électronique',
        'email' => 'messagerie électronique',
        'employés' => 'personnel salariés agents collaborateurs',
        'salariés' => 'personnel agents collaborateurs',
        'personnel' => 'salariés agents collaborateurs',
        'téléphone' => 'contact coordonnées',
        'numéros' => 'contact coordonnées',
        'numéro' => 'contact coordonnées',
        'contacter' => 'contact coordonnées',
        'joindre' => 'contact coordonnées',
        'actualités' => 'actualité avis',
        'news' => 'actualité avis',
    ];

    /** @var array<int, array{source: string, short: string, version: string, classification: string, note: string, section: string, text: string, words: array<string, int>, length: int}> */
    private array $excerpts = [];

    /** @var array<string, float> */
    private array $idf = [];

    private float $averageLength = 1.0;

    /**
     * @param  array<string, string>  $documents  documents supplémentaires (nom => texte au format ci-dessus), lus avec ceux du dossier
     */
    public function __construct(private string $directory, private ?string $indexFile = null, private array $documents = [])
    {
        $this->load();
    }

    public static function fromConfig(): self
    {
        return new self(config('oic.chatbot.documents'), config('oic.chatbot.index'), [
            'actualites-du-site' => OicNews::chatbotDocument(),
        ]);
    }

    /**
     * @param  array<int, string>|null  $classifications  niveaux de confidentialité autorisés (null = tous)
     * @return array<int, array{source: string, short: string, version: string, classification: string, note: string, section: string, text: string, score: float}>
     */
    public function search(string $question, int $count = 5, ?array $classifications = null): array
    {
        // mot => poids (1 pour les mots de la question, 0,5 pour leurs synonymes)
        $weights = array_fill_keys($this->words($question), 1.0);
        foreach (preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($question), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            foreach ($this->words(self::SYNONYMS[$word] ?? '') as $synonym) {
                $weights[$synonym] ??= 0.5;
            }
        }

        $results = [];
        foreach ($this->excerpts as $excerpt) {
            if ($classifications !== null && ! in_array($excerpt['classification'], $classifications, true)) {
                continue;
            }
            $score = 0.0;
            $norm = 1 - self::B + self::B * $excerpt['length'] / $this->averageLength;
            foreach ($weights as $word => $weight) {
                $frequency = $excerpt['words'][(string) $word] ?? 0;
                if ($frequency > 0) {
                    $score += $weight * ($this->idf[(string) $word] ?? 0) * ($frequency * (self::K1 + 1)) / ($frequency + self::K1 * $norm);
                }
            }
            if ($score > 0) {
                $result = $excerpt;
                unset($result['words'], $result['length']);
                $result['score'] = round($score, 3);
                $results[] = $result;
            }
        }

        usort($results, fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        return array_slice($results, 0, $count);
    }

    private function load(): void
    {
        $files = glob(rtrim($this->directory, '/\\').'/*.txt') ?: [];
        sort($files);
        $sources = [];
        foreach ($files as $file) {
            $sources[basename($file)] = (string) file_get_contents($file);
        }
        $sources = [...$sources, ...$this->documents];
        // L'index est recalculé dès qu'un document ou une actualité change.
        $fingerprint = md5(implode('|', array_map(
            fn (string $name, string $text): string => $name.md5($text),
            array_keys($sources),
            $sources,
        )));

        if ($this->indexFile && is_file($this->indexFile)) {
            $index = json_decode((string) file_get_contents($this->indexFile), true);
            if (($index['fingerprint'] ?? null) === $fingerprint) {
                [$this->excerpts, $this->idf, $this->averageLength] = [$index['excerpts'], $index['idf'], $index['average']];

                return;
            }
        }

        foreach ($sources as $name => $text) {
            array_push($this->excerpts, ...$this->split((string) $name, $text));
        }

        $total = max(count($this->excerpts), 1);
        $presence = [];
        $sum = 0;
        foreach ($this->excerpts as $excerpt) {
            $sum += $excerpt['length'];
            foreach (array_keys($excerpt['words']) as $word) {
                $presence[$word] = ($presence[$word] ?? 0) + 1;
            }
        }
        foreach ($presence as $word => $documents) {
            $this->idf[$word] = log(1 + ($total - $documents + 0.5) / ($documents + 0.5));
        }
        $this->averageLength = $sum / $total ?: 1.0;

        if ($this->indexFile) {
            @mkdir(dirname($this->indexFile), 0775, true);
            file_put_contents($this->indexFile, json_encode([
                'fingerprint' => $fingerprint, 'excerpts' => $this->excerpts, 'idf' => $this->idf, 'average' => $this->averageLength,
            ], JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * Lit l'en-tête (titre, version, classification) puis coupe le texte aux titres « ## ».
     *
     * @return array<int, array{source: string, short: string, version: string, classification: string, note: string, section: string, text: string, words: array<string, int>, length: int}>
     */
    private function split(string $name, string $text): array
    {
        $text = str_replace("\r", '', $text);
        // Sans en-tête, un document est considéré « Usage interne » (charte de l'OIC) : il n'est pas consulté.
        $meta = ['titre' => $name, 'court' => '', 'version' => '', 'classification' => 'Usage interne', 'remarque' => ''];

        if (preg_match('/^---\n(.*?)\n---\n/s', $text, $header)) {
            foreach (explode("\n", $header[1]) as $line) {
                if (preg_match('/^(\w+)\s*:\s*(.+)$/u', $line, $pair)) {
                    $meta[$pair[1]] = trim($pair[2]);
                }
            }
            $text = substr($text, strlen($header[0]));
        }
        $short = $meta['court'] ?: $meta['titre'];

        $parts = preg_split('/^## (.+)$/m', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        $sections = [['Début du document', $parts[0]]];
        for ($i = 1; $i < count($parts); $i += 2) {
            $sections[] = [trim($parts[$i]), $parts[$i + 1] ?? ''];
        }

        $excerpts = [];
        foreach ($sections as [$section, $content]) {
            foreach ($this->chunks(trim($content)) as $chunk) {
                // Le titre du document et celui de la section comptent dans la recherche
                $words = array_count_values(array_merge(
                    $this->words($chunk),
                    $this->words($section), $this->words($section),
                    $this->words($short),
                ));
                $excerpts[] = [
                    'source' => $name,
                    'short' => $short,
                    'version' => $meta['version'],
                    'classification' => $meta['classification'],
                    'note' => $meta['remarque'],
                    'section' => $section,
                    'text' => $chunk,
                    'words' => $words,
                    'length' => array_sum($words),
                ];
            }
        }

        return $excerpts;
    }

    /**
     * Découpe une section trop longue en morceaux qui se chevauchent légèrement.
     *
     * @return array<int, string>
     */
    private function chunks(string $text): array
    {
        if (mb_strlen(preg_replace('/\W+/u', '', $text)) < 30) {
            return [];
        }
        if (mb_strlen($text) <= self::EXCERPT_LENGTH) {
            return [$text];
        }

        $chunks = [];
        $current = '';
        foreach (preg_split('/\n\s*\n|\n(?=[-•▪] )/u', $text) as $block) {
            if ($current !== '' && mb_strlen($current) + mb_strlen($block) > self::EXCERPT_LENGTH) {
                $chunks[] = trim($current);
                // reprend la fin du morceau précédent pour ne pas couper une idée
                $overlap = mb_substr($current, -200);
                $current = mb_substr($overlap, (mb_strpos($overlap, ' ') ?: 0) + 1)."\n";
            }
            $current .= $block."\n";
        }
        if (trim($current) !== '') {
            $chunks[] = trim($current);
        }

        return $chunks;
    }

    /**
     * Mots normalisés : minuscules, sans accents, sans mots vides, pluriels simplifiés.
     *
     * @return array<int, string>
     */
    private function words(string $text): array
    {
        $text = strtr(mb_strtolower($text), [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'ç' => 'c', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ÿ' => 'y',
            'œ' => 'oe', 'æ' => 'ae', '’' => "'",
        ]);

        $words = [];
        foreach (preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            if (in_array($word, self::STOP_WORDS, true)) {
                continue;
            }
            if (strlen($word) > 4 && in_array(substr($word, -1), ['s', 'x'], true)) {
                $word = substr($word, 0, -1);
            }
            if (strlen($word) > 5 && str_ends_with($word, 'e')) {
                $word = substr($word, 0, -1);
            }
            $words[] = $word;
        }

        return $words;
    }
}
