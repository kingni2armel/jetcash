<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class SiteTest extends TestCase
{
    private const VALID = ['name' => 'Client Test', 'email' => 'client@example.test', 'subject' => 'Euros', 'message' => 'Bonjour, <b>quel</b> est le taux & le délai ?'];

    private const PAGES = [
        '/' => ['fr', '/en'], '/devises' => ['fr', '/en/currencies'], '/transfert-argent' => ['fr', '/en/money-transfer'], '/contact' => ['fr', '/en/contact'], '/informations-legales' => ['fr', '/en/legal'],
        '/en' => ['en', '/'], '/en/currencies' => ['en', '/devises'], '/en/money-transfer' => ['en', '/transfert-argent'], '/en/contact' => ['en', '/contact'], '/en/legal' => ['en', '/informations-legales'],
    ];

    public static function pages(): array
    {
        return array_map(fn ($path) => [$path], array_keys(self::PAGES));
    }

    #[DataProvider('pages')]
    public function test_page_is_complete_in_its_language(string $path): void
    {
        [$locale, $other] = self::PAGES[$path];
        $html = $this->get($path)->assertOk()->getContent();
        $site = 'https://jetcash.cm';

        $this->assertStringContainsString("<html lang=\"$locale\">", $html);
        $this->assertSame(1, substr_count($html, '<h1>'));
        $this->assertStringContainsString("<link rel=\"canonical\" href=\"$site$path\">", $html);
        $this->assertStringContainsString("hreflang=\"$locale\" href=\"$site$path\"", $html);
        $this->assertStringContainsString('hreflang="'.($locale === 'fr' ? 'en' : 'fr')."\" href=\"$site$other\"", $html);
        $this->assertStringContainsString('href="tel:+237693387644"', $html);
        $this->assertDoesNotMatchRegularExpression('/\bsite\.[a-z_]/', strip_tags($html), 'Traduction manquante');
        $this->assertDoesNotMatchRegularExpression('/href="#?"/', $html);
        $this->assertDoesNotMatchRegularExpression('/99 ?%|100 ?%|24 ?h\b|24\/7|primée|award/i', strip_tags($html));
        $this->assertStringContainsString("<loc>$site$path</loc>", file_get_contents(public_path('sitemap.xml')));
        preg_match('/<meta name="description" content="([^"]+)">/', $html, $description);
        $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($description[1])));
    }

    #[DataProvider('pages')]
    public function test_page_describes_the_office_to_search_engines(string $path): void
    {
        config(['jetcash.company' => null]);
        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $this->get($path)->getContent(), $found);
        [$office, $second] = json_decode($found[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];

        $this->assertSame('Douala', $office['address']['addressLocality']);
        $this->assertSame(config('jetcash.phone'), $office['telephone']);
        $this->assertArrayNotHasKey('legalName', $office);
        if (in_array($path, ['/', '/en'])) {
            $this->assertSame('WebSite', $second['@type']);
        } else {
            $this->assertSame("https://jetcash.cm$path", $second['itemListElement'][1]['item']);
        }
    }

    public function test_titles_and_icons_are_ready_for_search_engines(): void
    {
        $titles = array_map(function (string $path) {
            preg_match('/<title>([^<]+)/', $this->get($path)->getContent(), $title);

            return html_entity_decode($title[1]);
        }, array_keys(self::PAGES));

        $this->assertSame($titles, array_unique($titles));
        $this->assertLessThanOrEqual(65, max(array_map(mb_strlen(...), $titles)));
        foreach (['favicon.ico', 'apple-touch-icon.png', 'img/logo-512.png', 'img/partage.png'] as $file) {
            $this->assertGreaterThan(0, filesize(public_path($file)));
        }
    }

    #[DataProvider('pages')]
    public function test_search_engines_are_allowed_only_in_production(string $path): void
    {
        $this->get($path)->assertSee('content="noindex"', false);
        $this->app['env'] = 'production';
        $this->get($path)->assertDontSee('noindex', false);
    }

    public function test_both_languages_have_the_same_texts(): void
    {
        $shape = function (array $texts) use (&$shape): array {
            return array_map(fn ($value) => is_array($value) ? $shape($value) : true, $texts);
        };
        $fr = require lang_path('fr/site.php');
        $en = require lang_path('en/site.php');
        $fr['transfer']['countries'] = array_values($fr['transfer']['countries']);
        $en['transfer']['countries'] = array_values($en['transfer']['countries']);

        $this->assertSame($shape($fr), $shape($en));
    }

    public function test_old_addresses_are_redirected(): void
    {
        foreach (['accueil' => '', 'fr' => '', 'apropos' => '/contact#bureaux', 'listedevises' => '/devises', 'listedespays' => '/transfert-argent#pays', 'listepartenaire' => '/#partenaires'] as $old => $new) {
            $this->get("/$old")->assertStatus(301)->assertRedirect($new ?: '/');
        }
    }

    public function test_unknown_page_is_explained_in_the_right_language(): void
    {
        $this->get('/inconnue')->assertNotFound()->assertSee('Cette page n’existe pas');
        $this->get('/en/unknown')->assertNotFound()->assertSee('This page does not exist');
    }

    public function test_rate_request_fills_the_form_when_whatsapp_is_unknown(): void
    {
        config(['jetcash.whatsapp' => null]);

        $this->get('/taux-du-jour?sens=vendre&devise=USD&montant=1 500')->assertRedirectContains('/contact?sens=vendre&devise=USD')->assertRedirectContains('#formulaire');
        $this->get('/contact?sens=vendre&devise=USD&montant=1 500')->assertSee('je voudrais vendre : Dollar américain (USD). Quel est votre taux ? Montant : 1 500 USD.')->assertSee('value="Demande de taux"', false);
        $this->get('/contact')->assertDontSee('WhatsApp');
    }

    public function test_rate_request_opens_whatsapp_when_it_is_known(): void
    {
        config(['jetcash.whatsapp' => '237600000000']);

        $this->get('/en/rate?sens=acheter&devise=EUR')->assertRedirect('https://wa.me/237600000000?text='.rawurlencode('Hello JetCash, I would like to buy: Euro (EUR). What is your rate?'));
        $this->get('/taux-du-jour')->assertRedirectContains(rawurlencode('quels sont vos taux aujourd'));
        $this->get('/contact')->assertSee('WhatsApp');
    }

    public function test_every_currency_can_be_bought_and_sold(): void
    {
        foreach (['/', '/devises'] as $path) {
            $html = html_entity_decode($this->get($path)->getContent());
            foreach (array_keys(config('jetcash.currencies')) as $code) {
                $this->assertStringContainsString("/taux-du-jour?sens=acheter&devise=$code", $html);
                $this->assertStringContainsString("/taux-du-jour?sens=vendre&devise=$code", $html);
            }
        }
    }

    public function test_no_rate_is_shown_and_partners_have_their_logo(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertDoesNotMatchRegularExpression('/\d\s*(FCFA|XAF|€|\$)/u', strip_tags(preg_replace('#<svg.*?</svg>#s', '', $html)));

        foreach (config('jetcash.partners') as $name => $file) {
            $this->assertFileExists(public_path("img/partenaires/$file"));
            $this->assertStringContainsString("alt=\"$name\"", $html);
        }
    }

    public function test_unknown_company_details_stay_hidden(): void
    {
        $this->get('/informations-legales')->assertDontSee('Registre du commerce')->assertSee('id="vie-privee"', false);
        config(['jetcash.register' => 'RC-TEST']);
        $this->get('/informations-legales')->assertSee('Registre du commerce')->assertSee('RC-TEST');
    }

    public function test_licence_appears_only_once_known(): void
    {
        $this->get('/')->assertDontSee('Agrément');
        config(['jetcash.licence' => ['fr' => 'N-TEST du 01/01/2026', 'en' => 'N-TEST of 1 January 2026']]);
        $this->get('/')->assertSee('Agrément N-TEST du 01/01/2026');
        $this->get('/en/legal')->assertSee('N-TEST of 1 January 2026');
    }

    public function test_opening_hours_follow_the_language(): void
    {
        $this->get('/contact')->assertSee('8 h 00 à 17 h 00')->assertSee('8 h 00 à 15 h 00');
        $this->get('/en/contact')->assertSee('8:00 am to 5:00 pm');
    }

    public function test_forged_rate_request_is_ignored(): void
    {
        $this->get('/contact?devise=<script>&montant=<b>1</b>')->assertOk()->assertDontSee('<script>&', false);
        $this->get('/contact?devise[]=EUR&montant[]=1&sens[]=x')->assertOk();
        $this->get('/taux-du-jour?devise[]=EUR&montant[]=1')->assertRedirect();
        $this->get('/contact?devise=EUR&montant=gratuit')->assertDontSee('gratuit');
    }

    public function test_message_is_sent_once_to_jetcash_only(): void
    {
        Mail::fake();

        $this->post('/contact', self::VALID)->assertRedirect('/contact#formulaire')->assertSessionHas('sent');

        Mail::assertSentCount(1);
        Mail::assertSent(ContactMessage::class, fn (ContactMessage $mail) => $mail->hasTo(config('jetcash.email'))
            && $mail->hasReplyTo('client@example.test')
            && str_contains($mail->render(), self::VALID['message']));
        $this->get('/contact')->assertSee('C’est envoyé, merci.');
    }

    public function test_invalid_message_is_refused_and_kept(): void
    {
        Mail::fake();

        $this->post('/en/contact', ['email' => 'non', 'message' => 'court'] + self::VALID)->assertRedirect('/en/contact#formulaire');
        $this->get('/en/contact')->assertSee('This email address is not valid')->assertSee('Client Test')->assertSee('Write a message of 10');
        Mail::assertNothingSent();
    }

    public function test_phone_is_optional_but_checked(): void
    {
        Mail::fake();

        $this->post('/contact', ['phone' => 'appelez-moi'] + self::VALID)->assertSessionHasErrors('phone');
        $this->post('/contact', ['email' => 'client@sansdomaine'] + self::VALID)->assertSessionHasErrors('email');
        Mail::assertNothingSent();
        $this->post('/contact', ['phone' => '+237 6 00 00 00 00'] + self::VALID)->assertSessionHas('sent');
        Mail::assertSent(ContactMessage::class, fn (ContactMessage $mail) => str_contains($mail->render(), 'Téléphone : +237 6 00 00 00 00'));
        $this->post('/contact', ['phone' => ''] + self::VALID)->assertSessionHas('sent');
        Mail::assertSent(ContactMessage::class, fn (ContactMessage $mail) => str_contains($mail->render(), 'Téléphone : non indiqué'));
    }

    public function test_expired_page_keeps_the_text(): void
    {
        Mail::fake();
        $this->app['env'] = 'production'; // le contrôle de session est désactivé pendant les tests

        $this->post('/en/contact', self::VALID)->assertRedirect('/en/contact#formulaire');
        $this->get('/en/contact')->assertSee('the page was open for too long')->assertSee('Client Test');
        Mail::assertNothingSent();
    }

    public function test_robot_is_ignored(): void
    {
        Mail::fake();
        $this->post('/contact', self::VALID + ['site_url_check' => 'http://spam.test'])->assertSessionHas('sent');
        Mail::assertNothingSent();
    }

    public function test_failed_delivery_is_not_reported_as_sent(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('Serveur injoignable'));

        $this->post('/contact', self::VALID)->assertSessionMissing('sent')->assertSessionHas('failed');
        $this->get('/contact')->assertSee('Votre texte est conservé')->assertSee('Client Test')->assertDontSee('injoignable');
    }

    public function test_repeated_messages_are_limited(): void
    {
        Mail::fake();
        foreach (range(1, 6) as $i) {
            $response = $this->post('/contact', self::VALID);
        }
        $response->assertSessionHas('failed');
        Mail::assertSentCount(5);
    }
}
