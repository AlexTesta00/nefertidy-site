<?php

declare(strict_types=1);

/*
 * Policy GDPR e Cookie, testo italiano. Visualizzata da public/cookie-policy.php,
 * che fornisce $site (private/site.php tramite loadSite()).
 * È un modello: va fatto verificare da un professionista legale.
 *
 * @var array $site
 */

$hasAds = $site['adsenseClient'] !== null;
$hasBanner = consentBannerEnabled();
$external = 'target="_blank" rel="noopener noreferrer"';
$controller = legalControllerDetails();
$controllerLabels = ['legalName' => 'Nome e cognome / ragione sociale', 'legalAddress' => 'Indirizzo', 'legalEmail' => 'Email di contatto'];

$cookieColumns = ['Nome', 'Fornitore', 'Tipologia', 'Finalità', 'Durata'];
$cookieRows = [];

if ($hasBanner) {
    $cookieRows[] = ['cookie_consent', 'Questo Sito (prima parte)', 'Tecnico', 'Memorizza la tua scelta sui cookie pubblicitari (accettati o rifiutati), così che il banner non venga mostrato di nuovo.', '12 mesi'];
}

if ($hasAds) {
    $cookieRows[] = ['__gads', 'Google (sul dominio del Sito)', 'Pubblicitario', 'Pubblicità: erogazione degli annunci, limitazione della frequenza di visualizzazione e misurazione.', 'Stabilita da Google'];
    $cookieRows[] = ['__gpi', 'Google (sul dominio del Sito)', 'Pubblicitario', 'Pubblicità: erogazione degli annunci, limitazione della frequenza di visualizzazione e misurazione.', 'Stabilita da Google'];
    $cookieRows[] = ['IDE', 'Google (doubleclick.net, terza parte)', 'Pubblicitario', 'Pubblicità: personalizzazione, limitazione della frequenza di visualizzazione e misurazione degli annunci.', 'Stabilita da Google'];
    $cookieRows[] = ['test_cookie', 'Google (doubleclick.net, terza parte)', 'Pubblicitario', 'Pubblicità: verifica se il browser accetta i cookie.', 'Stabilita da Google'];
}

?>
<p class="legal-updated">Ultimo aggiornamento: <time datetime="<?= e($site['legalUpdated']) ?>"><?= e($site['legalUpdated']) ?></time></p>

<p>
  La presente policy spiega come la pagina ufficiale dei link di <strong><?= e($site['name']) ?></strong> (il “Sito”)
  utilizza i cookie e le tecnologie simili e come puoi gestire le tue scelte. Integra la
  <a href="./privacy-policy.php">Privacy Policy</a>, che descrive tutti i trattamenti di dati personali effettuati
  tramite il Sito e i tuoi diritti ai sensi del GDPR.
</p>
<?php if ($controller === []): ?>
<p>
  Il Titolare del trattamento è il gestore di questo Sito (il “Titolare”). Per qualsiasi questione relativa alla
  presente informativa o ai tuoi dati personali puoi contattare il Titolare attraverso i canali di contatto e i profili
  social ufficiali collegati nel Sito.
</p>
<?php else: ?>
<p>Il titolare del trattamento (il “Titolare”) è:</p>
<ul>
  <?php foreach ($controller as $field => $detail): ?>
  <li><strong><?= e($controllerLabels[$field]) ?>:</strong> <?= $detail ?></li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>

<h2>1. Cosa sono i cookie</h2>
<p>
  I cookie sono piccoli file di testo che un sito web memorizza nel browser per riconoscerlo nelle richieste
  successive o ricordare informazioni che lo riguardano. Tecnologie simili, come l’archiviazione locale o di sessione
  (local e session storage), i pixel o gli identificativi del dispositivo, funzionano in modo analogo e sono soggette
  alle stesse regole.
</p>
<p>
  I cookie possono essere <strong>di prima parte</strong>, se installati dal sito che stai visitando, o <strong>di terze
  parti</strong>, se installati da un altro dominio (ad esempio un circuito pubblicitario). Possono inoltre essere
  <strong>di sessione</strong>, cancellati alla chiusura del browser, o <strong>persistenti</strong>, che restano fino
  alla scadenza o finché non li cancelli.
