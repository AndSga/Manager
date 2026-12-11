# MANAGER LIVE — Regole, Linee Guida e Parametri di Gioco

**Versione:** 2.0 — base consolidata di progettazione

> **Nota sui dati economici:** prezzi, rendite, rischio e penalità di inattività delle aziende riportati in questo documento sono **parametri iniziali di bilanciamento del gioco**, non quotazioni o rendimenti reali di Borsa. Andranno verificati con il playtest.

---

## 1. Obiettivo del gioco

Ogni giocatore parte con capitale liquido, senza azioni. Durante la partita compra e vende azioni delle aziende, negozia privatamente con gli altri giocatori, può controllare una o più aziende, partecipa a tutti i minigiochi e può ricevere denaro, azioni, variazioni di valore o altri effetti.

Al termine, vince il giocatore con il **patrimonio complessivo più alto**.

### Patrimonio finale

```text
Patrimonio = Contanti + Valore delle azioni + Valore NOVA + Valore economico delle partecipazioni in Holding + altri asset previsti dal regolamento
```

La valutazione delle azioni usa il loro prezzo di mercato interno al momento della chiusura.

---

## 2. Partecipanti e capitale iniziale

- Numero previsto: **9–15 giocatori**.
- Capitale iniziale: **almeno €1.250.000 per giocatore**.
- Il valore è scelto per consentire a un giocatore, in teoria, di acquistare una quota di controllo di Apple sin dall'inizio.
- Apple ha **1.000 azioni** e prezzo iniziale di **€2.490**: 500 azioni costano €1.245.000; 501 azioni costano €1.247.490.
- Il controllo richiede **più del 50%** delle azioni, quindi 501 azioni su 1.000.

---

## 3. Aziende

Il mercato comprende **30 aziende**, ciascuna con lo stesso numero di azioni complessive.

### Regola comune alle 30 aziende

| Parametro | Regola |
|---|---|
| Azioni totali | **1.000 per azienda** |
| Prezzo iniziale | Specifico per azienda |
| Rendita | Specifica per azienda, pagata al proprietario/entità controllante |
| Rischio | Indice indipendente 0–100 |
| Penalità di inattività | Percentuale applicata al valore dell'azienda quando il proprietario non esegue la gestione prevista |
| Proprietario | Un solo giocatore, una Holding oppure nessuno |

### 3.1 Tabella aziende

