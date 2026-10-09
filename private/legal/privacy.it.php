<?php

declare(strict_types=1);

/*
 * Privacy Policy, testo italiano. Visualizzato da public/privacy-policy.php,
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

?>
<p class="legal-updated">Ultimo aggiornamento: <time datetime="<?= e($site['legalUpdated']) ?>"><?= e($site['legalUpdated']) ?></time></p>

<p>
  La presente informativa descrive come vengono trattati i dati personali di chi visita la pagina ufficiale dei link di
  <strong><?= e($site['name']) ?></strong> (il “Sito”). È resa ai sensi dell’art. 13 del Regolamento (UE) 2016/679
  (Regolamento generale sulla protezione dei dati, “GDPR”) e del D.Lgs. 196/2003 (Codice in materia di protezione dei
  dati personali, “Codice Privacy”), come modificato dal D.Lgs. 101/2018.
</p>

<h2>1. Titolare del trattamento</h2>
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
<p>
  Il Titolare non ha nominato un Responsabile della protezione dei dati (DPO), in quanto non obbligatorio per i
  trattamenti descritti nella presente informativa (art. 37 GDPR).
</p>

<h2>2. Che cos’è questo Sito</h2>
<p>
  Il Sito è una singola pagina che raccoglie i link ufficiali e i profili social di <?= e($site['name']) ?>. Non prevede
  registrazione, account utente, moduli di contatto, commenti, newsletter o acquisti online e non chiede mai di
  inserire dati personali.
</p>
<p>
  Quando clicchi un link lasci il Sito e raggiungi una piattaforma di terzi (ad esempio Instagram, Telegram, X o
  OnlyFans): da quel momento i tuoi dati sono trattati da tale piattaforma secondo la sua informativa (vedi punto 5).
</p>

<h2>3. Dati trattati</h2>

<h3>3.1 Dati di navigazione</h3>
<p>
  Come avviene per qualsiasi sito web, il server che ospita il Sito registra automaticamente alcune informazioni
  tecniche a ogni richiesta di una pagina o di un file. Questi log del server sono conservati dal fornitore di hosting e
  comprendono:
</p>
<ul>
  <li>l’indirizzo IP del dispositivo utilizzato;</li>
  <li>il tipo e la versione del browser e il sistema operativo (“user agent”);</li>
  <li>la data e l’ora della richiesta;</li>
  <li>la pagina o il file richiesto e la risposta del server (codice di stato, quantità di dati trasmessi);</li>
  <li>l’indirizzo della pagina di provenienza (referrer), se inviato dal browser.</li>
</ul>
<p>
  Questi dati sono utilizzati esclusivamente per mostrare le pagine, garantire la sicurezza del Sito (ad esempio per
  individuare abusi e attacchi) e risolvere problemi tecnici. Non sono utilizzati per identificarti né per creare
  profili.
</p>
<p>
  Il Sito legge inoltre lo user agent del browser per riconoscere i browser integrati di Instagram, Facebook,
  Messenger, Threads e TikTok, così da aprire la pagina nel tuo browser predefinito o spiegarti come farlo. Il controllo
  avviene in tempo reale e il risultato non viene registrato.
</p>

<h3>3.2 Cookie</h3>
<?php if ($hasBanner): ?>
<p>Il Sito installa un solo cookie tecnico di prima parte, strettamente necessario a ricordare la scelta espressa nel banner dei cookie:</p>
<ul>
  <li><code>cookie_consent</code>: memorizza per 12 mesi la tua scelta sui cookie pubblicitari (accettati o rifiutati).</li>
</ul>
<p>Questo cookie non è utilizzato per finalità di profilazione e non richiede il tuo consenso.</p>
<?php else: ?>
<p><strong>Il Sito non installa alcun cookie</strong>, né tecnico né di profilazione.</p>
<?php endif; ?>
<p>
  Nella pagina che ti aiuta a uscire dal browser integrato di un’app, il Sito conserva un indicatore tecnico temporaneo
  nell’archiviazione di sessione (session storage) del browser, così da provare ad aprire il browser predefinito una
  sola volta per scheda. L’indicatore contiene solo l’indirizzo della pagina da aprire, non viene mai inviato al server
  e viene cancellato alla chiusura della scheda. I dettagli sono riportati nella
  <a href="./cookie-policy.php">Policy GDPR e Cookie</a>.
</p>

<?php if ($hasAds): ?>
<h3>3.3 Dati pubblicitari (Google AdSense)</h3>
<?php if ($hasBanner): ?>
<p>
  Il Sito può mostrare annunci pubblicitari forniti da Google AdSense. Il codice di AdSense è <strong>bloccato per
  impostazione predefinita</strong> e viene caricato solo dopo che hai cliccato “Accetta” nel banner dei cookie. Se
  accetti, Google può utilizzare cookie e identificatori simili (ad esempio <code>__gads</code>, <code>__gpi</code> e,
  sul dominio doubleclick.net, <code>IDE</code>), insieme al tuo indirizzo IP e a informazioni sul dispositivo e sul
  browser, per mostrare gli annunci, personalizzarli, limitare il numero di volte in cui li vedi e misurarne
  l’efficacia. Se rifiuti o ignori il banner, AdSense non viene caricato.
</p>
<?php else: ?>
<p>
  Il Sito mostra annunci pubblicitari forniti da Google AdSense. Il consenso ai cookie pubblicitari viene richiesto e
  gestito tramite il messaggio di consenso di Google (una piattaforma di gestione del consenso certificata da Google)
  mostrato alla prima visita; Google utilizza cookie e identificatori simili (ad esempio <code>__gads</code>,
  <code>__gpi</code> e <code>IDE</code>), insieme al tuo indirizzo IP e a informazioni sul dispositivo, solo in
  conformità alle scelte che esprimi in quel messaggio.
</p>
<?php endif; ?>
<?php endif; ?>

<h2>4. Finalità e base giuridica del trattamento</h2>
<ul>
  <li>
    <strong>Funzionamento e sicurezza del Sito</strong> (log del server, riconoscimento dei browser integrati nelle
    app): legittimo interesse del Titolare a offrire un sito funzionante e sicuro (art. 6, par. 1, lett. f) GDPR).
    L’indicatore nell’archiviazione di sessione descritto al punto 3.2 è strettamente necessario a questa finalità ed è
    quindi esente dal consenso ai sensi dell’art. 122, comma 1, del Codice Privacy.
  </li>
  <?php if ($hasBanner): ?>
  <li>
    <strong>Memorizzazione della tua scelta sui cookie</strong> (cookie tecnico <code>cookie_consent</code>): i cookie
    tecnici sono esenti dal consenso ai sensi dell’art. 122, comma 1, del Codice Privacy; il relativo trattamento si
    fonda sul legittimo interesse del Titolare a rispettare la scelta da te espressa (art. 6, par. 1, lett. f) GDPR).
  </li>
  <?php endif; ?>
  <?php if ($hasAds): ?>
  <li>
    <strong>Visualizzazione e misurazione della pubblicità</strong> (Google AdSense): il tuo consenso (art. 6, par. 1,
    lett. a) GDPR e art. 122 del Codice Privacy), revocabile in qualsiasi momento.
  </li>
  <?php endif; ?>
</ul>
<p>
  I dati di navigazione sono necessari per visualizzare il Sito e non possono quindi essere rifiutati durante il suo
  utilizzo.
  <?php if ($hasAds): ?>Il consenso ai cookie pubblicitari è facoltativo: se lo neghi puoi utilizzare il Sito esattamente allo stesso modo.<?php endif; ?>
</p>

<h2>5. Destinatari dei dati</h2>
<p>I dati sono trattati dal Titolare e, per le finalità sopra indicate, dai seguenti fornitori:</p>
<ul>
  <li>
    <strong>Fornitore di hosting</strong>: <?= e($site['hostingProvider']) ?>, che ospita il Sito e conserva i log del
    server in qualità di responsabile del trattamento per conto del Titolare (art. 28 GDPR).
  </li>
  <li>
    <strong>Google Fonts</strong>: Google Ireland Limited e Google LLC. Il carattere Poppins viene caricato da
    <code>fonts.googleapis.com</code> e <code>fonts.gstatic.com</code>: per fornirlo, il browser invia a Google il tuo
    indirizzo IP e lo user agent.
  </li>
  <li>
    <strong>Reti di distribuzione dei contenuti (CDN)</strong>: Tailwind Labs Inc. (<code>cdn.tailwindcss.com</code>),
    che fornisce gli stili della pagina, e Cloudflare, Inc. (<code>cdnjs.cloudflare.com</code>), che fornisce una
    libreria di animazioni su alcune pagine. Per distribuire questi file ricevono il tuo indirizzo IP e i dati tecnici
    della richiesta.
  </li>
  <?php if ($hasAds): ?>
  <li>
    <strong>Google AdSense</strong>: Google Ireland Limited (Gordon House, Barrow Street, Dublino 4, Irlanda) e Google
    LLC, solo se i cookie pubblicitari sono accettati. Google agisce come titolare autonomo del trattamento: vedi
    <a href="https://policies.google.com/technologies/partner-sites?hl=it" <?= $external ?>>come Google utilizza le informazioni dei siti che usano i suoi servizi</a>
    e le <a href="https://policies.google.com/privacy?hl=it" <?= $external ?>>norme sulla privacy di Google</a>.
  </li>
  <?php endif; ?>
  <li>
    <strong>Piattaforme collegate</strong>: i servizi che raggiungi tramite i link (come Instagram, Telegram, X e
    OnlyFans) sono titolari autonomi del trattamento. Il Sito non trasmette loro dati personali; quanto raccolgono
    durante la tua visita è disciplinato dalle rispettive informative.
  </li>
</ul>
<p>I dati non sono venduti né diffusi. Possono essere comunicati alle autorità pubbliche solo nei casi previsti dalla legge.</p>

<h2>6. Trasferimento dei dati fuori dallo Spazio economico europeo</h2>
<p>
  Alcuni dei fornitori indicati (Google, Tailwind Labs e Cloudflare) hanno sede negli Stati Uniti o possono trattare i
  dati in tale Paese. Questi trasferimenti si basano sulla decisione di adeguatezza della Commissione europea del
  10 luglio 2023 per le società certificate nell’ambito dell’EU-US Data Privacy Framework e/o sulle Clausole
  contrattuali standard adottate dalla Commissione europea (artt. 45 e 46 GDPR).
</p>

<h2>7. Periodo di conservazione</h2>
<ul>
  <li>
    <strong>Log del server</strong>: per il tempo strettamente necessario a garantire la sicurezza e il funzionamento
    del Sito, secondo la politica di conservazione del fornitore di hosting, al termine del quale vengono cancellati o
    resi anonimi. Possono essere conservati più a lungo solo se necessari per accertare attacchi o reati ai danni del
    Sito.
  </li>
  <li><strong>Indicatore nell’archiviazione di sessione</strong>: fino alla chiusura della scheda del browser.</li>
  <?php if ($hasBanner): ?>
  <li><code>cookie_consent</code>: 12 mesi.</li>
  <?php endif; ?>
  <?php if ($hasAds): ?>
  <li><strong>Cookie pubblicitari di Google</strong>: per i periodi stabiliti da Google, indicati nella Policy GDPR e Cookie.</li>
  <?php endif; ?>
</ul>

<h2>8. Diritti dell’interessato</h2>
<p>Ai sensi degli artt. 15-22 GDPR hai il diritto di:</p>
<ul>
  <li>accedere ai tuoi dati personali e riceverne copia (art. 15);</li>
  <li>ottenere la rettifica dei dati inesatti (art. 16);</li>
  <li>ottenere la cancellazione dei dati (art. 17);</li>
  <li>ottenere la limitazione del trattamento (art. 18);</li>
  <li>ricevere i dati in un formato strutturato, di uso comune e leggibile da dispositivo automatico e trasmetterli a un altro titolare (art. 20);</li>
  <li>opporti in qualsiasi momento al trattamento basato sul legittimo interesse del Titolare (art. 21);</li>
  <?php if ($hasAds): ?>
  <li>
    revocare in qualsiasi momento il consenso ai cookie pubblicitari, senza pregiudicare la liceità del trattamento
    effettuato prima della revoca (art. 7, par. 3):
    <?php if ($hasBanner): ?>utilizza il link “Preferenze cookie” presente in fondo a ogni pagina;<?php else: ?>utilizza il link alle impostazioni di privacy e cookie mostrato dal messaggio di consenso di Google;<?php endif; ?>
  </li>
  <?php endif; ?>
  <li>
    proporre reclamo a un’autorità di controllo: in Italia il Garante per la protezione dei dati personali
    (<a href="https://www.garanteprivacy.it" <?= $external ?>>www.garanteprivacy.it</a>), oppure l’autorità dello Stato
    dell’Unione europea in cui risiedi o lavori.
  </li>
</ul>
<p>
  Per esercitare i tuoi diritti <?= isset($controller['legalEmail']) ? 'scrivi a ' . $controller['legalEmail'] : 'contatta il Titolare attraverso i canali di contatto collegati nel Sito' ?>. Risponderemo senza ingiustificato
  ritardo e comunque entro un mese, prorogabile di due mesi in caso di richieste complesse (art. 12, par. 3, GDPR).
  Poiché il Sito non raccoglie dati che ti identificano direttamente, potremmo chiederti informazioni aggiuntive per
  individuare i dati che ti riguardano (art. 11 GDPR).
</p>

<h2>9. Minori</h2>
<p>
  Il Sito non è destinato ai minori.
  <?php if ($site['adultContent']): ?>Alcuni contenuti raggiungibili tramite i link, in particolare sulle piattaforme in abbonamento, sono riservati agli adulti maggiorenni (18+) e l’accesso è soggetto alle verifiche dell’età e ai termini di tali piattaforme.<?php endif; ?>
  Non raccogliamo consapevolmente dati personali di minori di 18 anni. Se ritieni che un minore ci abbia fornito dati
  personali, contattaci e provvederemo a cancellarli.
</p>

<h2>10. Processi decisionali automatizzati</h2>
<p>
  Il Sito non adotta decisioni basate unicamente su trattamenti automatizzati, compresa la profilazione, che producano
  effetti giuridici che ti riguardano o che incidano in modo analogo significativamente sulla tua persona (art. 22
  GDPR).
  <?php if ($hasAds): ?>Se acconsenti ai cookie pubblicitari, Google può utilizzarli per personalizzare gli annunci che vedi; puoi gestire la personalizzazione degli annunci nelle <a href="https://adssettings.google.com" <?= $external ?>>impostazioni annunci di Google</a>.<?php endif; ?>
</p>

<h2>11. Modifiche alla presente informativa</h2>
<p>
  Il Titolare può aggiornare la presente informativa in caso di modifiche al Sito o alla normativa applicabile. La
  versione in vigore è sempre pubblicata su questa pagina e la data in alto indica l’ultimo aggiornamento.
</p>
