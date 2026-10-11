# Prompts

## Implementing Dashboard

**Goal:**

Implements the dashboard feature. Follow the description in "specs/openAPI.yaml", REQ-F02 in "specs/Requirements.md". Follow the contract in "specs/openAPI.yaml" via GET /api/v1/dashboard

**Framework:** Laravel - directory manager\_sito

**Instructions:**

* Create the DashboardController:

  * Fetch the active player
  * Prepare the preview for the dashboard sections:

    * Player summary: capital remaining, totale shares owned
    * Market preview: top company with the highest share value and the gruth percentage.

## Migrating companies

**Goal:**

Implements the migration and the seed for the companies. Follow the table in the section 3.1 of "specs/Manager\_Live\_Regolamento\_v2.0.md" with the schema and values for each company.

**Instructions:**

* Read the table in the section 3.1 of "specs/Manager\_Live\_Regolamento\_v2.0.md" containing 30 companies (Apple, Microsoft…) with every field yoou can see in that table.
* Create companies migration with necessary fields and default value.
* Create the CompaniSeeder that insert automatically each company with its corresponding values.
* Register the seeder in DatabaseSeeder

## Implements Companies dashboard

**Goal:**

Implements the dashboard to see every company. Follow the descriprion in "specs/openAPI.yaml" via GET /api/v1/CompaniesDashboard.

**Framework:** Laravel - directory manager\_sito

**Instructions:**

* Create the CompaniesController:

  * Fetch the active player
  * Prepare a table where the player can see the essential information about each company in the database:

    * name, ticker, shares prize (updated with the grouth percentage, set to 0% at the beginning), available shares.
  * By clicking the row the user can go to the company page and see everything about the company:

## Company page

**Goal:**

Implements the company page where players can see every information about the company selected. Follow the instruction in "specs/openAPI.yaml".

**Framework:** Laravel - directory manager\_sito

**Instruction:**

* Create CompanyController:

  * Fetch the active player
  * Prepare a card (like an ID card) where the player can see the main info about the company:

    * name, ticker, shares prize (updated with the grouth percentage, set to 0% at the beginning), available shares, risk, rent, inactive penalty, owner name, special properties. These informations are stored in the companies table.
  * Under the card there is another card whith the last five movements of the shares: only if the system sell or gain shares, not the name of the player who make the movement.
  * Under the movement card there is another card with the last five growth percentage.

## Portfolio page

**Goal:**

Implements the portfolio page where a player can see every info on him. Follow the instruction on "specs/openAPI.yaml" and REQ-F03 of "specs/Requirements.md". The path is GET /api/v1/{player_id}.

**Framework:** Laravel - directory manager_site

**Instructions:**

* Create PlayerController:
  * fetch the active player
  * the controller have to take every information about the player in the database and pass to the view.
  * information are:
    * capital, last movements, shares owned for each company with the relative current growth percentage; the company owned with the own percentage (calculated: shares owned on the total 1.000 shares), the growth percentage of the company, the rent, the risk and the inactive penalty.
* Create the Player view:
  * create four or more cards:
    * the first with the capital
    * the second with the last ten movements, you can see three movements and scrolling you can see the last ten
    * the third with the shares owned, set like a table: first field company, second shares for that company, third value of one share, last the growth percentage
    * last cards contains the information of the companies owned. One for each. If no companies are owned by the player, these cards must be invisible. By clicking in the card the player can go to the company page.
* Implements the test "manager_site/Feature/PlayerTest.php":
  * if data are received correctly send a 200 code.
  * if data are not correct send a 400 code.
  * if the player is not register send 401 code.
  * if the page not exists send 404 code.
* execute php artisan tests to verify everything compile correctly

## Holding dashboard card

**Goal:**

Update the holding card in the dashboard.

**Instructions:**
The card must contain only the names of the holdings, if the player is not partner of any holding there is the string "You are not a partner in any holding". If the player is not partner the card must be disabled: even if cliks the card do nothing. Vice versa, if partner, clicking the card opens a list of all the holdings of which he is a partner.

## Holdings page

**Goal:**

Implements the page to view the list of the holdings of which the player is a partner. Follow the instruction on "specs/openAPI.yaml" and REQ-F03 on "specs/Requirements.md". The path is GET /api/v1/{player_id}/holdings.

**Instructions:**

* Create the HoldingsController:
  * fetch the active player.
  * the controller must extract only few informations about the holdings which has the player as partner:
    * the capital, partners name, total shares owned, total nova token owned.
* Create a view holdings.dashboard:
  * the view is a vertical list of cards; each card contains the information, given by the controller, of only one holing, so there are as many cards as there are holdings
  * each card is structured in this way:
    * the first element, a little bigger than others, the capital, followed by partners name, total shares owned by the holding and total nova tokens owned by the holding.
  * by clicking in each card it opens a page where the player can see every detail of the holding

## Holding page

**Goal:**

Implements the page to view the detail of the holding. Follow the instruction on "specs/openAPI.yaml" and REQ-F03 on "specs/Requirements.md". The path is GET /api/v1/{player_id}/holdings/{holding_id}.

**Instructions:**

* Create the HoldingController:
  * fetch the active player.
  * the controller must extract every information about the selected holding.
* Create a view holdings.show:
  * the view is like the one of the portfolio. Create three or more cards:
    * the forst one with the capital
    * the second with the last ten movements, you can see three movements and scrolling you can see the last ten
    * the third with the shares owned, set like a table: first field company, second shares for that company, third value of one share, last the growth percentage
    * eventually more cards which contains the informations about the owned companies. One for each, If no companies are owned, these card must be invisible. By clicking the card, the player can go to the company page.

## News page

**Goal:**

Implements the page to view the list of the news. Follow the instruction on "specs/openAPI.yaml" and REQ-F03 on "specs/Requirements.md". The path is GET /api/v1/events.

**Instructions:**

* Create the NewsController:
  * fetch the active player
  * extract the news from the events table. If not created use something like a mockup, do not create the table yet
  * the page must be updated in real time when a new event is stored in the database.
* Create the view news:
  * each news must be a card. Each card is divided in two sections: title and description.
  * when arrive a new event, is shown as first
  * structure the page like last arrived, first shown.

## Ranking page

**Goal:**

Implements the ranking page where the player can see the situation of other players. Follow the instruction on "specs/openAPI.yaml" and REQ-F03 on "specs/Requirements.md". The path is GET /api/v1/ranking.

**Instructions:**

* Create the RankingController:
  * fetch the active player
  * the controller have to pick up from the database each player name, capital and total shares owned
  * must calculate the ranking on the capital
  * the page must be updated every turn.
* Create the ranking view:
  * a list of cards
  * each card shows is like a table:
    * first field the position
    * secondo field the player name (first and second must be a little bigger than others)
    * third field the total capital
    * fourth field the total shares owned


## Refactoring

**Goal 1:**

The model Holding.php must reflect the database entity. Now clean up Holding.php in Models. Rebuilt with only the necessary things. Follow the Table 3 - holdings in "specs/database.md".

**Goal 2:**

Create the model CompanyGrowthHistory.php and add each necessary method.

**Goal 3:**
Check the project manger_site to refactor. After having recreated Holding model and written the CompanyGrowthHistory.php model, refactor all the project to use the correct methods and names of Holding.php and CompanyGrowthHistory.php. Use this last model to complete the card which shows the last movement of the companies.

**Goal 4:**

Implements every test for each goal.