| Azienda | Ticker | Descrizione | Prezzo iniziale/azione | Rendita per periodo | Rischio (0–100) | Inattività per periodo |
|---|---|---|---:|---:|---:|---:|
| **Apple** | `AAPL` | Colosso tech globale: iPhone, Mac, iPad e servizi digitali. | €2.490 | €15.000 | 55 | 1.0% |
| **Microsoft** | `MSFT` | Leader in software, produttività, cloud Azure e AI. | €2.250 | €14.000 | 40 | 0.8% |
| **Google** | `GOOGL` | Ricerca online, advertising digitale, YouTube, Android e cloud. | €2.150 | €13.000 | 45 | 0.9% |
| **Amazon** | `AMZN` | E-commerce, logistica e infrastrutture cloud AWS. | €2.050 | €12.000 | 55 | 1.0% |
| **NVIDIA** | `NVDA` | GPU, semiconduttori e infrastruttura per l'intelligenza artificiale. | €1.950 | €12.500 | 90 | 1.3% |
| **Visa** | `V` | Rete globale di pagamenti digitali e carte. | €1.850 | €11.000 | 30 | 0.5% |
| **Mastercard** | `MA` | Rete globale di pagamenti e servizi finanziari. | €1.780 | €10.800 | 30 | 0.5% |
| **Meta** | `META` | Social network, messaggistica, advertising e realtà virtuale. | €1.700 | €9.000 | 65 | 1.2% |
| **Samsung Electronics** | `005930.KS` | Elettronica, smartphone, memorie e display. | €1.650 | €9.500 | 60 | 1.1% |
| **Toyota Motor** | `TM` | Grande costruttore automobilistico, riferimento nell'ibrido. | €1.500 | €10.000 | 35 | 0.6% |
| **Johnson & Johnson** | `JNJ` | Farmaceutica e dispositivi medicali. | €1.450 | €11.500 | 35 | 0.5% |
| **Sony Group** | `SONY` | Intrattenimento, PlayStation, musica, cinema e sensori. | €1.400 | €8.000 | 55 | 1.0% |
| **American Express** | `AXP` | Carte di pagamento premium e servizi business/viaggi. | €1.350 | €9.500 | 40 | 0.7% |
| **The Coca-Cola Company** | `KO` | Bevande analcoliche e marchi globali di largo consumo. | €1.300 | €12.000 | 20 | 0.5% |
| **McDonald's** | `MCD` | Ristorazione veloce globale e franchising. | €1.250 | €11.500 | 30 | 0.6% |
| **PepsiCo** | `PEP` | Bevande e alimentare: Pepsi, Lay's, Doritos, Quaker. | €1.200 | €10.500 | 25 | 0.6% |
| **Cisco Systems** | `CSCO` | Infrastrutture di rete, networking e cybersecurity. | €1.150 | €7.500 | 40 | 0.7% |
| **Qualcomm** | `QCOM` | Chip e tecnologie wireless per dispositivi mobili. | €1.120 | €7.200 | 65 | 1.1% |
| **Nike** | `NKE` | Calzature, abbigliamento e prodotti sportivi. | €1.080 | €8.800 | 50 | 0.9% |
| **The Walt Disney Company** | `DIS` | Parchi, cinema, TV, streaming e intrattenimento. | €1.050 | €7.800 | 65 | 1.2% |
| **Netflix** | `NFLX` | Streaming globale di film, serie e contenuti originali. | €1.000 | €6.500 | 75 | 1.4% |
| **AMD** | `AMD` | CPU e GPU per PC, console e data center. | €980 | €6.800 | 85 | 1.4% |
| **Intel** | `INTC` | Storico produttore di processori e semiconduttori. | €900 | €7.000 | 70 | 1.2% |
| **Hermès International** | `RMS.PA` | Alta moda e lusso, con forte peso di pelletteria e accessori. | €880 | €9.800 | 45 | 0.7% |
| **Starbucks** | `SBUX` | Catena globale di caffetterie e prodotti beverage. | €850 | €7.800 | 45 | 0.8% |
| **PayPal** | `PYPL` | Pagamenti digitali, trasferimenti e servizi per e-commerce. | €800 | €6.200 | 65 | 1.2% |
| **Tesla** | `TSLA` | Veicoli elettrici, batterie e sistemi di accumulo energetico. | €780 | €6.500 | 90 | 1.5% |
| **Spotify** | `SPOT` | Streaming globale di musica e podcast. | €750 | €5.800 | 80 | 1.5% |
| **Bayer** | `BAYN.DE` | Gruppo tedesco attivo in farmaceutica, salute e agricoltura. | €700 | €9.200 | 60 | 0.8% |
| **Pfizer** | `PFE` | Biofarmaceutica, vaccini, oncologia e cure primarie. | €680 | €10.200 | 55 | 1.0% |


### 3.2 Interpretazione del rischio aziendale

| Fascia | Punteggio | Interpretazione |
|---|---:|---|
| Molto basso | 0–24 | Azienda relativamente stabile |
| Basso | 25–39 | Oscillazioni contenute |
| Medio | 40–59 | Volatilità intermedia |
| Alto | 60–79 | Elevata esposizione a variazioni ed eventi |
| Molto alto | 80–100 | Azienda altamente volatile/speculativa |

**Rischio aziendale** e **rischio dell'idea del proprietario** sono due parametri distinti e non vanno confusi.

