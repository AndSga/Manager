<?php

use App\Models\Company;
use App\Models\Notification;
use App\Models\Player;

test('buy/sell notifications differentiate and render only the 5 required fields', function () {
    $sender = Player::create(['name' => 'BuyerMario', 'capital' => 2000000]);
    $receiver = Player::create(['name' => 'SellerLuigi', 'capital' => 1000000]);
    $company = Company::create([
        'name' => 'Acme Corporation',
        'ticker' => 'ACME',
        'description' => 'Acme description',
        'shares_value' => 120,
    ]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto quote Acme',
        'details' => [
            'company_id' => $company->id,
            'company_name' => $company->name,
            'quantity' => 25,
            'price' => 120,
            'total_price' => 3000,
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'arbitrary_extra_key' => 'ShouldNotAppear',
        ],
    ]);

    $response = $this->withSession(['player_id' => $receiver->id])
        ->get('/news');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Verify presence of notification and differentiation structure
    expect($content)->toContain('Richiesta di acquisto quote Acme');

    // In openNotificationModal JS: verify the 5 required buy/sell fields are defined
    expect($content)->toContain("{ label: 'Tipo', value: typeLabel, field: 'type' }")
        ->and($content)->toContain("{ label: 'Mittente', value: senderName, field: 'sender' }")
        ->and($content)->toContain("{ label: 'Azienda', value: companyName, field: 'company' }")
        ->and($content)->toContain("{ label: 'Numero quote', value: sharesCount, field: 'shares' }")
        ->and($content)->toContain("{ label: 'Prezzo unitario', value: unitPrice, field: 'unit_price' }");

    // Verify extra keys loop is NOT present
    expect($content)->not->toContain('knownKeys')
        ->and($content)->not->toContain('Totale Operazione')
        ->and($content)->not->toContain('Stato Notifica');
});

test('holding partnership notifications differentiate and render only the 6 required fields', function () {
    $creator = Player::create(['name' => 'CreatorMario', 'capital' => 2000000]);
    $partner1 = Player::create(['name' => 'PartnerPeach', 'capital' => 1500000]);
    $partner2 = Player::create(['name' => 'PartnerYoshi', 'capital' => 1000000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
        'sender_type' => 'PLAYER',
        'sender_id' => $creator->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $partner1->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Costituzione Holding Mushroom Kingdom',
        'details' => [
            'proposal_id' => 'prop_99999',
            'holding_name' => 'Mushroom Holdings',
            'creator_id' => $creator->id,
            'creator_name' => $creator->name,
            'contributed_capital' => 50000,
            'total_capital' => 200000,
            'partners' => [
                ['player_id' => $creator->id, 'name' => 'CreatorMario', 'contributed_capital' => 100000],
                ['player_id' => $partner1->id, 'name' => 'PartnerPeach', 'contributed_capital' => 50000],
                ['player_id' => $partner2->id, 'name' => 'PartnerYoshi', 'contributed_capital' => 50000],
            ],
            'extra_field' => 'ExcludedData',
        ],
    ]);

    $response = $this->withSession(['player_id' => $partner1->id])
        ->get('/news');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Verify holding partnership card is visible
    expect($content)->toContain('Costituzione Holding Mushroom Kingdom')
        ->and($content)->toContain('Partnership Holding');

    // In openNotificationModal JS: verify the 6 required holding partnership fields are defined
    expect($content)->toContain("{ label: 'Tipo', value: 'Partnership Holding', field: 'type' }")
        ->and($content)->toContain("{ label: 'Mittente', value: senderName, field: 'sender' }")
        ->and($content)->toContain("{ label: 'Capitale conferito destinatario', value: contributedCap, field: 'contributed_capital' }")
        ->and($content)->toContain("{ label: 'Partner', value: partnerNames, field: 'partners' }")
        ->and($content)->toContain("{ label: 'Capitale totale', value: totalCap, field: 'total_capital' }")
        ->and($content)->toContain("{ label: 'Nome', value: holdingName, field: 'name' }");
});

test('news page provides dedicated filter button for HOLDING_PARTNERSHIP notifications', function () {
    $player = Player::create(['name' => 'FilterCheckPlayer', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);
    $response->assertSee('data-notif-filter="HOLDING_PARTNERSHIP"', false);
    $response->assertSee('Partnership Holding');
});
