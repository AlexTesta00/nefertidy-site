# SEO e cambiamenti applicati per Nefertidy

## Modifiche principali
- Sito convertito interamente in italiano.
- Profilo aggiornato a **Nefertidy** con ruolo **Modella**.
- Rimossi accesso protetto da sessione, redirect obbligatorio e blocchi `noindex` dalle pagine pubbliche.
- Aggiunti metadata SEO su `index.php` e `profile.php`:
  - title
  - meta description
  - canonical
  - Open Graph
  - Twitter Card
  - JSON-LD
- Primo link tradotto in **Contenuti esclusivi**.
- Primo link instradato tramite `open-browser.php?target=exclusive`.
- Aggiunto rilevamento browser in-app per Instagram, Facebook, Threads, Messenger e TikTok.
- Pagina **Apri nel browser** in italiano.
- Modale 18+ mantenuto in italiano.
- Background sostituito con l’immagine azzurra generata.
- Aggiunti `sitemap.php`, `.htaccess` e `robots.txt` valido.
- Aggiunte immagini ottimizzate `og-image.jpeg`, `background-1600.jpg` e `profile-320.jpg`.
- Rimossa la cartella `.git` dallo zip finale.

## Comportamento del primo link
- Se l’utente clicca **Contenuti esclusivi** da Instagram/Facebook/Threads/Messenger/TikTok, vede la pagina che invita ad aprire il link nel browser esterno.
- Se la pagina viene aperta da Safari o Chrome, il sito reindirizza direttamente al link finale.

## File modificati
- `public/index.php`
- `public/profile.php`
- `public/open-browser.php`
- `public/enter.php`
- `public/script/script.js`
- `public/style/style.css`
- `public/robots.txt`
- `public/.htaccess`
- `public/sitemap.php`
- `private/settings.json`
- `public/assets/images/background.jpeg`
- `public/assets/images/background.jpg`
- `public/assets/images/background-1600.jpg`
- `public/assets/images/og-image.jpeg`
- `public/assets/images/profile-320.jpg`

## Test dopo il deploy
1. Apri `https://TUO-DOMINIO/profile.php` e verifica che sia accessibile senza login.
2. Apri `https://TUO-DOMINIO/sitemap.xml` e verifica che mostri XML.
3. Modifica `public/robots.txt` sostituendo la riga commentata della sitemap con il dominio reale.
4. Testa il link **Contenuti esclusivi** da Instagram/TikTok/Facebook.
5. Testa lo stesso link da Safari/Chrome e verifica il redirect diretto.
6. Esegui Google PageSpeed su `/` e `/profile.php`.

## 2026-10-09: uscita dai browser in-app, pagine legali e footer

### Riepilogo
- **Bootstrap condiviso**: le funzioni che ogni pagina duplicava (`e()`, `baseUrl()`, `loadLinks()`) ora si trovano in `private/bootstrap.php`, insieme alle nuove funzioni elencate sotto. Ogni pagina inizia con `require_once __DIR__ . '/../private/bootstrap.php';`.
- **Uscita dai browser in-app su tutto il sito**: chi apre `/` o `/profile.php` dal browser interno di Instagram, Facebook, Messenger, Threads o TikTok viene portato su `open-browser.php`, che passa subito la pagina al vero browser del telefono quando l’app lo consente. Le istruzioni “Apri nel browser” compaiono solo se l’app lo impedisce.
- **Link esclusivi** gestiti con il flag `isExclusive` in `private/settings.json` e `open-browser.php?target=N` (come sul sito di Dragospinato). Il vecchio `?target=exclusive` funziona ancora e indica il primo link.
- **Footer e pagine legali**: ogni pagina ha un footer (© anno + nome) con i link alle nuove `privacy-policy.php` (Privacy Policy) e `cookie-policy.php` (Policy GDPR e Cookie). Entrambe sono nella sitemap con priorità 0.3.
- **Nessun cookie**: il sito non installa alcun cookie (né tecnico né di profilazione) e non usa servizi pubblicitari o di statistica, quindi il banner per il consenso non serve. La Cookie Policy lo dichiara esplicitamente.

