# PRD — Manager Live Web App

**Versione:** 1.0
**Stato:** Draft operativo per sviluppo  
**Tipo prodotto:** Web app responsive, ottimizzata per smartphone e desktop  
**Deployment previsto:** server locale eseguito sul PC del conduttore

---

## 1. Scopo del prodotto

Manager Live è una web app utilizzata durante la partita dal conduttore e dai giocatori.

Il sito deve fornire un'interfaccia in tempo reale per:

- visualizzare lo stato della partita;
- gestire il mercato azionario interno;
- acquistare e vendere azioni;
- visualizzare portafoglio, liquidità e patrimonio;
- controllare le aziende possedute;
- proporre idee per le aziende controllate;
- gestire e visualizzare Holding;
- negoziare e registrare compravendite private;
- partecipare alle fasi digitali dei minigiochi;
- ricevere ricompense, penalità, eventi e notifiche;
- mostrare classifica e storico;
- consentire al conduttore di amministrare la partita.

Il sito non deve essere la fonte autonoma delle regole economiche: il frontend invia richieste al backend e visualizza i risultati restituiti dal motore di gioco.

---

## 2. Utenti e ruoli

### 2.1 Conduttore

Il conduttore gestisce la partita e dispone dei permessi amministrativi.

Può:

- creare una partita;
- configurare i parametri iniziali previsti dal sistema;
- avviare, mettere in pausa e chiudere la partita;
- vedere lo stato completo della partita;
- inserire e confermare i risultati dei minigiochi;
- approvare/ufficializzare operazioni che richiedono conferma;
- visualizzare log ed errori;
- intervenire sui flussi quando necessario;
- visualizzare informazioni che i giocatori non devono vedere.

Il conduttore deve avere una dashboard distinta dall'interfaccia giocatore.

### 2.2 Giocatore

Il giocatore accede dal proprio smartphone o browser.

Può:

- visualizzare il proprio patrimonio;
- acquistare e vendere azioni secondo le regole correnti;
- visualizzare il proprio portafoglio;
- visualizzare il mercato;
- proporre acquisti/vendite private;
- accettare o rifiutare offerte ricevute;
- vedere e gestire le proprie aziende controllate;
- inviare un'idea relativa a un'azienda controllata;
- visualizzare Holding di cui è socio;
- vedere la propria posizione in classifica;
- visualizzare eventi, notifiche e risultati;
- partecipare alle interazioni digitali dei minigiochi.

Il giocatore non deve poter accedere direttamente ai dati privati degli altri giocatori.

---

## 3. Requisiti generali dell'interfaccia

### 3.1 Responsive

Il sito deve essere progettato mobile-first.

Target principali:

- smartphone 360–430 px;
- tablet;
- desktop del conduttore.

L'interfaccia deve restare utilizzabile senza zoom.

### 3.2 Aggiornamento in tempo reale

Le informazioni di partita devono aggiornarsi senza obbligare il giocatore a ricaricare manualmente la pagina.

Da aggiornare in tempo reale:

- fase del turno;
- prezzi;
- disponibilità delle azioni;
- acquisti/vendite;
- patrimonio;
- eventi;
- notifiche;
- classifica;
- stato dei minigiochi;
- risultati;
- offerte private;
- stato delle Holding.

Tecnologia suggerita:

- WebSocket o alternativa equivalente;
- fallback a polling controllato se necessario.

### 3.3 Stato della connessione

Ogni client deve mostrare chiaramente:

- online;
- riconnessione in corso;
- offline;
- ultima sincronizzazione riuscita.

Il sito non deve far credere all'utente che una modifica sia stata applicata se il server non l'ha confermata.

---

## 4. Accesso alla partita

### 4.1 Creazione partita

Il conduttore può creare una nuova partita.

Input minimo:

- nome partita;
- numero previsto di giocatori;
- eventuali parametri iniziali esposti dal backend;
- eventuale identificativo della partita.