### 3.3 Rendita

La rendita viene corrisposta durante la fase delle rendite al soggetto che controlla l'azienda: giocatore o Holding. Le azioni di minoranza continuano comunque a rappresentare patrimonio e possono aumentare o diminuire di valore.

Se un'azienda non ha un proprietario/controllore, la rendita non viene distribuita finché il controllo non viene nuovamente assegnato.

---

## 4. Azioni e controllo societario

- Ogni azienda dispone di **1.000 azioni totali**.
- Le azioni possono appartenere al **Sistema**, a un **giocatore** oppure a una **Holding**.
- Il sistema mantiene un registro autorevole di tutte le quote.
- Un'azienda può avere **un solo proprietario/controllore alla volta**.
- Il controllo richiede **>50%** delle azioni totali.
- Un giocatore o una Holding può controllare **un numero qualsiasi di aziende**; non esiste un tetto di aziende controllabili.
- Il numero di aziende controllate dipende esclusivamente da capitale, disponibilità di azioni e decisioni degli altri.

### Cambio di controllo

L'acquisto di azioni dal Sistema non sottrae automaticamente il controllo a chi già lo possiede. Per superare il controllore attuale, un nuovo soggetto deve ottenere una quota reale sufficiente, normalmente acquistando azioni disponibili e/o negoziandole con il proprietario.

Il controllo può essere perso quando:

1. il proprietario vende volontariamente abbastanza azioni da scendere a **50% o meno**;
2. un altro soggetto raggiunge **più del 50%**;
3. una regola speciale o un effetto di gioco definito dal motore lo impone.

---

## 5. Mercato e variazione del prezzo

### 5.1 Acquisti/vendite con il Sistema

Quando il **Sistema vende azioni a un giocatore/Holding**, il prezzo sale in base al numero di azioni acquistate.

Quando il **Sistema compra azioni da un giocatore/Holding**, il prezzo scende con la stessa logica.

### Formula

```text
Variazione % = (Numero di azioni scambiate / 10) × 2
```

Quindi ogni azione produce una variazione di **0,2%**.

| Azioni | Variazione |
|---:|---:|
| 1 | 0.2% |
| 2 | 0.4% |
| 5 | 1.0% |
| 10 | 2.0% |
| 20 | 4.0% |
| 50 | 10.0% |
| 100 | 20.0% |

La variazione è **interna e precisa**. Se la variazione monetaria visualizzata è inferiore a €1, il prezzo mostrato può non cambiare pur mantenendo la precisione nel motore.

### 5.2 Operazioni giocatore ↔ giocatore

Le compravendite private tra giocatori/Holding possono essere concordate **in qualsiasi momento**.

- Il venditore propone il prezzo.
- Il compratore accetta o rifiuta.
- Il trasferimento di denaro e azioni diventa effettivo nel registro ufficiale quando l'operazione viene registrata/confermata dall'app.
- La compravendita privata **non modifica automaticamente il prezzo di mercato**, perché le azioni restano nel sistema dei giocatori e non cambiano la quantità complessiva detenuta dal Sistema.

---

## 6. Inattività del proprietario

Il proprietario/controllore non può semplicemente ignorare l'azienda senza conseguenze.

Se durante la fase di gestione non esegue un'azione prevista, si applica la **penalità di inattività** definita nella tabella dell'azienda, riducendone il valore.

L'effetto riguarda il valore delle azioni dell'azienda; non è una vendita automatica delle azioni del proprietario.

---

## 7. Gestione del proprietario e idee libere

Non esiste una scelta esplicita di strategia del proprietario. **La strategia non viene quindi valutata dall'AI.**

Il proprietario può proporre una **idea libera** relativa all'azienda controllata.

L'AI giudica l'idea usando cinque indici:

| Indice | Peso | Cosa misura |
|---|---:|---|
| **Coerenza** | 30% | Coerenza con azienda, settore, prodotti e posizionamento |
| **Impatto economico** | 30% | Potenziale di generare ricavi, utili, crescita, efficienza o vantaggio competitivo |
| **Fattibilità** | 20% | Realizzabilità dell'idea nel contesto del gioco |
| **Rischio** | 10% | Profilo di rischio dell'idea |
| **Originalità** | 10% | Creatività, innovazione e capacità di distinguersi |

Ogni indice è valutato **0–100**.

### Formula del punteggio

```text
Score = 0,30×Coerenza + 0,30×Impatto + 0,20×Fattibilità + 0,10×Rischio + 0,10×Originalità
```

> **Il rischio non viene invertito e non è una penalità automatica.** Un'idea rischiosa può avere un grande potenziale di rendimento; il rischio ha però un peso limitato nel punteggio complessivo e non deve dominare la valutazione.

### Esempio

| Indice | Valore |
|---|---:|
| Coerenza | 88 |
| Impatto economico | 92 |
| Fattibilità | 58 |
| Rischio | 82 |
| Originalità | 91 |
| **Score finale** | **82,5** |

### Fasce di effetto dell'idea

| Score | Effetto base |
|---:|---:|
| 0–19 | −8% |
| 20–34 | −5% |
| 35–49 | −3% |
| 50–59 | 0% |
| 60–69 | +3% |
| 70–79 | +5% |
| 80–89 | +8% |
| 90–100 | +12% |

Queste percentuali sono **fasce predefinite del motore**: l'AI non può inventare una percentuale arbitraria.

Il rischio dell'idea può inoltre essere mantenuto come parametro separato per eventuali effetti futuri di volatilità, senza modificare arbitrariamente il punteggio assegnato dal motore.

---

## 8. Regola generale per le variazioni percentuali

Quando più effetti percentuali colpiscono la stessa azienda nello stesso aggiornamento, le percentuali vengono **sommate prima** e applicate una sola volta.

Esempio:

```text
+4% acquisti Sistema
+8% minigioco
−5% evento
= +7% netto
```

Su un prezzo di €1.000:

```text
€1.000 × 1,07 = €1.070
```

---

## 9. Minigiochi

Tutti i giocatori partecipano a **ogni minigioco**. Non è previsto l'opt-out.

La libreria dei minigiochi è condivisa e riutilizzabile. Il motore sceglie un minigioco dalla base dati; l'AI lo presenta/narra, ma le meccaniche, i livelli e le ricompense sono predefiniti nel database/configurazione.

### Difficoltà

| Difficoltà | Valore massimo Vmax | Caratteristica |
|---|---:|---|
| **Easy** | 40 | Premi contenuti; possono esistere penalità per le ultime posizioni |
| **Medium** | 60 | Premi medi; penalità più selettive e leggere |
| **Hard** | 80 | Premi più importanti; normalmente niente penalità |
| **Very Hard** | 100 | Premi massimi; niente penalità |

### Coefficiente di posizione

Per ogni minigioco, con **N** giocatori e posizione **P** (1 = primo, N = ultimo):

```text
C(P,N) = (N − P) / (N − 1)
```

Il primo classificato ha sempre coefficiente **1,000** e l'ultimo **0,000**.

### Valore teorico della posizione

```text
V = C(P,N) × Vmax
```

Il valore V serve per cercare la ricompensa/penalità il cui campo `value` è più vicino a quello della posizione.

Il campo `value` **non è un valore economico**: 40 non significa €40, 40 azioni o 40%. È solo una coordinata della distribuzione delle ricompense.

### Tabella coefficienti per numero di giocatori

