<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontPageController extends Controller
{
    public function show(string $page): View
    {
        abort_unless(in_array($page, ['contact', 'faq', 'shipping', 'privacy', 'terms', 'cookies'], true), 404);

        $content = match ($page) {
            'contact' => [
                'eyebrow' => __('shop.footer.support'),
                'title' => __('shop.footer.contact'),
                'intro' => __('shop.footer_pages.contact_intro'),
                'sections' => [
                    [
                        'title' => __('shop.footer_pages.email_title'),
                        'body' => __('shop.footer_pages.email_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.phone_title'),
                        'body' => __('shop.footer_pages.phone_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.hours_title'),
                        'body' => __('shop.footer_pages.hours_body'),
                    ],
                ],
            ],
            'faq' => [
                'eyebrow' => __('shop.footer.support'),
                'title' => __('shop.footer.faq'),
                'intro' => __('shop.footer_pages.faq_intro'),
                'sections' => [
                    [
                        'title' => __('shop.footer_pages.faq_orders_title'),
                        'body' => __('shop.footer_pages.faq_orders_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.faq_payments_title'),
                        'body' => __('shop.footer_pages.faq_payments_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.faq_returns_title'),
                        'body' => __('shop.footer_pages.faq_returns_body'),
                    ],
                ],
            ],
            'shipping' => [
                'eyebrow' => __('shop.footer.support'),
                'title' => __('shop.footer.shipping'),
                'intro' => __('shop.footer_pages.shipping_intro'),
                'sections' => [
                    [
                        'title' => __('shop.footer_pages.shipping_rates_title'),
                        'body' => __('shop.footer_pages.shipping_rates_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.shipping_times_title'),
                        'body' => __('shop.footer_pages.shipping_times_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.shipping_tracking_title'),
                        'body' => __('shop.footer_pages.shipping_tracking_body'),
                    ],
                ],
            ],
            'privacy' => [
                'eyebrow' => __('shop.footer.privacy'),
                'title' => __('shop.footer.privacy'),
                'intro' => __('shop.footer_pages.privacy_intro'),
                'sections' => [
                    [
                        'title' => __('shop.footer_pages.privacy_collect_title'),
                        'body' => __('shop.footer_pages.privacy_collect_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.privacy_use_title'),
                        'body' => __('shop.footer_pages.privacy_use_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.privacy_control_title'),
                        'body' => __('shop.footer_pages.privacy_control_body'),
                    ],
                ],
            ],
            'terms' => [
                'eyebrow' => __('shop.footer.terms'),
                'title' => __('shop.footer.terms'),
                'intro' => __('shop.footer_pages.terms_intro'),
                'sections' => [
                    [
                        'title' => __('shop.footer_pages.terms_orders_title'),
                        'body' => __('shop.footer_pages.terms_orders_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.terms_content_title'),
                        'body' => __('shop.footer_pages.terms_content_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.terms_updates_title'),
                        'body' => __('shop.footer_pages.terms_updates_body'),
                    ],
                ],
            ],
            default => [
                'eyebrow' => __('shop.footer.cookies'),
                'title' => __('shop.footer.cookies'),
                'intro' => __('shop.footer_pages.cookies_intro'),
                'sections' => [
                    [
                        'title' => __('shop.footer_pages.cookies_essential_title'),
                        'body' => __('shop.footer_pages.cookies_essential_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.cookies_analytics_title'),
                        'body' => __('shop.footer_pages.cookies_analytics_body'),
                    ],
                    [
                        'title' => __('shop.footer_pages.cookies_choices_title'),
                        'body' => __('shop.footer_pages.cookies_choices_body'),
                    ],
                ],
            ],
        };

        return view('pages.storefront', [
            'pageKey' => $page,
            'content' => $content,
        ]);
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc,dns', 'max:255'],
            'source' => ['required', 'in:footer,home,product'],
        ]);

        return back()
            ->with('newsletter_success', __('shop.footer_pages.subscribe_success', ['email' => $validated['email']]))
            ->with('newsletter_source', $validated['source']);
    }
}