Al termine il sistema genera un **codice partita**.

### 4.2 Lobby

La lobby mostra:

- codice partita;
- QR code opzionale;
- giocatori collegati;
- giocatori pronti;
- stato del conduttore;
- pulsante di avvio per il conduttore.

Il giocatore entra tramite:

1. codice partita;
2. nome visualizzato;
3. eventuale codice personale generato dal sistema.

Non deve essere richiesta un'autenticazione online tramite account esterno.

### 4.3 Stati della partita

La UI deve gestire almeno:

- `LOBBY`
- `RUNNING`
- `PAUSED`
- `FINISHED`

Lo stato della partita deve essere visibile chiaramente.

---

## 5. Struttura della navigazione giocatore

La navigazione mobile deve essere ridotta e immediata.

Sezioni principali:

1. **Dashboard**
2. **Mercato**
3. **Portafoglio**
4. **Aziende**
5. **Holding**
6. **Offerte**
7. **Eventi / Notifiche**
8. **Classifica**

Le sezioni devono essere raggiungibili rapidamente senza perdere lo stato della partita.

---

## 6. Dashboard giocatore

La dashboard è la schermata principale.

Deve mostrare almeno:

- disponibilità liquida;
- valore complessivo delle azioni;
- valore NOVA;
- valore delle partecipazioni in Holding;
- patrimonio totale;
- posizione in classifica;
- fase corrente;
- timer/fase del turno, se disponibile;
- ultimi eventi;
- notifiche importanti;
- eventuali azioni richieste al giocatore.

### Card patrimonio

Visualizzare separatamente:

- Contanti
- Azioni
- NOVA
- Holding
- Patrimonio totale

Il totale deve essere calcolato dal backend e visualizzato come valore autorevole.

---

## 7. Mercato

La pagina Mercato mostra l'elenco delle 30 aziende.

Per ogni azienda:

- nome;
- ticker;
- prezzo corrente;
- variazione recente;
- rischio;
- rendita;
- azioni disponibili nel Sistema;
- indicazione se il giocatore è proprietario/controllore;
- quantità posseduta dal giocatore;
- pulsanti Acquista/Vendi quando consentiti.

### 7.1 Filtri

Possibili filtri:

- nome/ticker;
- fascia di prezzo;
- rischio;
- rendita;
- possedute;
- controllate.

### 7.2 Ricerca

Ricerca per:

- nome;
- ticker.

### 7.3 Dettaglio azienda

Il dettaglio mostra:

- informazioni dell'azienda;
- prezzo corrente;
- storico del prezzo;
- rendita;
- rischio;
- penalità inattività;
- quantità totale di azioni;
- disponibilità nel Sistema;
- quantità posseduta dal giocatore;
- proprietario/controllore, quando visibile;
- eventi recenti relativi all'azienda;
- eventuale stato di gestione.

I dati sensibili appartenenti ad altri giocatori non devono essere mostrati salvo quanto esplicitamente previsto dall'interfaccia di gioco.

---

## 8. Acquisto e vendita di azioni

### 8.1 Modalità

L'utente seleziona:

- azienda;
- quantità.

Il sistema mostra prima della conferma:

- quantità;
- prezzo unitario corrente;
- costo/ricavo stimato;
- eventuale variazione di prezzo prevista;
- saldo dopo l'operazione.

Il server effettua la verifica finale.

### 8.2 Conferma

Ogni operazione economica deve avere almeno una fase:

`Bozza → Conferma → Esito server`

Il client non deve aggiornare definitivamente il portafoglio prima della conferma del server.

### 8.3 Errori

Messaggi chiari per:

- capitale insufficiente;
- azioni insufficienti;
- mercato chiuso;
- quantità non valida;
- prezzo cambiato;
- partita in stato non compatibile;
- richiesta duplicata;
- errore di rete.

---

## 9. Portafoglio

La pagina Portafoglio mostra:

