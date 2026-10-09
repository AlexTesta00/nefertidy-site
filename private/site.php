<?php

declare(strict_types=1);

/*
 * Per-site settings, read by loadSite() in bootstrap.php.
 * This is the only shared private file that differs between the sites.
 *
 * legalName, legalAddress and legalEmail are optional. While they are empty,
 * the Privacy Policy and the Cookie Policy describe the data controller with
 * generic wording (the owner of the Website, reachable through the contact
 * channels linked on the site). When they are filled, the specific controller
 * details are shown instead.
 */

return [
    'name'            => 'Nefertidy',               // display name used in the footer and legal pages
    'lang'            => 'it',                      // 'en' or 'it' (UI strings and legal texts)
    'legalName'       => '',                        // optional: name / company name of the data controller
    'legalAddress'    => '',                        // optional: address of the data controller
    'legalEmail'      => '',                        // optional: contact email of the data controller
    'legalUpdated'    => '2026-10-09',              // "Last updated" date of the legal pages
    'hostingProvider' => 'Hostinger International Ltd.',
    'adsenseClient'   => null,                      // Google AdSense publisher ID, or null without ads
    'consentBanner'   => false,                     // true: AdSense waits for consent in the site's own banner;
                                                    // false: AdSense loads directly (consent via Google's certified CMP)
    'adultContent'    => true,                      // the links include 18+ content (OnlyFans)
];
