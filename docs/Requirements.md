# Requisiti - Manager Live Web App

## REQ-F00 - Inizializzazione partita

**Descrizione:** Avvio dello schermo principale su cui si visualizzano i giocatori registrati e il codice della partita.

**Informazioni di visualizzazione:**

- All'apertura del path "/lobby" verrà creato un codice numerico univoco. Dovrà esere inserito dai giocatori per accedere alla parita.
- Quando un giocatore si registra, il suo nickname verrà visualizzato nella pagina
  - l'aggioramento sarà in tempo reale, non appena un nuovo giocatore si registrerà
- Sarà presente un bottone per dare il via alla partita
  - una volta cliccato si avvia la richiesa POST "/lobby/start":
    - i giocatori verranno reindirizzati alla dashboard (path "/dashboard") tramite JS.
    - lo schermo verrà reindirizzato verso la pagina principale del gioco tramite richiesta HTTP
- i giocatori non possono raggiungere il path "/dashboard" direttamente

## REQ-F01 - Lobby giocatori

**Descrizione:** Una volta entrati i giocatori vengono reindirizzati in questa pagina "/playerLobby". In questa pagina i giocatori non potranno fare nessuna azione.

**Informazioni di visualizzazione:**

- In questa pagina i giocatori vedranno il proprio nome e il capitale ricevuto.

## REQ-F02 - Inizializzazione giocatore

All'avvio il sito deve mostrare un form per la registrazione del giocatore facendo inserire il nome e il codice della partita. Alla conferma viene registrato il giocatore. Il capitale di ogni giocatore è €1.250.000, le azioni, le società e i NOVA posseduti sono 0.

## REQ-F03 - Dashboard giocatore

- **Descrizione:** Dopo la registrazione si arriva in una dashboard che permetta al giocatore di navigare tra le varie sezioni.

- **Informazioni minime visualizzate:**
  - *Mercato*: per vedere le azioni della migliore azienda del momento (valore azioni maggiore).
  - *Portafoglio*: dove vede il totale delle proprie azioni e il capitale rimasto.
  - *Holding*: sezione in cui si può vedere lo stato delle holding (azioni, capitale).
  - *Notizie*: le ultime notizie dell'andamento del mercato (quotazioni e cambi di proprietà).
  - *Classifica*: posizione attuale giocatore.

## REF-F04

- **Descrizione:** Cliccando su ogni card si aprirà la relativa pagina con le informazioni dettagliate.

- **Informazioni di visualizzazione**:
  - *Portafoglio*: il giocatore potrà vedere il capitale rimasto, le ultime cinque operazioni, le azioni possedute di ciascuna azienda con il prezzo e la growth percentage di ciascuna, e le società possedute.
  - *Mercato*: il giocatore potrà vedere l'andamento del mercato con la lista delle aziende e alcuni parametri di ciascuna (nome, ticker, prezzo azioni con percentuale di crescita e numero di azioni disponibili), cliccando in ogni azienda si aprirà la pagina relativa.
  - *Holding*: se non ha olding attive la card si sposta all'ultimo e non reindirizza. Se ha holding attive potrà visualizzare il nome delle holding che possiede altrimenti visualizza "You are not partner in any holding".
  - *Notizie*: si potranno visualizzare le notizie e gli eventi avvenuti durante il gioco.
  - *Classifica*: si potrà visualizzare l'intera classifica con tutti i giocatori. I campi saranno: il capitale, il totale delle azioni possedute e il totale delle società possedute.

## REQ-F05 - Notifiche di mercato

**Descrizione:** Nella sezione "News" ogni giocatore potrà vedere anche le notifiche.

**Informazioni di visualizzazione:**

Queste notifiche avranno l'etichetta "Notifica". Queste saranno le uniche news cliccabili. Se cliccate si aprirà un pop-up con tutte le informazioni.

- In caso di partner di holding: conferma acquisto/vendita azioni
- In caso di richiesta acquisto: i giocatori possono chiedere ad un altro di acquistare le proprie azioni.
  - la notifica arriverà solo al giocatore interessato, quello selezionato da chi invia la richiesta.
  - gli altri giocatori non potranno vedere la notifica di richiesta di acuqisto indirizzata ad un altro giocatore
  - il giocatore che apre la notifica dovrà accettare o rifiutare la richiesta.