- saldo disponibile;
- tutte le partecipazioni azionarie;
- quantità per azienda;
- prezzo corrente;
- controvalore;
- utile/perdita latente;
- NOVA posseduto;
- valore NOVA;
- Holding di appartenenza;
- valore complessivo.

Deve essere possibile ordinare per:

- valore;
- quantità;
- variazione;
- nome.

---

## 10. Aziende controllate

La pagina Aziende mostra esclusivamente le aziende che il giocatore controlla.

Per ciascuna:

- nome;
- quota posseduta;
- percentuale di controllo;
- prezzo;
- rendita;
- rischio;
- penalità di inattività;
- stato gestione;
- ultima azione;
- eventuale effetto attivo;
- pulsante **Gestisci**;
- pulsante **Proponi idea** quando disponibile.

### 10.1 Gestione azienda

La schermata deve consentire di:

- visualizzare lo stato dell'azienda;
- leggere il contesto utile;
- vedere gli ultimi eventi;
- inviare una nuova gestione/idea;
- visualizzare lo storico delle proprie idee.

---

## 11. Invio di un'idea del proprietario

L'interfaccia deve contenere:

- azienda selezionata;
- campo testuale libero;
- eventuale indicatore dei caratteri;
- pulsante Invia.

Dopo l'invio:

1. il client invia il testo al backend;
2. il backend inoltra la richiesta al servizio AI;
3. il backend valida la risposta AI;
4. il motore applica il risultato se valido;
5. il sito mostra l'esito.

Il frontend non deve calcolare lo score.

### 11.1 Risultato mostrabile al giocatore

Il sistema può mostrare:

- idea inviata;
- valutazione;
- risultato complessivo;
- effetto applicato;
- eventuale narrativa generata.

La visualizzazione può essere animata, ma il risultato deve sempre essere leggibile in modo testuale.

---

## 12. Compravendite private

Il sito deve consentire di creare offerte tra giocatori.

### 12.1 Creazione offerta

Un giocatore seleziona:

- destinatario;
- azienda;
- quantità;
- prezzo totale;
- eventuali altre condizioni consentite dal modello di transazione.

Il sistema mostra un riepilogo prima dell'invio.

### 12.2 Gestione offerta

Il destinatario può:

- accettare;
- rifiutare.

Il mittente può:

- annullare un'offerta non ancora accettata.

### 12.3 Stato

Ogni offerta può essere:

- `pending`;
- `accepted`;
- `rejected`;
- `cancelled`;
- `expired`.

L'operazione diventa effettiva solo quando il backend la conferma.

Le compravendite private non devono alterare direttamente il prezzo di mercato.

---

## 13. Holding

La sezione Holding deve mostrare al socio:

- nome Holding;
- capitale;
- propria percentuale;
- altri soci, quando consentito;
- aziende possedute dalla Holding;
- azioni detenute;
- valore complessivo;
- rendite ricevute;
- storico delle operazioni;
- decisioni/proposte pendenti, se previste.

### 13.1 Creazione Holding

La UI deve consentire un flusso guidato:

1. selezione dei partecipanti;
2. definizione dei conferimenti;
3. calcolo automatico delle percentuali;
4. riepilogo;
5. conferma;
6. registrazione.

La percentuale deve essere calcolata dal backend.

Esempio: `€6.000 + €4.000 → 60% / 40%`.

---

## 14. Minigiochi

Il sito non gestisce necessariamente la meccanica fisica del minigioco, ma deve gestire il flusso digitale.

### 14.1 Vista giocatore

Quando un minigioco viene avviato:

- mostrare nome;
- mostrare difficoltà;
- mostrare istruzioni;
- mostrare stato;
- mostrare eventuale countdown;
- mostrare eventuali risultati personali;
- mostrare il risultato finale quando pubblicato.

### 14.2 Vista conduttore

Il conduttore deve poter:

- vedere il minigioco selezionato;
- vedere difficoltà;
- vedere tutti i partecipanti;
- inserire la classifica;
- modificare l'ordine prima della conferma;
- confermare il risultato.