</p>

<h2>2. Cookie tecnici e cookie di profilazione</h2>
<p>
  I <strong>cookie tecnici</strong> sono strettamente necessari al funzionamento di un sito o all’erogazione di un
  servizio esplicitamente richiesto dall’utente. Ai sensi dell’art. 122, comma 1, del Codice Privacy e dell’art. 5,
  par. 3, della Direttiva ePrivacy possono essere utilizzati senza consenso; l’utente ne viene informato con la
  presente policy.
</p>
<p>
  I <strong>cookie di profilazione e pubblicitari</strong> servono a riconoscere il browser nel tempo, creare un
  profilo degli interessi dell’utente, mostrare annunci personalizzati o misurare la pubblicità. Possono essere
  utilizzati solo dopo che l’utente ha espresso un consenso libero, specifico e informato, e il sito deve funzionare
  allo stesso modo anche in caso di rifiuto.
</p>

<h2>3. Cookie utilizzati dal Sito</h2>
<?php if ($cookieRows === []): ?>
<p>
  <strong>Il Sito non installa alcun cookie</strong>: né cookie tecnici né cookie di profilazione. Non utilizza servizi
  pubblicitari o di analisi statistica e per questo non mostra un banner per il consenso.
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
  <?php if ($hasBanner): ?>I cookie pubblicitari di Google vengono installati solo dopo che hai cliccato “Accetta” nel banner dei cookie.<?php else: ?>I cookie pubblicitari di Google vengono installati solo in conformità alle scelte espresse nel messaggio di consenso di Google.<?php endif; ?>
  Google può utilizzare anche altri cookie e identificatori e modificarne nomi e durate: vedi
  <a href="https://policies.google.com/technologies/cookies?hl=it" <?= $external ?>>come Google utilizza i cookie</a> e
  <a href="https://policies.google.com/technologies/partner-sites?hl=it" <?= $external ?>>come Google utilizza le informazioni dei siti che usano i suoi servizi</a>.
</p>
<?php endif; ?>

<h3>Archiviazione di sessione</h3>
<p>
  L’unica tecnologia simile utilizzata dal Sito è un indicatore tecnico temporaneo nell’archiviazione di sessione
  (session storage) del browser (chiave <code>inapp-escape:</code> seguita dall’indirizzo di una pagina). Viene
  impostato solo nella pagina che aiuta i visitatori a uscire dal browser integrato di app come Instagram, Facebook o
  TikTok e registra che il Sito ha già provato ad aprire la pagina nel browser predefinito, così da non riprovare nella
  stessa scheda. Contiene solo l’indirizzo della pagina da aprire, non viene mai inviato al server e viene cancellato
  alla chiusura della scheda. Essendo strettamente necessario, non richiede il consenso.
</p>

<h3>Risorse di terze parti</h3>
<p>
  Per visualizzare le sue pagine, il Sito carica caratteri, stili e script da servizi di terze parti: Google Fonts
  (<code>fonts.googleapis.com</code> e <code>fonts.gstatic.com</code>, gestiti da Google), <code>cdn.tailwindcss.com</code>
  (Tailwind Labs) e <code>cdnjs.cloudflare.com</code> (Cloudflare). Per ricevere questi file, il browser invia a tali
  servizi dati tecnici come il tuo indirizzo IP e lo user agent. Il Sito non controlla il modo in cui questi servizi
  trattano tali dati né l’eventuale uso di cookie o tecnologie simili da parte loro: fai riferimento alle informative
  dei singoli fornitori, come le <a href="https://policies.google.com/privacy?hl=it" <?= $external ?>>norme sulla privacy di Google</a>
  e la <a href="https://www.cloudflare.com/privacypolicy/" <?= $external ?>>privacy policy di Cloudflare</a> (per
  Tailwind Labs, vedi <a href="https://tailwindcss.com" <?= $external ?>>tailwindcss.com</a>).
</p>

