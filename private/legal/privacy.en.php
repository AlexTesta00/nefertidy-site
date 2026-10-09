<?php

declare(strict_types=1);

/*
 * Privacy Policy, English text. Rendered by public/privacy-policy.php,
 * which provides $site (private/site.php via loadSite()).
 * This is a template: have it reviewed by a legal professional.
 *
 * @var array $site
 */

$hasAds = $site['adsenseClient'] !== null;
$hasBanner = consentBannerEnabled();
$external = 'target="_blank" rel="noopener noreferrer"';
$controller = legalControllerDetails();
$controllerLabels = ['legalName' => 'Name / company name', 'legalAddress' => 'Address', 'legalEmail' => 'Contact email'];

?>
<p class="legal-updated">Last updated: <time datetime="<?= e($site['legalUpdated']) ?>"><?= e($site['legalUpdated']) ?></time></p>

<p>
  This Privacy Policy explains how personal data is processed when you visit the official link page of
  <strong><?= e($site['name']) ?></strong> (the “Website”). It is provided under Article 13 of Regulation (EU) 2016/679
  (General Data Protection Regulation, “GDPR”) and Legislative Decree 196/2003 (Italian Personal Data Protection Code),
  as amended by Legislative Decree 101/2018.
</p>

<h2>1. Data Controller</h2>
<?php if ($controller === []): ?>
<p>
  The data controller is the owner and operator of this Website (the “Controller”, “we”). For anything related to this
  policy or to your personal data you can contact the Controller through the official contact channels and social
  profiles linked on the Website.
</p>
<?php else: ?>
<p>The data controller (the “Controller”, “we”) is:</p>
<ul>
  <?php foreach ($controller as $field => $detail): ?>
  <li><strong><?= e($controllerLabels[$field]) ?>:</strong> <?= $detail ?></li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>
<p>No Data Protection Officer has been appointed, as one is not required for the processing described here (Art. 37 GDPR).</p>

<h2>2. What this Website is</h2>
<p>
  The Website is a single page that lists the official links and social media profiles of <?= e($site['name']) ?>.
  It has no registration, user accounts, contact forms, comments, newsletter or online shop, and it never asks you to
  enter personal data.
</p>
<p>
  When you click a link you leave the Website and reach a third-party platform (for example Instagram, Telegram, X or
  OnlyFans). From that moment your data is processed by that platform under its own privacy policy (see section 5).
</p>

<h2>3. Personal data we process</h2>

<h3>3.1 Browsing data</h3>
<p>
  As with any website, the web server that hosts the Website automatically records some technical information every
  time a page or file is requested. These server logs are kept by our hosting provider and contain:
</p>
<ul>
  <li>the IP address of your device;</li>
  <li>the browser type and version and the operating system (the “user agent”);</li>
  <li>the date and time of the request;</li>
  <li>the page or file requested and the server response (status code, amount of data sent);</li>
  <li>the address of the page you came from (referrer), if your browser sends it.</li>
</ul>
<p>
  This data is used only to deliver the pages, keep the Website secure (for example to detect abuse and attacks) and
  fix technical problems. We do not use it to identify you or to build profiles.
</p>
<p>
  The Website also reads your browser's user agent to recognise the built-in browsers of Instagram, Facebook,
  Messenger, Threads and TikTok, so that it can open the page in your default browser or explain how to do it. This
  check happens in real time and its result is not recorded.
</p>

<h3>3.2 Cookies</h3>
<?php if ($hasBanner): ?>
<p>The Website sets a single first-party technical cookie, strictly necessary to remember your choice in the cookie banner:</p>
<ul>
  <li><code>cookie_consent</code>: stores for 12 months your choice about advertising cookies (accepted or rejected).</li>
</ul>
<p>This cookie is not used for profiling and does not require your consent.</p>
<?php else: ?>
<p><strong>The Website does not set any cookies</strong>, neither technical nor profiling.</p>
<?php endif; ?>
<p>
  On the page that helps you leave an app's built-in browser, the Website keeps a temporary technical marker in your
  browser's session storage, so that it tries to open your default browser only once per tab. The marker contains only
  the address of the page being opened, is never sent to the server and is deleted when the tab is closed. Details are
  in the <a href="./cookie-policy.php">GDPR &amp; Cookie Policy</a>.