### 14.3 Applicazione ricompense

Il sito mostra al termine:

- posizione;
- ricompensa;
- eventuale penalità;
- effetti applicati.

Il calcolo di ricompense, penalità e coefficienti è esclusivamente backend.

---

## 15. Eventi e notizie

Il sito deve avere un componente per gli eventi.

Un evento può contenere:

- titolo;
- testo narrativo;
- azienda/asset interessato;
- effetto;
- durata;
- stato.

Il giocatore deve poter vedere gli eventi pubblici già annunciati.

La dashboard deve mostrare una sintesi degli ultimi eventi.

---

## 16. Notifiche

Sistema centralizzato di notifiche.

Tipi minimi:

- acquisto riuscito;
- vendita riuscita;
- offerta ricevuta;
- offerta accettata;
- offerta rifiutata;
- prezzo cambiato;
- rendita ricevuta;
- evento;
- risultato minigioco;
- effetto applicato;
- richiesta di azione;
- cambio fase;
- partita in pausa;
- partita terminata.

Le notifiche devono avere:

- timestamp;
- tipo;
- titolo;
- contenuto;
- letto/non letto.

---

## 17. Classifica

La classifica mostra almeno:

- posizione;
- nome giocatore;
- patrimonio totale.

Opzionalmente:

- variazione rispetto al turno precedente;
- trend;
- migliore posizione raggiunta.

Per mantenere l'incertezza di gioco, il dettaglio completo del portafoglio degli avversari non deve essere automaticamente mostrato.

Il patrimonio visualizzato deve provenire dal backend.

---

## 18. Timeline / storico partita

Il sito deve offrire una cronologia sintetica degli eventi.

Elementi possibili:

- acquisti;
- vendite;
- cambio prezzo;
- rendite;
- eventi;
- minigiochi;
- idee dei proprietari;
- creazione Holding;
- compravendite private;
- cambi di controllo.

La timeline completa può essere riservata al conduttore.

---

## 19. Dashboard conduttore

La dashboard conduttore è il pannello operativo della partita.

### 19.1 Stato generale

Mostrare:

- stato partita;
- turno corrente;
- fase corrente;
- numero partecipanti;
- numero giocatori connessi;
- timer;
- ultimo evento;
- eventuali errori.

### 19.2 Controlli partita

Azioni:

- avvia;
- pausa;
- riprendi;
- passa fase;
- avvia minigioco;
- pubblica risultato;
- chiudi partita.

Le operazioni critiche devono richiedere conferma.

### 19.3 Mercato

Il conduttore può vedere:

- tutte le aziende;
- prezzi;
- disponibilità;
- controllori;
- quantità possedute;
- cronologia operazioni.

### 19.4 Gestione minigiochi

Funzioni:

- selezione/visualizzazione del minigioco;
- avvio;
- stato;
- inserimento classifica;
- revisione;
- conferma;
- pubblicazione del risultato.

### 19.5 Log tecnici

Il conduttore deve avere una vista diagnostica che mostri:

- richieste fallite;
- errori di validazione;
- eventi backend rilevanti;
- stato sincronizzazione;
- eventuali errori AI.

Non mostrare segreti tecnici o credenziali.

---

## 20. Gestione delle fasi del turno

Il frontend deve conoscere lo stato corrente del motore.

Esempio:

```text
TURN_OPEN
RENTS
EVENTS
MARKET
OWNER_MANAGEMENT
MINIGAME
RESULTS
RANKING
TURN_CLOSE
```

Il backend stabilisce quale fase è attiva.

Il frontend deve:

- abilitare solo le azioni consentite;
- disabilitare i controlli fuori fase quando necessario;
- mostrare un'indicazione chiara della fase;
- sincronizzarsi quando la fase cambia.

Le compravendite private possono essere abilitate anche al di fuori della fase mercato, secondo lo stato autorizzato dal backend.

