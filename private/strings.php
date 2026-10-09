<?php

declare(strict_types=1);

/*
 * UI strings used by the shared partials and pages: footer, cookie banner,
 * in-app browser interstitial and legal pages. Identical on every site; the
 * language is picked with 'lang' in private/site.php (fallback: 'en').
 *
 * {placeholders} are filled by t($key, ['name' => ...]).
 * **Text** between double asterisks is shown in bold by richText().
 */

return [
    'en' => [
        // Footer
        'footer.label' => 'Site information',
        'footer.copyright' => '© {year} {name}. All rights reserved.',
        'footer.privacy' => 'Privacy Policy',
        'footer.cookies' => 'GDPR & Cookie Policy',
        'footer.preferences' => 'Cookie preferences',

        // Cookie consent banner
        'consent.label' => 'Cookie consent',
        'consent.text' => 'This website uses technical cookies and, only with your consent, Google AdSense advertising cookies.',
        'consent.policy' => 'Read our Cookie Policy',
        'consent.reject' => 'Reject',
        'consent.accept' => 'Accept',

        // In-app browser interstitial (open-browser.php)
        'inapp.title' => 'Open in browser',
        'inapp.subtitle.ios' => 'You’re viewing this page inside **{app}**. To continue, open it in **Safari**.',
        'inapp.subtitle.android' => 'You’re viewing this page inside **{app}**. To continue, open it in **Chrome**.',
        'inapp.subtitle.other' => 'You’re viewing this page inside **{app}**. To continue, open it in your browser.',
        'inapp.this_app' => 'an app',
        'inapp.open_safari' => 'Open in Safari',
        'inapp.open_browser' => 'Open in browser',
        'inapp.open_chrome' => 'Open in Chrome',
        'inapp.copy' => 'Copy link',
        'inapp.copied' => 'Copied!',
        'inapp.copy_failed' => 'Select the link below and copy it',
        'inapp.auto_hint' => 'If nothing happens, follow the steps below.',
        'inapp.steps_title' => 'How to open it manually',
        'inapp.step.menu' => 'Tap the **three dots ({dots})** in the top right corner',
        'inapp.step.menu_tiktok' => 'Tap the **three dots (⋯)** or the **share icon** in the top right corner',
        'inapp.step.open_ios' => 'Tap **“Open in Safari”** (or **“Open in external browser”**)',
        'inapp.step.open_android' => 'Tap **“Open in Chrome”** (or **“Open in browser”**)',
        'inapp.step.open_browser' => 'Tap **“Open in browser”**',
        'inapp.continue_manually' => 'Continue manually',

        // Legal pages
        'legal.privacy.title' => 'Privacy Policy',
        'legal.privacy.description' => 'How the official link page of {name} processes personal data under the GDPR.',
        'legal.cookies.title' => 'GDPR & Cookie Policy',
        'legal.cookies.description' => 'How the official link page of {name} handles cookies and how you can manage your choices.',
        'legal.header_label' => '{name} official profile background',
        'legal.back' => 'Back to the official links',
    ],

    'it' => [
        // Footer
        'footer.label' => 'Informazioni sul sito',
        'footer.copyright' => '© {year} {name}. Tutti i diritti riservati.',
        'footer.privacy' => 'Privacy Policy',
        'footer.cookies' => 'Policy GDPR e Cookie',
        'footer.preferences' => 'Preferenze cookie',

        // Cookie consent banner
        'consent.label' => 'Consenso ai cookie',
        'consent.text' => 'Questo sito utilizza cookie tecnici e, solo con il tuo consenso, cookie pubblicitari di Google AdSense.',
        'consent.policy' => 'Leggi la Cookie Policy',
        'consent.reject' => 'Rifiuta',
        'consent.accept' => 'Accetta',

        // In-app browser interstitial (open-browser.php)
        'inapp.title' => 'Apri nel browser',
        'inapp.subtitle.ios' => 'Stai visualizzando questa pagina all’interno di **{app}**. Per continuare, aprila in **Safari**.',
        'inapp.subtitle.android' => 'Stai visualizzando questa pagina all’interno di **{app}**. Per continuare, aprila in **Chrome**.',
        'inapp.subtitle.other' => 'Stai visualizzando questa pagina all’interno di **{app}**. Per continuare, aprila nel tuo browser.',
        'inapp.this_app' => 'un’app',
        'inapp.open_safari' => 'Apri in Safari',
        'inapp.open_browser' => 'Apri nel browser',
        'inapp.open_chrome' => 'Apri in Chrome',
        'inapp.copy' => 'Copia link',
        'inapp.copied' => 'Link copiato!',
        'inapp.copy_failed' => 'Seleziona il link qui sotto e copialo',
        'inapp.auto_hint' => 'Se non succede nulla, segui i passaggi qui sotto.',
        'inapp.steps_title' => 'Come aprirlo manualmente',
        'inapp.step.menu' => 'Tocca i **tre puntini ({dots})** in alto a destra',
        'inapp.step.menu_tiktok' => 'Tocca i **tre puntini (⋯)** o l’**icona di condivisione** in alto a destra',
        'inapp.step.open_ios' => 'Tocca **“Apri in Safari”** (o **“Apri nel browser esterno”**)',
        'inapp.step.open_android' => 'Tocca **“Apri in Chrome”** (o **“Apri nel browser”**)',
        'inapp.step.open_browser' => 'Tocca **“Apri nel browser”**',
        'inapp.continue_manually' => 'Continua manualmente',

        // Legal pages
        'legal.privacy.title' => 'Privacy Policy',
        'legal.privacy.description' => 'Come la pagina ufficiale dei link di {name} tratta i dati personali ai sensi del GDPR.',
        'legal.cookies.title' => 'Policy GDPR e Cookie',
        'legal.cookies.description' => 'Come la pagina ufficiale dei link di {name} tratta i cookie e come puoi gestire le tue scelte.',
        'legal.header_label' => 'Sfondo ufficiale del profilo di {name}',
        'legal.back' => 'Torna ai link ufficiali',
    ],
];