</p>

<?php if ($hasAds): ?>
<h3>3.3 Advertising data (Google AdSense)</h3>
<?php if ($hasBanner): ?>
<p>
  The Website can show ads served by Google AdSense. The AdSense code is <strong>blocked by default</strong> and is
  loaded only after you click “Accept” on the cookie banner. If you accept, Google may use cookies and similar
  identifiers (for example <code>__gads</code>, <code>__gpi</code> and, on doubleclick.net, <code>IDE</code>), together
  with your IP address and information about your device and browser, to show ads, personalise them, limit how often
  you see them and measure their performance. If you reject or ignore the banner, AdSense is not loaded at all.
</p>
<?php else: ?>
<p>
  The Website shows ads served by Google AdSense. Consent to advertising cookies is requested and managed through
  Google's consent message (a Google-certified consent management platform) shown on your first visit, and Google uses
  cookies and similar identifiers (for example <code>__gads</code>, <code>__gpi</code> and <code>IDE</code>), together
  with your IP address and device information, only in line with the choices you make there.
</p>
<?php endif; ?>
<?php endif; ?>

<h2>4. Purposes and legal bases</h2>
<ul>
  <li>
    <strong>Running the Website and keeping it secure</strong> (server logs, recognition of in-app browsers): our
    legitimate interest in offering a working and secure website (Art. 6(1)(f) GDPR). The session-storage marker
    described in section 3.2 is strictly necessary for this purpose and is therefore exempt from consent under
    Art. 122(1) of the Italian Personal Data Protection Code.
  </li>
  <?php if ($hasBanner): ?>
  <li>
    <strong>Remembering your cookie choice</strong> (the <code>cookie_consent</code> technical cookie): technical
    cookies are exempt from consent under Art. 122(1) of the Italian Personal Data Protection Code; the related
    processing is based on our legitimate interest in respecting the choice you made (Art. 6(1)(f) GDPR).
  </li>
  <?php endif; ?>
  <?php if ($hasAds): ?>
  <li>
    <strong>Showing and measuring advertising</strong> (Google AdSense): your consent (Art. 6(1)(a) GDPR and Art. 122
    of the Italian Personal Data Protection Code), which you can withdraw at any time.
  </li>
  <?php endif; ?>
</ul>
<p>
  Browsing data is needed to display the Website, so it cannot be refused while you use it.
  <?php if ($hasAds): ?>Consent to advertising cookies is optional: if you refuse it, you can use the Website in exactly the same way.<?php endif; ?>
</p>

<h2>5. Who receives the data</h2>
<p>The data is processed by the Controller and, for the purposes above, by the following providers:</p>
<ul>
  <li>
    <strong>Hosting provider</strong>: <?= e($site['hostingProvider']) ?>, which hosts the Website and keeps the server
    logs as a data processor on our behalf (Art. 28 GDPR).
  </li>
  <li>
    <strong>Google Fonts</strong>: Google Ireland Limited and Google LLC. The Poppins font is loaded from
    <code>fonts.googleapis.com</code> and <code>fonts.gstatic.com</code>: to deliver it, your browser sends your IP
    address and user agent to Google.
  </li>
  <li>
    <strong>Content delivery networks (CDN)</strong>: Tailwind Labs Inc. (<code>cdn.tailwindcss.com</code>), which
    delivers the page styles, and Cloudflare, Inc. (<code>cdnjs.cloudflare.com</code>), which delivers an animation
    library on some pages. To deliver these files they receive your IP address and technical data about the request.
  </li>
  <?php if ($hasAds): ?>
  <li>
    <strong>Google AdSense</strong>: Google Ireland Limited (Gordon House, Barrow Street, Dublin 4, Ireland) and Google
    LLC, only if advertising cookies are accepted. Google acts as an independent controller: see
    <a href="https://policies.google.com/technologies/partner-sites" <?= $external ?>>how Google uses information from sites that use its services</a>
    and the <a href="https://policies.google.com/privacy" <?= $external ?>>Google Privacy Policy</a>.
  </li>
  <?php endif; ?>
  <li>
    <strong>Linked platforms</strong>: the services you reach through the links (such as Instagram, Telegram, X and
    OnlyFans) are independent controllers. The Website does not pass any personal data to them; what they collect when
    you visit them is governed by their own privacy policies.
  </li>