### File nuovi e modificati
| File | A cosa serve |
|---|---|
| `private/bootstrap.php` | funzioni condivise: escape, URL (`baseUrl()`, `appBasePath()`, `pageUrl()`), impostazioni (`loadSite()`), traduzioni (`t()`), link (`loadLinks()`), riconoscimento dei browser in-app (`detectInAppBrowser()`, `detectMobileOs()`, `inAppGuard()`) |
| `private/site.php` | impostazioni del sito: nome, lingua, titolare del trattamento, AdSense. **È l’unico file privato condiviso che cambia da sito a sito** |
| `private/strings.php` | testi dell’interfaccia in italiano e inglese (footer, pagina in-app, pagine legali, banner cookie) |
| `private/footer.php` | footer |
| `private/consent.php` | banner cookie / caricamento di AdSense; non produce nulla finché `adsenseClient` è `null` |
| `private/legal/privacy.it.php`, `cookies.it.php`, `privacy.en.php`, `cookies.en.php` | testi legali; le pagine usano la lingua impostata in `site.php` (`it`) |
| `public/open-browser.php` | pagina “Apri nel browser” riscritta (modalità pagina e modalità link) |
| `public/privacy-policy.php`, `public/cookie-policy.php` | pagine legali (stessa intestazione e stessa card della home) |
| `public/index.php`, `public/profile.php` | bootstrap + controllo browser in-app e footer; in `profile.php` lo spazio vuoto finale è sostituito dal footer |
| `public/sitemap.php` | elenca anche le due pagine legali |
| `public/style/style.css` | stili dei testi legali (e della tabella dei cookie, quando presente) |
| `private/settings.json` | `isExclusive` su ogni link (solo “Contenuti esclusivi” è `true`) |

Tutti i file sopra, tranne `private/site.php`, `private/settings.json`, `public/index.php` e `public/profile.php`, sono identici byte per byte sui siti di Giselle, Dragospinato e Nefertidy.

### Come funziona l’uscita dai browser in-app
1. `index.php` e `profile.php` chiamano `inAppGuard()`. Se lo user agent è quello di Instagram, Facebook, Messenger, Threads o TikTok, il visitatore viene reindirizzato (302) su `open-browser.php?page=index` o `?page=profile`. I motori di ricerca e i bot delle anteprime dei link (Googlebot, facebookexternalhit, Bytespider, Twitterbot…) non vengono mai reindirizzati.
2. Un piccolo script all’inizio di `open-browser.php` (prima del caricamento di stili e caratteri) prova subito ad aprire la pagina nel browser esterno, mentre la pagina resta bianca:

| Piattaforma / app | Tecnica |
|---|---|
| Android: Instagram, Facebook, Messenger, Threads, TikTok | `intent://…#Intent;scheme=https;action=android.intent.action.VIEW;end` senza package, così Android apre il browser predefinito. Segnalato come funzionante in Facebook, Instagram, Messenger e Threads; su TikTok non è affidabile. |
| iOS: Instagram | `instagram://extbrowser/?url=…` |
| iOS: Threads | `barcelona://extbrowser/?url=…` |
| iOS: Facebook, Messenger | `window.open()` di `x-safari-https://…`, poi `location.replace()`; più il pulsante “Apri in Chrome” (`googlechromes://…`) |
| iOS: TikTok | **non esiste un’uscita automatica** |

3. Se l’app lo consente, il visitatore arriva in Safari o Chrome senza vedere la pagina intermedia. Se l’app lo blocca, la pagina compare dopo circa 1,2 secondi (o appena il visitatore torna nell’app) con il pulsante “Apri in Safari / Apri nel browser”, “Copia link” (con il link in chiaro subito sotto) e i passaggi manuali numerati (menu ⋯ → “Apri in Safari / Chrome / nel browser”). Su TikTok per iOS la pagina viene mostrata subito.
4. Il tentativo automatico avviene una sola volta per scheda del browser: un indicatore temporaneo nell’archiviazione di sessione (`inapp-escape:…`, non è un cookie, viene cancellato alla chiusura della scheda) lo ricorda, quindi ricaricando la pagina questa compare subito. I browser basati su Chrome interrompono il caricamento della pagina appena parte il tentativo: in quel caso la pagina si ricarica da sola una volta con `&shown=1`, che non fa mai un nuovo tentativo.
5. I link esclusivi (`open-browser.php?target=N`) funzionano come prima: fuori da un browser in-app portano direttamente alla destinazione; dentro un browser in-app mostrano la stessa pagina per il link esterno, con il link “Continua manualmente”.

