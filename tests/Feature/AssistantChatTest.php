<?php

use App\Models\Faq;
use App\Models\PricingPlan;

test('la base de connaissances affiche le contenu de l\'administration', function () {
    $this->seed(\Database\Seeders\WelcomePageSeeder::class);
    Faq::create(['question' => 'Comment adhérer ?', 'answer' => '<p>Remplissez le formulaire.</p>', 'display_order' => 99, 'is_active' => true]);
    PricingPlan::create(['name' => 'Plan test', 'description' => 'Plan de test.', 'price_string' => '10 $', 'features' => json_encode(['Avantage A']), 'display_order' => 99, 'is_active' => true]);

    $this->get('/base-de-connaissances')
        ->assertOk()
        ->assertSee('noindex', false)
        ->assertSee('Comment adhérer ?')
        ->assertSee('Remplissez le formulaire.')
        ->assertDontSee('&lt;p&gt;', false)
        ->assertSee('Avantage A')
        ->assertSee(route('application'));
});

test('la base de connaissances fonctionne avec une base vide', function () {
    $this->get('/base-de-connaissances')->assertOk()->assertSee('Base de connaissances');
});

test('la page d\'accueil garde Xeko tant que tawk.to n\'est pas configuré', function () {
    config(['services.tawk.property_id' => null]);
    $this->seed(\Database\Seeders\WelcomePageSeeder::class);

    $this->get('/')->assertOk()
        ->assertSee('agent.xeko.ai', false)
        ->assertDontSee('embed.tawk.to', false);
});

test('la page d\'accueil charge tawk.to une fois configuré', function () {
    config(['services.tawk.property_id' => 'abc123', 'services.tawk.widget_id' => 'def456']);
    $this->seed(\Database\Seeders\WelcomePageSeeder::class);

    $this->get('/')->assertOk()
        ->assertSee('https:\/\/embed.tawk.to\/abc123\/def456', false)
        ->assertDontSee('agent.xeko.ai', false);
});

test('la commande exporte la base de connaissances', function () {
    $chemin = 'storage/framework/testing-connaissances.md';
    $this->artisan('assistant:connaissances', ['chemin' => $chemin])->assertSuccessful();

    expect(file_get_contents(base_path($chemin)))->toContain('# Maisha Bora Asbl');
    unlink(base_path($chemin));
});

test('la base de connaissances nettoie le HTML échappé de l\'adresse', function () {
    \App\Models\ContactDetail::create([
        'phone' => '+243 975 391 220',
        'email' => 'contact@maishaboraasbl.com',
        'address' => 'Avenue Vamaro, Ibanda &lt;br&gt; Bukavu, R.D. Congo',
    ]);

    $this->get('/base-de-connaissances')
        ->assertOk()
        ->assertSee('Avenue Vamaro, Ibanda, Bukavu, R.D. Congo', false)
        ->assertDontSee('&lt;br&gt;', false)
        ->assertDontSee('&amp;lt;', false);
});