- In caso di proposta di vendita: i giocatori potranno visualizzare le informazioni e procedere con l'acquisto.
  - queste notifiche arriveranno a tutti i giocatori
  - i giocatori interessati per rispondere direttamente dovranno effettuare una richiesta di acquisto.
  - i giocatori si accorderanno in live (non tramite il sito) per il prezzo, per poi registrare l'acquisto sul sito.
  - L'acquirente dovrà inviare la richiesta di acuqisto tramite la sezione dedicata.

**Struttura oggetto JSON details:**

- 'company_id': integer (nullable)
- 'quantity': integer (nullable)
- 'price': decimal/float (nullable)
- 'sender_id': integer (nullable)
- 'receiver_id': integer (nullable)

## REQ-F06 - Meccanismo di compravendita azioni

**Descrizione:** Nella dashboard ci sarà una card per la compravendita delle azioni. Cliccando sulla card si aprirà la pagina per effettuare la compravendita.

**Informazioni di visualizzazione:**

La pagina sarà singola per vendita e acquisto:

- si switcha tra vendite e acquisti.
- se il giocatore è partner di holding: si potra selezionare se fare l'acquisto come holding o come giocatore.
  - in caso di selezione holding, se socio di maggioranza (percentuale proprietà maggiore): l'operazione si completerà senza problemi
  - in caso di socio con percentuale minore: non potrà effettuare l'operazione.
  - in caso di percentuale tra i soci pari: l'operazione si potrà completare direttamente.

Queste impostazioni saranno valide sia per le vendite sia per gli acquisti.

## REQ-F07 - Acquisto azioni

**Descrizione:** Nella sezione per gli acquisti si potranno acquistare direttamente azioni dal sistema, oppure effettuare richieste verso altri giocatori.

**Informazioni di visualizzazione:**

- Si potranno selezionare sia le aziende con azioni disponibili sia i giocatori sia le holding.
  - Per i giocatori soci di una o più holding, sarà possibile selezionare se l'acquisto sarà fatto da una delle holding (selezionando la holding) oppure come giocatore.
  - *Acquisto azioni dai giocatori* - per completare l'acquisto serve la conferma del venditore: al click del bottone non viene completato l'acquisto ma viene inviata una notifica al giocatore selezionato contenente le informazioni di acquisto.
  - *Acquisto azioni dal sistema*: al cliclk del bottone l'acquisto verrà completato in automatico.
  - *Acquisto azioni da holding*: al click del bottone verrà inviata una richiesta a tutti i soci della holding selezionata.
    - *conferma o rifiuto in caso di soci paritari*: entrambi potranno rispondere alla richiesta.
    - *conderma o rifiuto in caso di socio minoritario*: potrà visualizzare la richiesta ma non rispondere direttamente.
    - *conferma o rifiuto in caso di socio maggioritario*: potrà rispondere direttamente alla richiesta.
- Prima della conferma sarà necessario validare due valori:
  - se il numero di azioni da acquistare è minore o uguale al numero di azioni disponibili sul sistema o di proprietà del giocatore selezionato
  - se il costo totale per l'acquisto è minore o uguale al capitale disponibile del giocatore che effettua l'acquisto.

## REQ-F08 - Vendita azioni

**Descrizione:** Nella sezione vendite si potranno vendere direttamente le azioni solo al sistema. Si potrà fare un annuncio (inserito nella sezione news) dove si mettono in vendita le proprie azioni.

**Informazioni di visualizzazione:**

- Si potranno selezionare solo le aziende di cui si hanno delle azioni.
  - per i soci di una o più holding, sarà possibile selezionare se la vendita verrà fatta da una delle holding (selezionando la holding) oppure come giocatore.
  - *Vendita come di holding in caso di soci paritari*: tutti i soci potranno mettere in vendita le azioni
  - *Vendita come holding in caso di socio minoritario*: non potrà vendere azioni.
  - *Vendita come holding in caso di socio maggioritario*: potrà vendere liberamente le azioni.