Non è più possibile continuare la navigazione dentro il browser in-app: il sito si può vedere solo dopo averlo aperto nel browser vero.

**Limiti**
- **Instagram su iOS** mostra sempre una propria richiesta di conferma per aprire la pagina fuori dall’app: il visitatore deve toccare *Apri*.
- **Facebook e Messenger su iOS** passano il link a Safari solo quando il visitatore tocca un pulsante: il tentativo automatico di solito viene bloccato e il visitatore tocca “Apri in Safari”.
- **TikTok su iOS** non ha un’uscita automatica: solo i passaggi manuali e “Copia link”. Su Android TikTok può ignorare il tentativo.
- Queste tecniche sfruttano comportamenti non documentati delle singole app e possono smettere di funzionare dopo un aggiornamento; i passaggi manuali restano sempre disponibili. Riferimento: https://github.com/shalanah/inapp-debugger

### Google AdSense (non usato su questo sito)
In `private/site.php` c’è `'adsenseClient' => null`, quindi non viene caricato alcun codice AdSense e non c’è il banner cookie. Per attivare AdSense in futuro, inserisci lì l’ID publisher e scegli come raccogliere il consenso:
- `'consentBanner' => true`: il banner del sito (Rifiuta / Accetta) blocca AdSense finché il visitatore non accetta, e nel footer compare il link “Preferenze cookie”;
- `'consentBanner' => false`: AdSense viene caricato direttamente e il consenso è raccolto dalla CMP certificata di Google (AdSense → *Privacy e messaggi*). Google richiede una CMP certificata per mostrare annunci ai visitatori di SEE, Regno Unito e Svizzera.

I testi legali si adattano automaticamente a queste impostazioni.

### Prima della pubblicazione
1. Nella Privacy Policy e nella Policy GDPR e Cookie il titolare del trattamento è descritto in modo generico (“il gestore di questo Sito”, contattabile attraverso i canali di contatto e i profili social ufficiali collegati nel Sito): non vengono mostrati nome, indirizzo o email. È una scelta voluta del titolare. L’art. 13 GDPR prevede normalmente l’indicazione dell’identità e dei dati di contatto del titolare, quindi valuta di inserire almeno un’email di contatto.
2. I campi `legalName`, `legalAddress` e `legalEmail` in `private/site.php` sono facoltativi e vuoti. Puoi compilarli in qualsiasi momento: le pagine legali mostreranno allora quei dati (e useranno l’email nelle frasi su esercizio dei diritti e contatti) al posto della formulazione generica.
3. Fai verificare i testi in `private/legal/` da un professionista legale: sono modelli scritti per questo tipo di sito, non una consulenza legale.
4. Aggiorna `legalUpdated` in `private/site.php` ogni volta che cambiano i testi legali.

### Test in locale (XAMPP)
La cartella `C:\xampp\htdocs\_preview` (uno strumento locale, non fa parte del repository) simula lo User-Agent ricevuto da PHP:

| URL | Simula |
|---|---|
| http://localhost/nefertidy/public/ | browser normale |
| http://localhost/_preview/ig-ios/nefertidy/ | Instagram su iPhone |
| http://localhost/_preview/ig-android/nefertidy/ | Instagram su Android |
| http://localhost/_preview/fb-android/nefertidy/ | Facebook su Android |
| http://localhost/_preview/tiktok-ios/nefertidy/ | TikTok su iPhone |

Aggiungi agli URL `profile.php`, `open-browser.php?target=0`, `privacy-policy.php`, `cookie-policy.php` o `sitemap.xml`. Un browser desktop ignora il tentativo automatico: la pagina resta bianca per circa 1,2 secondi, si ricarica da sola una volta (l’indirizzo termina con `&shown=1`) e poi mostra le istruzioni. Ricaricando la stessa scheda compaiono subito.

Dopo il deploy, prova anche dalle app vere: apri il link del sito da un profilo o un messaggio di Instagram, Facebook e TikTok, sia su iPhone sia su Android.
