<?php

declare(strict_types=1);

/*
 * GDPR & Cookie Policy, English text. Rendered by public/cookie-policy.php,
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

$cookieColumns = ['Name', 'Provider', 'Type', 'Purpose', 'Duration'];
$cookieRows = [];

if ($hasBanner) {
    $cookieRows[] = ['cookie_consent', 'This Website (first party)', 'Technical', 'Stores your choice about advertising cookies (accepted or rejected), so that the banner is not shown again.', '12 months'];
}

if ($hasAds) {
    $cookieRows[] = ['__gads', 'Google (set on this Website’s domain)', 'Advertising', 'Advertising: serving ads, frequency capping and measurement.', 'Set by Google'];
    $cookieRows[] = ['__gpi', 'Google (set on this Website’s domain)', 'Advertising', 'Advertising: serving ads, frequency capping and measurement.', 'Set by Google'];
    $cookieRows[] = ['IDE', 'Google (doubleclick.net, third party)', 'Advertising', 'Advertising: personalisation, frequency capping and measurement of ads.', 'Set by Google'];
    $cookieRows[] = ['test_cookie', 'Google (doubleclick.net, third party)', 'Advertising', 'Advertising: checks whether your browser accepts cookies.', 'Set by Google'];
}

?>
<p class="legal-updated">Last updated: <time datetime="<?= e($site['legalUpdated']) ?>"><?= e($site['legalUpdated']) ?></time></p>

<p>
  This policy explains how the official link page of <strong><?= e($site['name']) ?></strong> (the “Website”) uses
  cookies and similar technologies, and how you can manage your choices. It complements the
  <a href="./privacy-policy.php">Privacy Policy</a>, which describes all the personal data processed through the
  Website and your rights under the GDPR.
</p>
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

<h2>1. What cookies are</h2>
<p>
  Cookies are small text files that a website saves in your browser so that it can recognise the browser on later
  requests or remember information about it. Similar technologies, such as local or session storage, pixels or device
  identifiers, work in a comparable way and are subject to the same rules.
</p>
<p>
  Cookies can be <strong>first-party</strong>, when they are set by the website you are visiting, or
  <strong>third-party</strong>, when they are set by another domain (for example an advertising network). They can be
  <strong>session</strong> cookies, deleted when you close the browser, or <strong>persistent</strong> cookies, which
  remain until they expire or you delete them.
</p>

<h2>2. Technical cookies and profiling cookies</h2>
<p>
  <strong>Technical cookies</strong> are strictly necessary to run a website or to provide a service you have
  explicitly requested. Under Art. 122(1) of the Italian Personal Data Protection Code and Art. 5(3) of the ePrivacy
  Directive they can be used without your consent; you are informed about them in this policy.
</p>
<p>
  <strong>Profiling and advertising cookies</strong> are used to recognise your browser over time, build a profile of
  your interests, show you personalised ads or measure advertising. They may be used only after you have given free,
  specific and informed consent, and the website must work in the same way if you refuse them.
</p>

<h2>3. Cookies used on this Website</h2>
<?php if ($cookieRows === []): ?>
<p>
  <strong>The Website does not set any cookies</strong>: neither technical cookies nor profiling cookies. It does not
  use advertising or analytics services, and for this reason it does not show a cookie banner.
</p>
<?php else: ?>
<div class="legal-table">
  <table>
    <thead>
      <tr>
        <?php foreach ($cookieColumns as $column): ?>
          <th scope="col"><?= e($column) ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cookieRows as $row): ?>
        <tr>
          <?php foreach ($row as $column => $cell): ?>
            <td data-label="<?= e($cookieColumns[$column]) ?>"><?= $column === 0 ? '<code>' . e($cell) . '</code>' : e($cell) ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php if ($hasAds): ?>
<p>
  <?php if ($hasBanner): ?>Google advertising cookies are set only after you click “Accept” on the cookie banner.<?php else: ?>Google advertising cookies are set only in line with the choices you make in Google's consent message.<?php endif; ?>
  Google may also use other cookies and identifiers and may change their names and durations: see
  <a href="https://policies.google.com/technologies/cookies" <?= $external ?>>how Google uses cookies</a> and
  <a href="https://policies.google.com/technologies/partner-sites" <?= $external ?>>how Google uses information from sites that use its services</a>.
</p>
<?php endif; ?>

<h3>Session storage</h3>
<p>
  The only similar technology the Website uses is a temporary technical marker in your browser's session storage
  (key <code>inapp-escape:</code> followed by a page address). It is set only on the page that helps visitors leave the
  built-in browser of apps such as Instagram, Facebook or TikTok, and records that the Website has already tried to open
  the page in your default browser, so that it does not try again in the same tab. It contains only the address of the
  page being opened, is never sent to the server and is deleted when you close the tab. Being strictly necessary, it
  does not require consent.
</p>

<h3>Third-party resources</h3>
<p>
  To display its pages, the Website loads fonts, styles and scripts from third-party services: Google Fonts
  (<code>fonts.googleapis.com</code> and <code>fonts.gstatic.com</code>, operated by Google), <code>cdn.tailwindcss.com</code>
  (Tailwind Labs) and <code>cdnjs.cloudflare.com</code> (Cloudflare). To deliver these files, your browser sends these
  services technical data such as your IP address and user agent. The Website does not control how they process this
  data or whether they use cookies or similar technologies: please refer to the privacy information of each provider,
  such as the <a href="https://policies.google.com/privacy" <?= $external ?>>Google Privacy Policy</a> and the
  <a href="https://www.cloudflare.com/privacypolicy/" <?= $external ?>>Cloudflare Privacy Policy</a> (for Tailwind Labs,
  see <a href="https://tailwindcss.com" <?= $external ?>>tailwindcss.com</a>).
</p>

<h2>4. How to manage your choices</h2>
<?php if ($hasBanner): ?>
<h3>Cookie banner</h3>
<p>
  On your first visit a banner lets you accept or reject advertising cookies with a single click: rejecting is as easy
  as accepting. Until you choose, and if you reject, no advertising cookies are set and AdSense is not loaded.
</p>
<h3>“Cookie preferences” link</h3>
<p>
  You can change your choice at any time with the “Cookie preferences” link at the bottom of every page, which opens
  the banner again. If you withdraw a consent you had given, the page reloads without AdSense.
</p>
<?php elseif ($hasAds): ?>
<h3>Google's consent message</h3>
<p>
  On your first visit Google's consent message lets you accept or refuse advertising cookies. You can change your
  choice at any time with the privacy and cookie settings link that the message leaves on the page.
</p>
<?php endif; ?>
<h3>Browser settings</h3>
<p>
  You can block or delete cookies and other site data at any time in your browser settings, including those of the
  third-party services mentioned above.
  <?php if ($hasBanner): ?>If you block all cookies, the Website cannot remember your choice and shows the banner again on every visit.<?php endif; ?>
  Instructions for the most common browsers:
</p>
<ul>
  <li><a href="https://support.google.com/chrome/answer/95647" <?= $external ?>>Google Chrome</a></li>
  <li><a href="https://support.apple.com/guide/safari/manage-cookies-sfri11471/mac" <?= $external ?>>Apple Safari</a></li>
  <li><a href="https://support.mozilla.org/kb/clear-cookies-and-site-data-firefox" <?= $external ?>>Mozilla Firefox</a></li>
  <li><a href="https://support.microsoft.com/microsoft-edge/delete-cookies-in-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" <?= $external ?>>Microsoft Edge</a></li>
</ul>
<?php if ($hasAds): ?>
<h3>Advertising preferences</h3>
<p>
  You can manage personalised ads from Google in <a href="https://adssettings.google.com" <?= $external ?>>Google Ads Settings</a>
  and the interest-based advertising of many providers on
  <a href="https://www.youronlinechoices.eu" <?= $external ?>>www.youronlinechoices.eu</a>.
</p>
<?php endif; ?>

<h2>5. Your rights</h2>
<p>
  You can exercise the rights provided by Articles 15 to 22 GDPR (including access, erasure, objection<?= $hasAds ? ' and the withdrawal of consent' : '' ?>)
  and lodge a complaint with the Garante per la protezione dei dati personali, as described in the
  <a href="./privacy-policy.php">Privacy Policy</a>. To contact us, <?= isset($controller['legalEmail']) ? 'write to ' . $controller['legalEmail'] : 'use the contact channels linked on the Website' ?>.
</p>

<h2>6. Legal references</h2>
<ul>
  <li>Regulation (EU) 2016/679 (General Data Protection Regulation, GDPR);</li>
  <li>Directive 2002/58/EC (ePrivacy Directive), as amended by Directive 2009/136/EC;</li>
  <li>Legislative Decree 196/2003 (Italian Personal Data Protection Code), as amended by Legislative Decree 101/2018, in particular Art. 122;</li>
  <li>Garante per la protezione dei dati personali, “Guidelines on cookies and other tracking tools” of 10 June 2021 (doc. web no. 9677876).</li>
</ul>

<h2>7. Changes to this policy</h2>
<p>
  We may update this policy if the Website starts using cookies or similar technologies, or if the ones it uses change.
  The date at the top shows when it was last updated.
</p>
