<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use App\Models\User;
use App\Support\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function message(array $overrides = []): array
    {
        return [
            'name' => 'Jana Nováková',
            'email' => 'jana@skola.sk',
            'organization' => 'ZŠ Hlavná',
            'subject' => 'demo',
            'message' => 'Máme záujem o ukážku platformy pre naše oddelenie.',
            'consent' => '1',
            ...$overrides,
        ];
    }

    public function test_every_public_page_has_its_own_title_and_one_main_heading(): void
    {
        $titles = [];

        foreach (['home', 'site.services', 'site.about', 'site.courses', 'site.how', 'site.contact'] as $route) {
            $html = $this->get(route($route))->assertOk()->assertSee(route('login'))->getContent();

            $this->assertSame(1, substr_count($html, '<h1'), $route);
            preg_match('/<title>(.*?)<\/title>/s', $html, $title);
            $titles[] = $title[1];
        }

        $this->assertSame($titles, array_unique($titles));
    }

    public function test_every_course_topic_has_its_own_page_listed_in_the_sitemap(): void
    {
        $sitemap = $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml');

        foreach (SiteContent::topics() as [$icon, $title]) {
            $url = route('site.topic', SiteContent::slug($title));

            $this->get($url)->assertOk()->assertSee($title)->assertSeeInOrder(['Príklad z praxe', 'Varovné znaky', 'Čo urobiť', 'Časté otázky']);
            $this->get(route('home'))->assertSee($url);
            $sitemap->assertSee($url);
        }

        $this->get(route('site.topic', 'neexistuje'))->assertNotFound();
    }

    public function test_every_service_has_its_own_page_in_the_menu_and_sitemap(): void
    {
        $home = $this->get(route('home'));
        $sitemap = $this->get(route('sitemap'));

        foreach (SiteContent::services() as [$icon, $audience, $title]) {
            $url = route('site.service', SiteContent::slug($audience));

            $this->get($url)->assertOk()->assertSeeInOrder([$title, 'Čo získate', 'Ako to prebieha', 'Časté otázky']);
            $home->assertSee($url);
            $sitemap->assertSee($url);
        }

        $this->get(route('site.service', 'neexistuje'))->assertNotFound();
    }

    public function test_public_demo_page_offers_both_entries_without_signing_in(): void
    {
        $this->get(route('site.demo'))
            ->assertOk()
            ->assertSee(route('demo.start', 'zamestnanec'))
            ->assertSee(route('demo.start', 'admin'))
            ->assertSee('Phishing a podvodné správy', false);

        $this->get(route('home'))->assertSee(route('site.demo'));
        $this->get(route('sitemap'))->assertSee(route('site.demo'));
        $this->assertGuest();
    }

    public function test_signed_in_user_gets_link_to_the_app(): void
    {
        $this->actingAs(User::factory()->employee()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee(__('Do aplikácie'));
    }

    public function test_contact_form_sends_email_to_configured_address(): void
    {
        Mail::fake();
        config(['cysa.contact_email' => 'info@cysa.test']);

        $this->post(route('contact.store'), $this->message())
            ->assertRedirect(route('site.contact'))
            ->assertSessionHas('contact_sent');

        Mail::assertQueued(ContactMessage::class, fn (ContactMessage $mail) => $mail->hasTo('info@cysa.test')
            && $mail->hasReplyTo('jana@skola.sk')
            && $mail->data['subject'] === 'Ukážka platformy');
    }

    public function test_contact_form_is_validated_and_requires_consent(): void
    {
        Mail::fake();
        config(['cysa.contact_email' => 'info@cysa.test']);

        $this->post(route('contact.store'), $this->message(['consent' => null, 'email' => 'zly', 'subject' => 'hacker']))
            ->assertSessionHasErrors(['consent', 'email', 'subject']);

        Mail::assertNothingQueued();
    }

    public function test_access_request_page_sends_the_form_and_returns_to_itself(): void
    {
        Mail::fake();
        config(['cysa.contact_email' => 'info@cysa.test']);

        $this->get(route('login'))->assertSee(route('access.request'));
        $this->get(route('access.request'))->assertOk()->assertSee(route('contact.store'));

        $this->post(route('contact.store'), $this->message(['source' => 'access']))
            ->assertRedirect(route('access.request'))
            ->assertSessionHas('contact_sent');

        Mail::assertQueued(ContactMessage::class);
    }

    public function test_bots_filling_the_honeypot_are_ignored(): void
    {
        Mail::fake();
        config(['cysa.contact_email' => 'info@cysa.test']);

        $this->post(route('contact.store'), $this->message(['website' => 'http://spam.example']))
            ->assertSessionHas('contact_sent');

        Mail::assertNothingQueued();
    }

    public function test_contact_form_is_rate_limited(): void
    {
        Mail::fake();
        config(['cysa.contact_email' => 'info@cysa.test']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.store'), $this->message());
        }

        $this->post(route('contact.store'), $this->message())->assertStatus(429);
    }

    public function test_it_offers_the_phishing_exercise_and_answers_common_questions(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Spoznáte podvod?', 'Nahlásiť ako phishing']);

        $this->get(route('site.how'))->assertSeeInOrder(['Ako to funguje', 'Časté otázky', 'Ako pridáme zamestnancov?']);
    }

    public function test_every_course_topic_has_a_detail_popup(): void
    {
        $html = $this->get(route('site.courses'))->assertOk()->getContent();

        $this->assertSame(8, substr_count($html, '<dialog '));
        $this->assertSame(8, substr_count($html, 'Čo sa zamestnanec naučí'));
    }
}
