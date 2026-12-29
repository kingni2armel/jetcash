<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class ContactController extends Controller
{
    private const MESSAGES_PER_HOUR = 5;

    public function show(Request $request): View
    {
        $rate = $this->rateMessage($request);

        return view('pages.contact', [
            'subject' => $rate ? __('site.rate.subject') : ($request->query('sujet') === 'transfert' ? __('site.transfer.subject') : ''),
            'prefill' => $rate ?? '',
        ]);
    }

    /** Demande de taux : ouvre WhatsApp si le numéro est renseigné, sinon le formulaire déjà rempli. */
    public function rate(Request $request): RedirectResponse
    {
        $message = $this->rateMessage($request) ?? __('site.rate.message_empty');

        if ($whatsapp = config('jetcash.whatsapp')) {
            return redirect()->away("https://wa.me/$whatsapp?text=".rawurlencode($message));
        }

        return redirect()->to(route(app()->getLocale().'.contact', array_filter([
            'sens' => $request->query('sens'),
            'devise' => $request->query('devise'),
            'montant' => $request->query('montant'),
        ], is_string(...))).'#formulaire');
    }

    public function send(ContactRequest $request): RedirectResponse
    {
        $page = redirect()->to(route(app()->getLocale().'.contact').'#formulaire');
        $key = 'contact:'.$request->ip();

        // Champ invisible rempli : c'est un robot. On répond comme si tout allait bien, sans rien envoyer.
        if ($request->filled('site_url_check')) {
            return $page->with('sent', true);
        }

        if (RateLimiter::tooManyAttempts($key, self::MESSAGES_PER_HOUR)) {
            return $page->withInput()->with('failed', __('site.form.too_many'));
        }

        RateLimiter::hit($key, 3600);

        try {
            Mail::to(config('jetcash.email'))->send(new ContactMessage($request->safe()->only(['name', 'email', 'phone', 'subject', 'message'])));
        } catch (Throwable $e) {
            report($e);

            return $page->withInput()->with('failed', __('site.form.failed'));
        }

        return $page->with('sent', true);
    }

    private function rateMessage(Request $request): ?string
    {
        $currency = $request->query('devise');

        if (! in_array($currency, array_keys(config('jetcash.currencies')), true)) {
            return null;
        }

        $message = __('site.rate.message', [
            'action' => __($request->query('sens') === 'vendre' ? 'site.rate.sell' : 'site.rate.buy'),
            'currency' => __("site.currencies.$currency.0")." ($currency)",
        ]);
        $amount = $request->query('montant');

        if (is_string($amount) && preg_match('/^\d[\d\s.,]{0,14}$/', $amount)) {
            $message .= ' '.__('site.rate.amount', ['amount' => trim($amount).' '.$currency]);
        }

        return $message;
    }
}
