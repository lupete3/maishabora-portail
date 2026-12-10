<?php

namespace App\Support;

use App\Models\AboutSection;
use App\Models\ContactDetail;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\HeroSection;
use App\Models\HowItWorksStep;
use App\Models\PricingPlan;
use App\Models\Service;
use App\Models\Stat;

/**
 * Base de connaissances de l'assistant IA du chat (tawk.to AI Assist).
 *
 * Rassemble, en Markdown, le contenu public de la page d'accueil tel qu'il est
 * saisi dans l'administration (FAQ, services, tarifs, etc.). Servie sur
 * /base-de-connaissances pour que tawk.to la lise par URL, et exportable en
 * fichier avec « php artisan assistant:connaissances ».
 */
class BaseConnaissances
{
    public static function markdown(): string
    {
        $md = [];
        $md[] = '# Maisha Bora Asbl - Base de connaissances';
        $md[] = 'Informations officielles à utiliser pour répondre aux questions des visiteurs du site.';

        if ($hero = HeroSection::first()) {
            $md[] = self::section('Présentation', [
                self::ligne($hero->title, $hero->description),
            ]);
        }

        if ($about = AboutSection::first()) {
            $valeurs = self::liste($about->values);
            $md[] = self::section('À propos', array_filter([
                self::ligne($about->title, $about->description),
                self::ligne($about->mission_title ?: 'Mission', $about->mission_description),
                $valeurs ? "**Nos valeurs :** " . implode(', ', $valeurs) : null,
            ]));
        }

        $md[] = self::section('Fonctionnalités', Feature::orderBy('display_order')->get()
            ->map(fn ($f) => '- ' . self::ligne($f->title, $f->description))->all());

        $md[] = self::section('Services', Service::orderBy('display_order')->get()
            ->map(fn ($s) => '- ' . self::ligne($s->title, $s->description))->all());

        $md[] = self::section('Comment ça marche', HowItWorksStep::orderBy('step_number')->get()
            ->unique('step_number')
            ->map(fn ($e) => $e->step_number . '. ' . self::ligne($e->title, $e->description))->all());

        $md[] = self::section('Tarifs', PricingPlan::orderBy('display_order')->get()
            ->map(function ($p) {
                $avantages = self::liste($p->features);
                $bloc = "### {$p->name}" . ($p->price_string ? " - {$p->price_string}" : '');
                $bloc .= $p->description ? "\n" . trim($p->description) : '';
                foreach ($avantages as $a) {
                    $bloc .= "\n- {$a}";
                }

                return $bloc;
            })->all());

        $md[] = self::section('Chiffres clés', Stat::orderBy('display_order')->get()
            ->map(fn ($s) => "- {$s->label} : {$s->end_value}{$s->suffix}")->all());

        $md[] = self::section('Questions fréquentes', Faq::orderBy('display_order')->get()
            ->map(fn ($q) => '### ' . trim($q->question) . "\n" . trim(strip_tags($q->answer)))->all());

        $contact = ContactDetail::first();
        $md[] = self::section('Contact et liens utiles', array_filter([
            $contact?->address ? '- Adresse : ' . self::texte($contact->address) : null,
            $contact?->phone ? '- Téléphone : ' . trim($contact->phone) : null,
            $contact?->email ? '- Email : ' . trim($contact->email) : null,
            '- Site web : ' . route('home'),
            "- Télécharger l'application mobile Android : " . route('application'),
            '- Politique de confidentialité : ' . route('confidentialite'),
            '- Suppression des données personnelles : ' . route('confidentialite') . '#suppression',
            '- Créer un compte : ' . route('register'),
            '- Se connecter : ' . route('login'),
        ]));

        return implode("\n\n", array_filter($md)) . "\n";
    }

    private static function section(string $titre, array $lignes): ?string
    {
        $lignes = array_filter($lignes);

        return $lignes ? "## {$titre}\n\n" . implode("\n", $lignes) : null;
    }

    private static function ligne(?string $titre, ?string $texte): ?string
    {
        $titre = self::texte($titre);
        $texte = self::texte($texte);

        if ($titre === '' && $texte === '') {
            return null;
        }

        return $titre !== '' && $texte !== '' ? "**{$titre}** : {$texte}" : "{$titre}{$texte}";
    }

    /** Les colonnes JSON (values, features) ne sont pas castées dans les modèles. */
    private static function liste(mixed $valeur): array
    {
        $liste = is_string($valeur) ? json_decode($valeur, true) : $valeur;

        return collect(is_array($liste) ? $liste : [])
            ->map(fn ($v) => is_array($v) ? implode(' ', array_map('strval', $v)) : (string) $v)
            ->map(fn ($v) => self::texte($v))
            ->filter()
            ->values()
            ->all();
    }

    /** Texte brut : l'admin stocke parfois du HTML échappé (ex. "&lt;br&gt;" dans l'adresse). */
    private static function texte(?string $valeur): string
    {
        $valeur = html_entity_decode((string) $valeur, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $valeur = preg_replace('/<br\s*\/?>/i', ', ', $valeur);
        $valeur = strip_tags($valeur);

        return trim(preg_replace(['/\s+/u', '/\s*,(\s*,)+/u', '/\s+,/u'], [' ', ',', ','], $valeur), " \t\n\r\0\x0B,");
    }
}