| Posizione | N=9 | N=10 | N=11 | N=12 | N=13 | N=14 | N=15 |
|---:|---:|---:|---:|---:|---:|---:|---:|
| 1 | 1.000 | 1.000 | 1.000 | 1.000 | 1.000 | 1.000 | 1.000 |
| 2 | 0.875 | 0.889 | 0.900 | 0.909 | 0.917 | 0.923 | 0.929 |
| 3 | 0.750 | 0.778 | 0.800 | 0.818 | 0.833 | 0.846 | 0.857 |
| 4 | 0.625 | 0.667 | 0.700 | 0.727 | 0.750 | 0.769 | 0.786 |
| 5 | 0.500 | 0.556 | 0.600 | 0.636 | 0.667 | 0.692 | 0.714 |
| 6 | 0.375 | 0.444 | 0.500 | 0.545 | 0.583 | 0.615 | 0.643 |
| 7 | 0.250 | 0.333 | 0.400 | 0.455 | 0.500 | 0.538 | 0.571 |
| 8 | 0.125 | 0.222 | 0.300 | 0.364 | 0.417 | 0.462 | 0.500 |
| 9 | 0.000 | 0.111 | 0.200 | 0.273 | 0.333 | 0.385 | 0.429 |
| 10 | — | 0.000 | 0.100 | 0.182 | 0.250 | 0.308 | 0.357 |
| 11 | — | — | 0.000 | 0.091 | 0.167 | 0.231 | 0.286 |
| 12 | — | — | — | 0.000 | 0.083 | 0.154 | 0.214 |
| 13 | — | — | — | — | 0.000 | 0.077 | 0.143 |
| 14 | — | — | — | — | — | 0.000 | 0.071 |
| 15 | — | — | — | — | — | — | 0.000 |

### Esempio: Medium con 9 giocatori

Vmax = 60.

| Posizione | C | V = C×60 |
|---:|---:|---:|
| 1 | 1.000 | 60.0 |
| 2 | 0.875 | 52.5 |
| 3 | 0.750 | 45.0 |
| 4 | 0.625 | 37.5 |
| 5 | 0.500 | 30.0 |
| 6 | 0.375 | 22.5 |
| 7 | 0.250 | 15.0 |
| 8 | 0.125 | 7.5 |
| 9 | 0.000 | 0.0 |

### Regola di assegnazione delle ricompense

Ogni effetto configurato nella tabella ricompense può avere almeno:

```json
{
  "effect": "money | shares | company_value | crypto | income | special",
  "value": 45,
  "min_difficulty": "Medium",
  "weight": 1
}
```

Procedura:

1. si determina la difficoltà del minigioco;
2. si calcola il coefficiente della posizione;
3. si calcola `V = C × Vmax`;
4. si filtrano gli effetti compatibili con `min_difficulty`;
5. si sceglie l'effetto con `value` più vicino a V;
6. in caso di parità si può usare `weight` per una scelta casuale pesata;
7. una ricompensa assegnata viene considerata **consumata** e non viene duplicata nella stessa distribuzione, salvo configurazione esplicita.

### Penalità

Le penalità sono gestite tramite un pool separato. La configurazione consigliata è:

- Easy: possibili penalità sulle ultime posizioni.
- Medium: poche penalità e più leggere.
- Hard: nessuna penalità ordinaria.
- Very Hard: nessuna penalità ordinaria.

Le penalità di minigioco possono essere denaro, vendita forzata di un numero predefinito di azioni, variazione del valore di un'azienda, riduzione temporanea della rendita o altri effetti speciali definiti dal database.

Una penalità `sell_shares` può, ad esempio, imporre la vendita al Sistema di 2 azioni di ogni azienda controllata, ma **mai sotto zero**.

---

## 10. Holding

Due o più giocatori possono costituire una **Holding** mediante un contratto fisico e registrazione digitale.

- Ogni socio conferisce capitale.
- Le quote della Holding sono determinate in base ai conferimenti.
- Esempio: €6.000 + €4.000 → quote 60% / 40%.
- La Holding parte da zero azioni e usa il capitale comune per acquistare azioni.
- I soci possono continuare ad effettuare investimenti personali separati.
- La maggioranza decide; con 50/50, in caso di parità non c'è decisione automatica.
- Una Holding non è quotata e non ha un proprio prezzo di mercato.