</ul>
<p>Data is not sold and is not disseminated. It may be disclosed to public authorities only when required by law.</p>

<h2>6. Transfers outside the European Economic Area</h2>
<p>
  Some of the providers above (Google, Tailwind Labs and Cloudflare) are based in the United States or may process data
  there. These transfers rely on the European Commission's adequacy decision of 10 July 2023 for companies certified
  under the EU–US Data Privacy Framework and/or on the Standard Contractual Clauses adopted by the European Commission
  (Articles 45 and 46 GDPR).
</p>

<h2>7. How long we keep the data</h2>
<ul>
  <li>
    <strong>Server logs</strong>: only for the time strictly necessary for security and operation, according to the
    retention policy of the hosting provider, after which they are deleted or anonymised. They may be kept longer only
    when needed to investigate an attack or a crime against the Website.
  </li>
  <li><strong>Session-storage marker</strong>: until the browser tab is closed.</li>
  <?php if ($hasBanner): ?>
  <li><code>cookie_consent</code>: 12 months.</li>
  <?php endif; ?>
  <?php if ($hasAds): ?>
  <li><strong>Google advertising cookies</strong>: the periods set by Google, listed in the GDPR &amp; Cookie Policy.</li>
  <?php endif; ?>
</ul>

<h2>8. Your rights</h2>
<p>Under Articles 15 to 22 GDPR you have the right to:</p>
<ul>
  <li>access your personal data and receive a copy of it (Art. 15);</li>
  <li>have inaccurate data corrected (Art. 16);</li>
  <li>have your data erased (Art. 17);</li>
  <li>restrict the processing (Art. 18);</li>
  <li>receive your data in a structured, commonly used and machine-readable format and transmit it to another controller (Art. 20);</li>
  <li>object at any time to processing based on our legitimate interest (Art. 21);</li>
  <?php if ($hasAds): ?>
  <li>
    withdraw your consent to advertising cookies at any time, without affecting the lawfulness of the processing
    carried out before the withdrawal (Art. 7(3)):
    <?php if ($hasBanner): ?>use the “Cookie preferences” link at the bottom of every page;<?php else: ?>use the privacy and cookie settings link shown by Google's consent message;<?php endif; ?>
  </li>
  <?php endif; ?>
  <li>
    lodge a complaint with a supervisory authority: in Italy, the Garante per la protezione dei dati personali
    (<a href="https://www.garanteprivacy.it" <?= $external ?>>www.garanteprivacy.it</a>), or the authority of the EU
    country where you live or work.
  </li>
</ul>
<p>
  To exercise your rights, <?= isset($controller['legalEmail']) ? 'write to ' . $controller['legalEmail'] : 'contact the Controller through the contact channels linked on the Website' ?>. We will reply without undue delay and in
  any case within one month, which may be extended by two further months for complex requests (Art. 12(3) GDPR).
  Because the Website does not collect data that directly identifies you, we may ask for additional information to find
  the data that concerns you (Art. 11 GDPR).
</p>

<h2>9. Minors</h2>
<p>
  The Website is not intended for minors.
  <?php if ($site['adultContent']): ?>Some of the content reached through its links, in particular on subscription platforms, is reserved for adults aged 18 or over, and access to it is subject to the age checks and terms of those platforms.<?php endif; ?>
  We do not knowingly collect personal data from anyone under 18. If you believe that a minor has provided us with
  personal data, please contact us and we will delete it.
</p>

<h2>10. Automated decision-making</h2>
<p>
  The Website does not make decisions based solely on automated processing, including profiling, that produce legal
  effects concerning you or similarly significantly affect you (Art. 22 GDPR).
  <?php if ($hasAds): ?>If you consent to advertising cookies, Google may use them to personalise the ads you see; you can manage ad personalisation in <a href="https://adssettings.google.com" <?= $external ?>>Google Ads Settings</a>.<?php endif; ?>
</p>

<h2>11. Changes to this policy</h2>
<p>
  We may update this Privacy Policy when the Website or the applicable law changes. The current version is always
  published on this page, and the date at the top shows when it was last updated.
</p>