---

## 21. API / backend contract

Il frontend deve comunicare con il backend tramite API versionate.

Esempi di endpoint funzionali:

```text
POST   /api/games
GET    /api/games/{gameId}
POST   /api/games/{gameId}/join
POST   /api/games/{gameId}/start
POST   /api/games/{gameId}/pause
POST   /api/games/{gameId}/resume
POST   /api/games/{gameId}/phase/advance

GET    /api/games/{gameId}/market
GET    /api/games/{gameId}/companies/{companyId}
POST   /api/games/{gameId}/orders/buy
POST   /api/games/{gameId}/orders/sell

GET    /api/players/{playerId}/portfolio
GET    /api/players/{playerId}/assets

POST   /api/private-offers
GET    /api/private-offers
POST   /api/private-offers/{offerId}/accept
POST   /api/private-offers/{offerId}/reject
POST   /api/private-offers/{offerId}/cancel

GET    /api/holdings
POST   /api/holdings

POST   /api/companies/{companyId}/ideas
GET    /api/companies/{companyId}/ideas

GET    /api/minigames/current
POST   /api/minigames/{minigameId}/results

GET    /api/events
GET    /api/notifications
GET    /api/leaderboard
GET    /api/game-history
```

Gli endpoint sono indicativi: la struttura definitiva può cambiare purché mantenga la separazione tra UI e motore di gioco.

---

## 22. Real-time events

Il canale realtime deve poter inviare eventi come:

```text
game.phase_changed
market.price_changed
portfolio.updated
private_offer.created
private_offer.updated
company.owner_changed
rent.paid
market_event.published
minigame.started
minigame.results_published
leaderboard.updated
notification.created
game.paused
game.resumed
game.finished
```

Ogni evento deve identificare almeno:

- partita;
- tipo evento;
- timestamp;
- versione dello stato/evento;
- payload necessario al client.

---

## 23. Modello dati lato sito

Il frontend deve lavorare con oggetti strutturati almeno per:

### Game

```text
id
name
status
currentTurn
currentPhase
playerCount
createdAt
startedAt
```

### Player

```text
id
displayName
cash
portfolioValue
novaValue
holdingValue
netWorth
rank
connected
```

### Company

```text
id
name
ticker
price
rent
risk
inactivityPenalty
sharesTotal
sharesAvailable
playerOwnedShares
owner
```

### Holding

```text
id
name
capital
ownershipPercent
members
ownedCompanies
```

### PrivateOffer

```text
id
sender
receiver
company
quantity
price
status
createdAt
expiresAt
```

### Notification

```text
id
type
title
message
read
createdAt
```

---

## 24. Sicurezza e autorizzazioni

Il frontend non deve basarsi sulla sola sicurezza lato client.

Il backend deve controllare:

- identità del giocatore;
- ruolo;
- appartenenza alla partita;
- fase corrente;
- disponibilità economica;
- disponibilità di azioni;
- autorizzazione all'azione richiesta.

Un giocatore non deve poter modificare arbitrariamente:

- saldo;
- quantità di azioni;
- prezzi;
- quote Holding;
- classifica;
- risultati minigame;
- stato partita.

Il conduttore ha privilegi superiori, ma anche le sue azioni devono essere validate dal backend.

---

## 25. Gestione errori

Il sito deve usare errori comprensibili all'utente.

Formato logico:

```text
Titolo
Cosa è successo
Cosa può fare l'utente
```

Esempio:

> **Acquisto non riuscito**  
> Non hai liquidità sufficiente per acquistare 100 azioni.  
> Riduci la quantità e riprova.

Gli errori tecnici completi sono visibili solo al conduttore nel pannello diagnostico.

---

## 26. Requisiti di consistenza

La UI deve considerare il backend come unica fonte di verità.

Regola fondamentale:

> **Nessuna operazione economica è definitiva finché il server non la conferma.**

In caso di conflitto:

1. il server rifiuta la richiesta;
2. il client mostra l'errore;
3. il client richiede lo stato aggiornato;
4. la UI si riallinea.

---

## 27. Prestazioni

Obiettivi:

- caricamento rapido delle schermate principali;
- aggiornamento realtime senza ricaricamenti completi;
- interazioni immediate;
- consumo dati contenuto su smartphone;
- funzionamento stabile con 9–15 giocatori contemporaneamente.

Il sistema non deve richiedere infrastruttura cloud per funzionare durante l'evento.

---

## 28. Compatibilità

Browser target:

- Chrome/Chromium moderni;
- Safari moderno;
- Firefox moderno;
- browser Android moderni.

Il conduttore deve poter usare un desktop Windows/Linux/macOS con browser moderno.

---

## 29. Funzionamento in rete locale

Il sito deve essere progettato per essere eseguito sul PC del conduttore.

Scenario principale:

```text
PC conduttore
 ├── Backend
 ├── Database
 ├── Game Engine
 ├── Servizio AI locale
 └── Web App
        │
        ├── Smartphone giocatore 1
        ├── Smartphone giocatore 2
        ├── ...
        └── Smartphone giocatore 15
```

Il sistema deve funzionare senza dipendere da Internet durante la partita, salvo eventuali funzionalità opzionali che non siano essenziali al gioco.

---

## 30. UX per il contesto della festa

L'interfaccia deve essere leggibile rapidamente.

Principi:

- pulsanti grandi;
- testo breve;
- stato della partita sempre visibile;
- conferme per operazioni economiche;
- colori/icone coerenti per guadagno, perdita, evento e stato;
- evitare schermate sovraccariche;
- animazioni brevi e non bloccanti;
- nessuna informazione critica affidata esclusivamente al colore.

---

## 31. Requisiti MVP

La prima versione utilizzabile deve includere:

- creazione partita;
- lobby;
- accesso giocatori;
- dashboard giocatore;
- mercato;
- acquisto/vendita azioni;
- portafoglio;
- aziende controllate;
- invio idea;
- offerte private;
- Holding;
- eventi;
- notifiche;
- minigiochi con input del conduttore;
- classifica;
- dashboard conduttore;
- aggiornamento realtime;
- storico minimo delle operazioni;
- funzionamento in rete locale.

---

## 32. Fuori scope del sito

I seguenti elementi non fanno parte del PRD frontend/web, salvo l'interfaccia necessaria per utilizzarli:

- bilanciamento economico delle 30 aziende;
- formule del motore economico;
- progettazione fisica dei minigiochi;
- contenuti fisici necessari a svolgere i minigiochi;
- algoritmo interno dell'AI;
- addestramento/fine-tuning del modello;
- progettazione del RAG;
- database interno come specifica infrastrutturale;
- sistema di rete fisico della festa;
- eventuali regole del gioco successivo alla mezzanotte;
- scelta definitiva dello stack tecnologico.

Il sito deve però essere predisposto per integrarsi con questi componenti tramite API e servizi interni.

---

## 33. Criteri di accettazione MVP

La MVP è accettata quando:

1. un conduttore può creare una partita e far entrare 9–15 giocatori;
2. ogni giocatore può usare il sito da smartphone;
3. tutti i client ricevono gli aggiornamenti principali in tempo reale;
4. un acquisto o una vendita viene confermato dal backend prima di modificare la UI;
5. il portafoglio e il patrimonio sono visualizzati correttamente;
6. gli utenti possono creare e gestire offerte private;
7. un giocatore può visualizzare e gestire le proprie aziende;
8. il conduttore può inserire il risultato di un minigioco e pubblicarlo;
9. la classifica si aggiorna automaticamente;
10. gli errori di sincronizzazione non producono stati economici falsi;
11. un'interruzione dell'AI non impedisce all'utente di consultare e gestire le funzionalità che non dipendono direttamente dall'AI;
12. la partita può essere eseguita interamente sulla rete locale.