- Si potranno mettere in vendita le proprie azioni (vale sia per giocatori sia per holding):
  - sarà possbile indicare la vendita verso i giocatori, in questo caso, dopo aver inserito i dati di vendita, verrà inviato ai giocatori, nella sezione news, una notifica con la proposta di vendita.
- Il numero di azioni da vendere deve essere minore o uguale al numero di azioni possedute.
- Se le azioni vengono vendute al sistema il prezzo è bloccato con quello attuale.
- Se le azioni vengono vendute ad un giocatore il prezzo si può stabilire liberamente.

## REQ-F09 - Formazione delle holding

**Descrizione:** Nella sezione "New Holding" sarà possibile fondare nuove holding con i giocatori.

**Informazioni di visualizzazione:**

- Non si potranno fare holding con il sistema come socio.
- Ogni giocatore dovrà definire una quota (parte del proprio capitale) per fare parte della holding.
  - il rapporto tra il capitale definisce la percentuale di proprietà.
    - socio A €10.000, socio B €10.000, socio C €10.000: soci al 33,3% ciascuno.
    - socio A €10.000, socio B €7.500, socio C €2.500: socio A ha il 50%, socio B il 37,5%, socio C il 12,5%.
  - ciascun giocatore può investire una cifra minore o uguale al capitale attuale.
- La holding deve avere almeno due soci, al massimo 4.
- Solo i soci di maggioranza e i soci parietari potranno agire direttamente con la holding.
  - i soci di minoranza non possono agire con il capitale della holding.
- Un giocatore può essere partner di più holding.
  - giocatori soci in una holding non possono crearne una identica
  - due holding possono avere un solo socio in comune
    - holding A 4 soci; holding B 2 soci. A e B possono avere un solo socio in comune.
- Le holding possono agire nel mercato come giocatori
  - comprare e vendere azioni, diventare proprietari di aziende, essere soci di altre holding.
- Quando un giocatore compila il form per la holding, non viene formata subito
  - viene inviata una richiesta di partnership ai giocatori indicati come soci
  - se tutti accettano viene formata la holding.
  - se non tutti accettano la holding non si forma.
- I giocatori si confrontano in live, poi uno compila il form e invia la notifica; gli altri confermano

## REQ-F10 - Accettazione e rifiuti notifiche

**Descrizione:** I giocatori devono poter rifiutare o accettare le proposte ricevute nelle notifiche.

**Informazioni di visualizzazione:**

- Nelle "BUY_REQUEST" e "HOLDING_PARTNERSHIP" ci saranno due bottoni: 'Accetta', 'Rifiuta'.
  - In caso di click su 'Accetta' la proposta ricevuta viene confermata e si creerà la riga nella tabella corrispondente:
    - in caso di transazione ("BUY_REQUEST") si creerà l'istanza nella tabella 'transactions'
    - in caso di formazione di holding ("HOLDING_PARTNERSHIP"), alla risposta affermativa di tutti i partner si creeranno le righe nella tabella 'holdings' e 'holding_members'
    - la notifica cambia l'attributo 'status' in "ACCEPTED"
  - per la creazione usa il riferimento 'notification_id', seleziona i dati dalla riga corrispondente per completare la riga di transactions
  - in caso di rifiuto non verrà formato nulla
    - la notifica cambia l'attributo 'status' in "REJECTED"
  - Per l'accettazione si procederà con il path POST /news/accept
  - Per il rifiuto si procedere con il path POST /news/deny
  - Verrà inviata una notifica a chi ha fatto la richiesta iniziale con l'esito
    - in caso di rifiuto viene inviata la sola notifica
    - in caso di accettazione viene inviata la notifica e creata la riga nella tabella corrispondente
- Nelle "SELL_PROPOSAL" ci sarà un solo bottone "Proponi" che reindirizza alla sezione di vendita
  - il form si completerà in automatico con i dati inseriti dal venditore nella "SELL_PROPOSAL"
  - i giocatori interessati tratteranno in live prezzi e quantità delle azioni
  - invieranno una proposta di vendita
  - il venditore risponderà alla notifica

## REQ-F11 - Correzione News e Notifiche