<h2>4. Come gestire le tue scelte</h2>
<?php if ($hasBanner): ?>
<h3>Banner dei cookie</h3>
<p>
  Alla prima visita un banner ti permette di accettare o rifiutare i cookie pubblicitari con un solo clic: rifiutare è
  semplice quanto accettare. Finché non scegli, e se rifiuti, non viene installato alcun cookie pubblicitario e AdSense
  non viene caricato.
</p>
<h3>Link “Preferenze cookie”</h3>
<p>
  Puoi modificare la tua scelta in qualsiasi momento tramite il link “Preferenze cookie” in fondo a ogni pagina, che
  riapre il banner. Se revochi un consenso già prestato, la pagina viene ricaricata senza AdSense.
</p>
<?php elseif ($hasAds): ?>
<h3>Messaggio di consenso di Google</h3>
<p>
  Alla prima visita il messaggio di consenso di Google ti permette di accettare o rifiutare i cookie pubblicitari. Puoi
  modificare la tua scelta in qualsiasi momento tramite il link alle impostazioni di privacy e cookie che il messaggio
  lascia sulla pagina.
</p>
<?php endif; ?>
<h3>Impostazioni del browser</h3>
<p>
  Puoi bloccare o cancellare in qualsiasi momento i cookie e gli altri dati dei siti dalle impostazioni del browser,
  compresi quelli dei servizi di terze parti indicati sopra.
  <?php if ($hasBanner): ?>Se blocchi tutti i cookie, il Sito non può ricordare la tua scelta e mostra di nuovo il banner a ogni visita.<?php endif; ?>
  Istruzioni per i browser più diffusi:
</p>
<ul>
  <li><a href="https://support.google.com/chrome/answer/95647?hl=it" <?= $external ?>>Google Chrome</a></li>
  <li><a href="https://support.apple.com/it-it/guide/safari/sfri11471/mac" <?= $external ?>>Apple Safari</a></li>
  <li><a href="https://support.mozilla.org/it/kb/clear-cookies-and-site-data-firefox" <?= $external ?>>Mozilla Firefox</a></li>
  <li><a href="https://support.microsoft.com/it-it/microsoft-edge/delete-cookies-in-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" <?= $external ?>>Microsoft Edge</a></li>
</ul>
<?php if ($hasAds): ?>
<h3>Preferenze pubblicitarie</h3>
<p>
  Puoi gestire gli annunci personalizzati di Google nelle
  <a href="https://adssettings.google.com" <?= $external ?>>impostazioni annunci di Google</a> e la pubblicità basata
  sugli interessi di molti operatori su <a href="https://www.youronlinechoices.eu" <?= $external ?>>www.youronlinechoices.eu</a>.
</p>
<?php endif; ?>

<h2>5. Diritti dell’interessato</h2>
<p>
  Puoi esercitare i diritti previsti dagli artt. 15-22 GDPR (tra cui accesso, cancellazione, opposizione<?= $hasAds ? ' e revoca del consenso' : '' ?>)
  e proporre reclamo al Garante per la protezione dei dati personali, come descritto nella
  <a href="./privacy-policy.php">Privacy Policy</a>. Per contattarci <?= isset($controller['legalEmail']) ? 'scrivi a ' . $controller['legalEmail'] : 'utilizza i canali di contatto collegati nel Sito' ?>.
</p>

<h2>6. Riferimenti normativi</h2>
<ul>
  <li>Regolamento (UE) 2016/679 (Regolamento generale sulla protezione dei dati, GDPR);</li>
  <li>Direttiva 2002/58/CE (Direttiva ePrivacy), come modificata dalla Direttiva 2009/136/CE;</li>
  <li>D.Lgs. 196/2003 (Codice in materia di protezione dei dati personali), come modificato dal D.Lgs. 101/2018, in particolare l’art. 122;</li>
  <li>Garante per la protezione dei dati personali, “Linee guida cookie e altri strumenti di tracciamento” del 10 giugno 2021 (doc. web n. 9677876).</li>
</ul>

<h2>7. Modifiche alla presente policy</h2>
<p>
  La presente policy può essere aggiornata se il Sito inizia a utilizzare cookie o tecnologie simili, o se cambiano
  quelli già utilizzati. La data in alto indica l’ultimo aggiornamento.
</p>
