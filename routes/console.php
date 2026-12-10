<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Exporte la base de connaissances de l'assistant IA en fichier Markdown, à
// téléverser dans tawk.to AI Assist si la source par URL n'est pas utilisée.
Artisan::command('assistant:connaissances {chemin=storage/app/base-connaissances.md}', function (string $chemin) {
    file_put_contents(base_path($chemin), \App\Support\BaseConnaissances::markdown());
    $this->info("Base de connaissances exportée : {$chemin}");
})->purpose("Exporte la base de connaissances de l'assistant IA (tawk.to AI Assist)");