**Descrizione:** Implementare che per le News (game_events) e le Notifiche (notifications) ci sia il controllo sulla partita.

**Informazioni di visualizzazione:**

- Nelle News, quando vengono estratte per essere rappresentate nella dashboard dei giocatori bisogna filtrare anche con la clausola "WHERE" usando il game_id della partita in corso.
- Nelle Notifications, quando vengono estratte per essere mostrate ai giocatori bisogna che siano filtrate integrando la condizione "game_id" che indichi la partita attuale.

## REQ-F12 - Correzione Mercato

**Descrizione:** Implementare meccanismo per la compravendita delle azioni senza intaccare la tabella originale "Companies".

**Informazioni di visualizzazione:**

Inserire un campo game_id nella tabella "companies". Per ogni nuova partita verranno inserite le 30 aziende con il valore di game_id relativo alla partita in corso. Alla cancellazione della riga di games, verranno cancellate le righe di companies, che avranno lo stesso valore di game_id.
Implementare anche il meccanismo con cui ad ogni avvio di partita, la tabella "companies" viene popolata con altre righe corrispondenti alle aziende e che abbiano il valore di game_id uguale al valore id della partita appena creata.

## REQ-F13 - NOVA

**Descrizione:** Implementazione tabella per la gestione dei gettoni NOVA.

**Informazioni di visualizzazione:**

La tabella nova_tokens avrà il seed che inizializzarà la tabella con la riga contenente il valore, la quantità di azioni, il rischio e la percentuale di crescità (positiva o negativa).
La compravendita dei nova si dovrà inserire anche questa nella tabella transazioni.
La tabella si aggiornerà per ogni acquisto/vendità verso il sistema: diminuire le azioni disponibili; ad ogni variazione di prezzo (seguendo le regole deve modificare il prezzo delle azioni). Anche per i nova vale le regole (quantità/10)*2% per gli acquisti, e (quantità/10)/2% per le vendite entrambe le regole valgono solo per interazioni con il sistema, non valgono per compravendite tra giocatori.

## REQ-F14 - Calcolo classifica

**Descrizione:** La classifica deve essere calcolata sulla base del capitale posseduto: somma tra il capitale liqiudo,il valore di tutte le azioni possedute, il valore dei NOVA posseduti, il capitale e le azioni possedute dalle holding nelle quali si partecipa, in percentuale pari alla partecipazione.

**Informazioni di visualizzazione:**

Il RankingController deve raccogliere i dati sul capitale di ogni giocatore.
- Il capitale nella tabella players (players.capital)
- I NOVA nella tabella players (players.nova) per la quantità posseduta, moltiplicata per il prezzo attuale: ultima riga tabella nova_tokens (nova_tokens.price)
- In caso di partecipazione ad Holding:
  - capitale della holding
  - valore azioni possedute
  - quantità nova token moltiplicata per il valore
  - tutto deve essere calcolato in base alla percentuale di proprietà della holding: possedimento del 60%, capitale*60%, valore totale azioni *60%, valore totale nova *60%
Questi dati raccolti devono essere sommati e visualizzati come unico valore "Capitale totale" nella classifica parziale durante il gioco.
Alla fine del gioco, la classifica finale può espandersi e far visualizzare, per ogni dato estratto, il singolo valore.

## REQ-F15 - Modificamercato NOVA

## REQ-F16 - Aggiungere stato, aggiornamento automatico

## REQ-F17 - Al quit dei giocatori, si deve tornare alla home; avviso di termine buggato

## TO DO

- Definire che le notifiche create dalla sezione delle operazioni devono essere conservate nel database nella tabella notifications

- Sistemare opzione di selezione giocatori per la vendita
  - Si può selezionare il sistema oppure la notifica, non la vendita diretta ad un giocatore

- Creare tabella players_history con nome, game_id, posizione finale e capitale finale
  - Al termine di ogni parita va aggiornata la tabella players_history e poi pulita la tabella players
  - La tabella players è temporanea e univoca per ogni partita
  
- Le notifiche le possono ricevere solo i receiver, non i sender.
  - migliorare la grafica

- Il sistema deve bloccare il giocatore se vuole inviare richieste 
