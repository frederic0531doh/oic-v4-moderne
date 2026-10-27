<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Pages du pied de page : espace presse, transparence, recrutement, informations légales.
 * Contenus : config/oic-content.php (clés « press », « transparency », « careers », « legal », reprises de la v3).
 */
class PageController extends Controller
{
    private const ACTIVE = 'Aucun';

    /** Espace presse (Presse.dc.html). */
    public function press(): View
    {
        $content = config('oic-content.press');

        return view('pages.press', [
            'active' => self::ACTIVE,
            'releases' => $content['releases'],
            'pressContact' => $content['press_contact'],
            'pressEmail' => $content['press_email'],
            'pressPhone' => config('oic.contact.phone'),
            'pressKitUrl' => $content['press_kit_url'],
            'logos' => array_map(fn (array $logo): array => [...$logo, 'file' => asset($logo['file'])], $content['logos']),
            'photos' => array_map(fn (array $photo): array => [...$photo, 'file' => asset($photo['file'])], $content['photos']),
        ]);
    }

    /**
     * Transparence (Transparence.dc.html). Le signalement est anonyme par défaut ; après une erreur de saisie,
     * le choix du visiteur est conservé (comme la v3).
     */
    public function transparency(Request $request): View
    {
        $content = config('oic-content.transparency');

        return view('pages.transparency', [
            'active' => self::ACTIVE,
            'annualReports' => $content['annual_reports'],
            'csrReportUrl' => $content['csr_report_url'],
            'ethicsCodeUrl' => $content['ethics_code_url'],
            'ethicsVideo' => $content['ethics_video'],
            'reportKinds' => $content['report_kinds'],
            'certifications' => array_map(fn (array $logo): array => [...$logo, 'src' => asset($logo['src'])], $content['certifications']),
            'afnorUrl' => $content['afnor_url'],
            'isAnonymous' => $request->old() !== [] ? (bool) $request->old('anonyme') : true,
        ]);
    }

    /**
     * Recrutement (Recrutement.dc.html). L'onglet « Candidature spontanée » est ouvert au retour d'un envoi
     * ou après une erreur de saisie (comme la v3).
     */
    public function careers(Request $request): View
    {
        $content = config('oic-content.careers');
        $hasFormFeedback = $request->old() !== [] || $request->session()->has('status') || $request->session()->has('career_sent');

        return view('pages.careers', [
            'active' => self::ACTIVE,
            'perks' => $content['perks'],
            'offers' => $content['offers'],
            'offersNote' => $content['offers_note'],
            'domains' => $content['domains'],
            'contracts' => $content['contracts'],
            'retention' => $content['retention'],
            'tab' => $hasFormFeedback ? 'spontaneous' : 'offers',
        ]);
    }

    /**
     * Informations légales (Legal.dc.html) ; rubrique choisie par la route legal/{section?}
     * (clés de config('oic.legal_sections')), « mentions-legales » par défaut.
     * Les coordonnées des textes viennent de config/oic.php.
     */
    public function legal(?string $section = null): View
    {
        $content = config('oic-content.legal');
        $contact = config('oic.contact');
        $replacements = [
            ':address' => $contact['address'].' — '.$contact['postal'],
            ':phone' => $contact['phone'],
            ':email' => $contact['email'],
        ];

        $documents = collect(array_keys(config('oic.legal_sections', [])))
            ->filter(fn (string $slug): bool => isset($content['documents'][$slug]))
            ->mapWithKeys(fn (string $slug): array => [$slug => [
                ...$content['documents'][$slug],
                'sections' => array_map(fn (array $part): array => [...$part, 'text' => strtr($part['text'], $replacements)], $content['documents'][$slug]['sections']),
            ]])
            ->all();

        return view('pages.legal', [
            'active' => self::ACTIVE,
            'documents' => $documents,
            'section' => $section ?? array_key_first($documents),
            'updatedAt' => $content['updated_at'],
        ]);
    }
}
