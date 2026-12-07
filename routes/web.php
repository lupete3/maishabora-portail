<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
  return view('welcome');
})->name('home');

// Politique de confidentialité de l'application mobile (exigée par Google Play).
// Adresse FIXE, déclarée dans la Play Console : ne pas la changer. Si le site
// passe un jour sur WordPress, créer une page avec le slug
// « politique-de-confidentialite » pour garder la même adresse.
Route::view('politique-de-confidentialite', 'confidentialite')->name('confidentialite');

// Téléchargement direct de l'application Android (APK), en attendant le Play Store.
// Adresse FIXE : /application. Le fichier lui-même n'est pas dans Git : il est
// déposé à la main sur l'hébergeur, dans public/telechargements/maishabora.apk
// (même dossier que index.php). Il vient du workflow GitHub « Play Store (AAB
// signé) » de l'application mobile. À chaque nouvel APK, mettre à jour $version.
Route::get('application', function () {
    $version = '1.0.0';
    $fichier = public_path('telechargements/maishabora.apk');
    $disponible = is_file($fichier);

    return view('application', [
        'version' => $version,
        'disponible' => $disponible,
        'tailleMo' => $disponible ? round(filesize($fichier) / 1048576, 1) : null,
        'miseAJour' => $disponible ? date('d/m/Y', filemtime($fichier)) : null,
    ]);
})->name('application');

// Base de connaissances de l'assistant IA du chat tawk.to (AI Assist) : à
// déclarer comme source « site web / URL » dans le tableau de bord tawk.to.
// Contenu tiré de l'administration, donc toujours à jour.
Route::get('base-de-connaissances', function () {
    return view('base-connaissances', [
        'html' => \Illuminate\Support\Str::markdown(\App\Support\BaseConnaissances::markdown(), [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]),
    ]);
})->name('base-connaissances');

Route::view('dashboard', 'dashboard')
  ->middleware(['auth', 'verified'])
  ->name('dashboard');

Route::middleware(['auth'])->group(function () {
  Route::redirect('settings', 'settings/profile');

  Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
  Volt::route('settings/password', 'settings.password')->name('settings.password');

  // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('features', \App\Livewire\Admin\Features\Index::class)->name('features');
        Route::get('services', \App\Livewire\Admin\Services\Index::class)->name('services');
        Route::get('about', \App\Livewire\Admin\About\Index::class)->name('about');
        Route::get('testimonials', \App\Livewire\Admin\Testimonials\Index::class)->name('testimonials');
        Route::get('faq', \App\Livewire\Admin\Faq\Index::class)->name('faq');
        Route::get('contact', \App\Livewire\Admin\Contact\Index::class)->name('contact');
        Route::get('how-it-works', \App\Livewire\Admin\HowItWorks\Index::class)->name('how-it-works');
        Route::get('hero', \App\Livewire\Admin\Hero\Index::class)->name('hero');
        Route::get('pricing', \App\Livewire\Admin\Pricing\Index::class)->name('pricing');
        Route::get('stats', \App\Livewire\Admin\Stats\Index::class)->name('stats');
    });
});

require __DIR__ . '/auth.php';