### Holding come proprietario

Una Holding può controllare una o più aziende.

La rendita dell'azienda controllata viene incassata dalla Holding e il beneficio economico viene imputato ai soci secondo le percentuali di partecipazione.

### Effetto dei minigiochi sulle Holding

Ogni socio partecipa individualmente al minigioco.

Se gli effetti dei soci sono, ad esempio, −3% e +8% con quote 60/40:

```text
(−3% × 60%) + (+8% × 40%)
= −1,8% + 3,2%
= +1,4%
```

Il **+1,4% viene applicato al prezzo dell'azienda posseduta dalla Holding**, non al valore della Holding stessa.

La Holding non riceve un proprio prezzo azionario e il minigioco non modifica direttamente il capitale sociale della Holding salvo effetti specificamente previsti.

---

## 11. NOVA — asset digitale

NOVA è l'asset digitale/crypto del gioco, separato dalle 30 aziende.

| Parametro | Valore iniziale proposto |
|---|---:|
| Prezzo iniziale | **€20.000 per NOVA** |
| Natura | Asset digitale speculativo |
| Rendita | Nessuna |
| Controllo societario | Nessuno |
| Supply iniziale | **500 NOVA** |
| Volatilità | Superiore alle aziende, gestita dal motore |
| Usi | Acquisto/vendita, ricompense, poteri speciali, informazioni e altri effetti definiti dal gioco |

Il prezzo di NOVA è gestito dal motore con regole specifiche; non si applicano automaticamente le regole di possesso/controllo delle aziende.

---

## 12. Eventi di mercato

L'AI può generare o selezionare notizie/eventi di mercato, ma **non può inventare liberamente gli effetti numerici**.

Esempio:

```json
{
  "type": "market_event",
  "target": "Tesla",
  "effect": {
    "type": "company_value",
    "percentage": 8
  },
  "duration": 1,
  "narrative": "..."
}
```

Il backend verifica che target, percentuale, durata e tipo di effetto siano consentiti.

Tipi di effetto possibili:

- denaro
- azioni
- valore aziendale
- NOVA
- rendita
- effetto speciale

Possibili modificatori temporanei: **Euforia, Panico, Stabilità, Informazione privilegiata**.

---

## 13. Ordine generale del turno

Una struttura di riferimento è:

1. Apertura turno.
2. Distribuzione delle rendite.
3. Eventi/notizie.
4. Apertura del mercato.
5. Operazioni Sistema ↔ giocatori/Holding.
6. Compravendite private tra giocatori/Holding: possono essere negoziate in qualunque momento; eventuale ufficializzazione tramite finestra/app.
7. Gestione dei proprietari e valutazione delle idee.
8. Minigioco obbligatorio per tutti.
9. Applicazione delle ricompense/penalità del minigioco.
10. Aggiornamento dei prezzi.
11. Aggiornamento classifica.
12. Chiusura turno.

L'ordine potrà essere riordinato in implementazione per esigenze pratiche, purché il motore mantenga un ordine deterministico degli effetti.

---

## 14. Classifica

La classifica può mostrare il patrimonio complessivo senza necessariamente mostrare ogni dettaglio del portafoglio, così da mantenere incertezza e tensione.

La posizione nel minigioco invece è determinata esclusivamente dal risultato fisico inserito dal conduttore.

---

## 15. Ruolo dell'AI e del motore di gioco

### L'AI può

- narrare eventi e notizie;
- selezionare minigiochi dalla libreria;
- valutare idee libere dei proprietari;
- proporre testo e narrativa per la GUI;
- interpretare regole già definite;
- produrre JSON strutturati e validabili.

### L'AI non può

