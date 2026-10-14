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

## Refactoring routes

Refactor the route files based on specs/openAPI.yaml:

* Clean "manager_site/routes/api.php":
  * Delete all existing routes and leave the file completely empty.

* Update "manager_site/routes/web.php" with the correct routes in "specs/openAPI.yaml"

Constraint:
Update ONLY the route files ("routes/api.php" and "routes/web.php"). Do not modify, create, or update any Blade views or controllers in this step. Use basic closures or placeholder callbacks if controllers do not exist yet.

## Lobby

**Goal:**

Implements the Lobby where players can see the game code and if they are correctly registered. Follow the instruction in "specs/openAPI.yaml" and REQ-F00 in "specs/Requirements.md". The path is GET "/lobby".

**Instructions:**

* Create the LobbyController:
  * At each open, for first it have to create the game instance in the db:
    * the code is a casual string of six numbers.
    * the status set in "LOBBY"
* Create the views.lobby:
  * Every time a player registers himself, in the page must display tha name.
    * all the names are displayed at the same time.
  * each player is a card which displays the name of him.
  * in top of the view there are the name of the game "Manager Live" and the code of the game.
  * Contains a button that send the HTTP request to PSOT "/lobby/start":
    * redirect the main screen to the mainPage view.

## Player Lobby

**Goal:**

Implements the Player Lobby where the player can see the capital received. Follow the instructions on "specs/openAPI.yaml" and REQ-F01 on "specs/Requiremens.md". The path is GET "/playerLobby".

**Instructions:**

* Create the PlayerLobbyController:
  * select player's name and capital
* Create views.playerLobby:
  * show a card with the name and the received capital
  * the player do not have any ways to proceed
  * the player will be redirected to "/dashboard" via JS when the admin select the submit button in the lobby.

## News section

**Goal:**

The News section shows the events and the notifications. Follow the instruction of REQ-F05 in "specs/Requirements.md".

**Instructions:**

* Update the NewsController:
  * fetch the player
  * has to select every event on events table
* In the view.news:
  * each news (event or notification) must be a card with two sections: title and description.
  * only the notifications must be clickable.
  * the view is a scroll view.
  * every player can see the events
  * only the receiver can see "BUY_REQUEST" notifications
  * every player can see "SELL_PROPOSAL" notifications
  * has filters:
    * news type: event/notification
    * notification type

## Notifications

**Goal:**

Implements the Notification mechanism. It is a part of the News section. Follow the instruction on REQ-F05 of "specs/Requirements.md".

**Instructions:**

* Create the NotificationController:
  * fetch the player
  * the controller has to select only the pending notifications.
  * based on the type these notification should be filtered differently for each player
    * only the receiver can see "BUY_REQUEST" notifications
    * every player can see "SELL_PROPOSAL" notifications
* In the view.news:
  * when a notification is clicked, opens a pop-up with every detail (JSON object "details")
  * in case of "BUY_REQUEST" there are two buttons "Accept", "Decline"
    * these button could be active or inactive, based on the reader.

## Operations page

**Goal:**

Implements the operations page where players can buy or sell shares. Follow the instructions on "specs/openAPI.yaml" and REQ-F06 on "specs/Requirements.md".

**Instructions:**

* Update the views.shares_movement:
  * players can choose if buying from the system or from other players/holdings
    * in case of players or holdings the player do not complete the operation, the system sends a notification
    * in case of system, if shares are available, the purchase will be complete (path "/operations/buying")
  * player can choose if selling to the system or propose to other players
    * the player can only sell owned shares
    * if selling to the system the sale will complete directly
    * if selling to other players, the system will send a notification to other players
    * in case of sell proposal to other players the price can be changed
    * in case of selling to the system, the price is established by the system (the price stored, actual price of the shares)

## Holdings creation page

**Goal:**

Implements the holding creation page, there players can ask to other players if they want to participate as partner. Follow the instructions on "specs/openAPI.yaml" and REQ-F09 in "specs/Requirements.md". The path is POST /holdings/new

**Instructions:**

* Update web.php with the new route and update the dashboard view.
* Update the HoldingController:
  * select all the players and each capital
  * select the holdings already created to verify the rule:
    * two holdings can have only one partner in common
  * send the nootification to the chosen player to be partners
  * the holdings can be created only if each chosen player accepts the partnership
* Update the new_holding view:
  * graphics can remain the same.
  * update each selects to follow the rules
  * the select must be at least two, for a maximum of four
    * the visible selects must be one more than the completed once
    * same of the number fields to insert the capital and the linked owning precentage
  * clicking the button the creation passes in the waiting status, and send the notification to the chosen players

## Transactions

**Goal:**

Implements the mechanism to store the transactions. Follow paths /operations/buy and /operations/sell in "specs/openAPI.yaml".

**Instructions:**

* Update BuySharesController and SellSharesController
  * if the target_type is "SYSTEM" creates the transaction instance
  * if the target_type is "PLAYER" or "HOLDING" create the notification instance
    * in this case create only the notification, not the transaction

## Notification response

**Goal:**

Implements the mechanism to the notifications response. Follow the instructions in "specs/openAPI.yaml" and REQ-F10 in "specs/Requirements.yaml". Paths are POST /news/accept and POST /new/deny.

**Instructions:**

* Create the AcceptTradeController:
  * send a notification, without buttons to respond, with the outcome
  * extract each details using the "notification_id"
  * create the transaction instance with the extracted details
* Create the DenyTradeController:
  * send the notification, withoud buttons to respond, with the outcome
  * do not creating the transaction
* HoldingPartnershipController:
  * extract any partner from the request
    * check the answer of each
  * if all the answer ar positive ("Accepted") create the instance in holdings and holding_members
    * extract the informations using "notification_id"
    * send to each partner a notification with the outcome, no button to respond
  * if at least one partner denies
    * do not create the instance in holdings and holding_members
    * send a notification to each partner with the outcome
* Create the ProposalController:
  * extract the information of the "SELL_PROPOSAL" from the notification
  * send to the form in the /operations view and complete the fields with the correct values

## Ranking calculation

**Goal:**

Implements the mechanic to calculate the ranking.

**Instructions:**

* Update the RankingController:
  * select the capital and any share with the current price and the number
  * to calculate the rank of each player the system have to sum the capital and the total value of the shares:
    * capital = €1.000.000
    * shares:
      * V - 10 - unit price €1.500, total = 10 x 1.500
      * MA - 15 - unit price €1.000, total = 15 x 1.000
      * AAPL - 20 - unit price €2.500, total = 20 x 2.500
    * total assets = 1.000.000 + (10 x 1.500) + (15 x 1.000) + (20 x 2.500)
  * higher is the total assets value, higher is the ranking position
* The ranking view:
  * for each player must be shown the position, the name, the capital and the total number of shares owned
  * do not show the total assets value
