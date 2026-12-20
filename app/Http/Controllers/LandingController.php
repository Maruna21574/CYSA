<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use App\Support\ServiceGuides;
use App\Support\SiteContent;
use App\Support\TopicGuides;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Public website: home page, course topic pages, contact form and sitemap.
 */
class LandingController extends Controller
{
    public const SUBJECTS = ['demo' => 'Ukážka platformy', 'company' => 'Školenie zamestnancov', 'courses' => 'Kurzy a obsah', 'technical' => 'Technická podpora', 'other' => 'Iné'];

    public function show(): View
    {
        return view('landing');
    }

    public function topic(string $slug): View
    {
        $topics = SiteContent::topics();
        $index = array_find_key($topics, fn (array $topic): bool => SiteContent::slug($topic[1]) === $slug);

        abort_if($index === null, 404);

        [$icon, $title, $text] = $topics[$index];
        [$about, $situations, $skills] = SiteContent::details()[$index];
        $others = array_values(array_filter($topics, fn (array $topic): bool => $topic[1] !== $title));

        $guide = TopicGuides::for($slug);

        return view('site.topic', compact('guide', 'icon', 'title', 'text', 'about', 'situations', 'skills', 'others'));
    }

    public function service(string $slug): View
    {
        $services = SiteContent::services();
        $index = array_find_key($services, fn (array $service): bool => SiteContent::slug($service[1]) === $slug);

        abort_if($index === null, 404);

        [$icon, $audience, $title] = $services[$index];
        $guide = ServiceGuides::for($slug);
        $others = array_values(array_filter($services, fn (array $service): bool => $service[1] !== $audience));

        return view('site.service', compact('guide', 'icon', 'audience', 'title', 'others'));
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'), route('site.demo'), route('site.services'), route('site.about'), route('site.courses'), route('site.how'), route('site.contact'),
            ...array_map(fn (array $service): string => route('site.service', SiteContent::slug($service[1])), SiteContent::services()),
            ...array_map(fn (array $topic): string => route('site.topic', SiteContent::slug($topic[1])), SiteContent::topics()),
        ];

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function contact(Request $request): RedirectResponse
    {
        // Honeypot: the hidden "website" field is filled only by bots - pretend success.
        if (filled($request->input('website'))) {
            return redirect()->to($this->formUrl($request))->with('contact_sent', true);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'organization' => ['nullable', 'string', 'max:150'],
            'subject' => ['required', Rule::in(array_keys(self::SUBJECTS))],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => __('Na odoslanie správy potrebujeme váš súhlas so spracovaním údajov.'),
        ], [
            'name' => __('meno'), 'organization' => __('firma / organizácia'), 'subject' => __('téma'), 'message' => __('správa'),
        ]);

        $recipient = config('cysa.contact_email');

        if (blank($recipient)) {
            Log::warning('Contact form: CONTACT_EMAIL is not configured, message not sent.');

            return back()->withInput()->with('error', __('Správu sa momentálne nepodarilo odoslať. Skúste to prosím neskôr.'));
        }

        Mail::to($recipient)->send(new ContactMessage([
            'name' => $data['name'],
            'email' => $data['email'],
            'organization' => $data['organization'] ?? null,
            'subject' => self::SUBJECTS[$data['subject']],
            'message' => $data['message'],
        ]));

        return redirect()->to($this->formUrl($request))->with('contact_sent', true);
    }

    /** The same form is on the contact page and on the access request page. */
    private function formUrl(Request $request): string
    {
        return $request->input('source') === 'access' ? route('access.request') : route('site.contact');
    }
}