- inventare o modificare arbitrariamente saldi;
- creare azioni dal nulla;
- decidere prezzi fuori dalle regole;
- cambiare quote di Holding;
- decidere arbitrariamente il proprietario di un'azienda;
- vendere automaticamente azioni dei giocatori, salvo penalità di minigioco esplicitamente prevista;
- inventare percentuali di effetto non presenti nelle regole/configurazioni.

### Il motore di gioco è l'autorità

Il motore deterministico gestisce:

- denaro;
- azioni;
- prezzi;
- proprietà e controllo;
- rendite;
- Holding e quote;
- ricompense/penalità;
- stato dei turni;
- validazione delle operazioni;
- patrimonio finale.

---

## 16. Architettura tecnica prevista

```text
Frontend responsive
        ↓
Backend/API
        ↓
Game Engine deterministico
        ↙              ↘
Database          Validator JSON / Rules
        ↖              ↙
            RAG
             ↑
         Local LLM
```

### Database

Il database contiene stato corrente e storico: aziende, prezzi, azioni, giocatori, Holding, transazioni, eventi, minigiochi, risultati e altri dati di partita.

### RAG

Il sistema RAG fornisce al modello le informazioni pertinenti al momento della generazione: regole, aziende, minigiochi, stato del giocatore, stato delle Holding, transazioni e contesto necessario.

### Fine-tuning

L'eventuale fine-tuning serve a insegnare al modello comportamento, stile, interpretazione delle regole e formato delle risposte; **non sostituisce il database e non è la fonte autorevole dei numeri**.

---

## 17. Regole tecniche per la robustezza

- Ogni effetto deve passare attraverso validazione di schema e regole.
- Le operazioni economiche devono essere atomiche: o si applicano completamente oppure non si applicano.
- Ogni transazione deve essere registrata nello storico.
- Il motore deve poter ricostruire il patrimonio a partire dallo storico.
- In caso di indisponibilità dell'AI, la partita deve poter continuare con regole e minigiochi già presenti nel database.
- L'AI non deve essere necessaria per i calcoli critici.

---

## 18. Dati minimi consigliati per una società nel database

```text
company_id
name
ticker
description
total_shares = 1000
available_system_shares
share_price
rent
risk
inactivity_penalty
owner_id
special_properties
event_rules
```

---

## 19. Dati minimi consigliati per un'idea del proprietario

```text
company_id
owner_id
idea_text
coherence
economic_impact
feasibility
risk
originality
score
engine_effect
timestamp
```

---

## 20. Stato del bilanciamento

I parametri economici della tabella aziende e NOVA sono una **prima configurazione di gioco**. Prima di fissarli definitivamente è consigliato eseguire partite di prova con 9, 12 e 15 giocatori e verificare:

- facilità con cui si raggiunge il controllo del 50%;
- differenza tra aziende ad alta e bassa rendita;
- peso del rischio sulla volatilità reale;
- frequenza degli effetti dei minigiochi;
- velocità con cui cresce o si riduce il patrimonio;
- peso di NOVA rispetto alle aziende;
- possibilità concreta di rimonta;
- durata complessiva della partita.

I valori di questa versione devono quindi essere trattati come **baseline da playtest**, non come bilanciamento definitivo.
---

## 21. Infrastruttura della partita

Il PC del conduttore ospita il **backend, il database, il game engine e il modello AI locale**. I giocatori accedono all'interfaccia tramite browser sui propri smartphone.

La configurazione consigliata per una partita senza dipendenza da Internet è una **rete Wi-Fi locale dedicata**. Un indirizzo privato del tipo `192.168.x.x` è raggiungibile normalmente solo dai dispositivi presenti sulla stessa rete locale; se i giocatori devono usare esclusivamente la propria rete dati mobile, il collegamento al PC richiede una soluzione di rete privata come una mesh VPN.

Il gioco deve comunque essere progettato per continuare anche in caso di indisponibilità temporanea dell'AI: i dati, le regole, i minigiochi e i calcoli critici rimangono nel sistema locale.

