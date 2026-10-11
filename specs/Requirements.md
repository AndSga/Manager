# Requisiti - Manager Live Web App

## REQ-F01 - Inizializzazione giocatore

All'avvio il sito deve mostrare un form per la registrazione del giocatore facendo inserire il nome. Alla conferma viene registrato il giocatore con un id, nome, capitale, azioni possedute, società possedute, gettoni NOVA. Il capitale di ogni giocatore è €1.250.000, le azioni, le società e i NOVA posseduti sono 0.

## REQ-F02 - Dashboard giocatore

- **Descrizione:** Dopo la registrazione si arriva in una dashboard che permetta al giocatore di navigare tra le varie sezioni.

- **Informazioni minime visualizzate:**
  - *Mercato*: per vedere le azioni della migliore azienda del momento (valore azioni maggiore).
  - *Portafoglio*: dove vede il totale delle proprie azioni e il capitale rimasto.
  - *Holding*: sezione in cui si può vedere lo stato delle holding (azioni, capitale).
  - *Notizie*: le ultime notizie dell'andamento del mercato (quotazioni e cambi di proprietà).
  - *Classifica*: posizione attuale giocatore.

## REF-F03

- **Descrizione:** Cliccando su ogni card si aprirà la relativa pagina con le informazioni dettagliate.

- **Informazioni di visualizzazione**:
  - *Portafoglio*: il giocatore potrà vedere il capitale rimasto, le ultime cinque operazioni, le azioni possedute di ciascuna azienda con il prezzo e la growth percentage di ciascuna, e le società possedute.
  - *Mercato*: il giocatore potrà vedere l'andamento del mercato con la lista delle aziende e alcuni parametri di ciascuna (nome, ticker, prezzo azioni con percentuale di crescita e numero di azioni disponibili), cliccando in ogni azienda si aprirà la pagina relativa.
  - *Holding*: se non ha olding attive la card si sposta all'ultimo e non reindirizza. Se ha holding attive potrà visualizzare il nome delle holding che possiede altrimenti visualizza "You are not partner in any holding".
  - *Notizie*: si potranno visualizzare le notizie e gli eventi avvenuti durante il gioco.
  - *Classifica*: si potrà visualizzare l'intera classifica con tutti i giocatori. I campi saranno: il capitale, il totale delle azioni possedute e il totale delle società possedute.

## REQ-F04 - Notifiche richieste di vendita

**Descrizione:** Nella sezione "News" ogni giocatore potrà vedere anche le notifiche.

**Informazioni di visualizzazione:**

Queste notifiche avranno l'etichetta "Notifica". Queste saranno le uniche news cliccabili. Se cliccate si aprirà un pop-up con tutte le informazioni.

- In caso di partner di holding: conferma acquisto/vendita azioni
- In caso di richiesta acquisto: i giocatori possono chiedere ad un altro di acquistare le proprie azioni.
  - il giocatore che apre la notifica dovrà accettare o rifiutare la richiesta.

## REQ-F05 - Meccanismo di compravendita azioni

**Descrizione:** Nella dashboard ci sarà una card per la compravendita delle azioni. Cliccando sulla card si aprirà la pagina per effettuare la compravendita.

**Informazioni di visualizzazione:**

La pagina sarà singola per vendita e acquisto:

- si switcha tra vendite e acquisti.
- se il giocatore è partner di holding: si potra selezionare se fare l'acquisto come holding o come giocatore.
  - in caso di selezione holding, se socio di maggioranza (percentuale proprietà maggiore): l'operazione si completerà senza problemi
  - in caso di socio con percentuale minore, in caso di percentuale tra i soci pari: per completare l'operazione servirà la conferma di tutti i soci partner.

Queste impostazioni saranno valide sia per le vendite sia per gli acquisti.

## REQ-F06 - Acquisto azioni

**Descrizione:** Nella sezione per gli acquisti si potranno acquistare direttamente azioni dal sistema, oppure effettuare richieste verso altri giocatori.

**Informazioni di visualizzazione:**

- Si potranno selezionare sia le aziende con azioni disponibili sia i giocatori.
  - Per i giocatori soci di una o più holding, sarà possibile selezionare se l'acquisto sarà fatto da una delle holding (selezionando la holding) oppure come giocatore.
  - *Acquisto azioni dai giocatori* - per completare l'acquisto serve la conferma del venditore: al click del bottone non viene completato l'acquisto ma viene inviata una notifica al giocatore selezionato contenente le informazioni di acquisto.
  - *Acquisto azioni dal sistema*: al cliclk del bottone l'acquisto verrà completato in automatico.
- Prima della conferma sarà necessario validare due valori:
  - se il numero di azioni da acquistare è minore o uguale al numero di azioni disponibili sul sistema o di proprietà del giocatore selezionato
  - se il costo totale per l'acquisto è minore o uguale al capitale disponibile del giocatore che effettua l'acquisto.

## REQ-F07 - Vendita azioni
