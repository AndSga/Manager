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
  - *Holding*: se non ha olding attive la card si sposta all'ultimo e non reindirizza. Se ha holding attive potrà visualizzare il capitale rimasto, le ultime cinque operazioni, le azioni possedute di ciascuna azienda con il prezzo e la growth percentage,  le società possedute e il socio della holding con le percentuali di controllo.
  - *Notizie*: si potranno visualizzare le notizie e gli eventi avvenuti durante il gioco.
  - *Classifica*: si potrà visualizzare l'intera classifica con tutti i giocatori. I campi saranno: il capitale, il totale delle azioni possedute e il totale delle società possedute.
  