<?php

use App\Models\Player;

test('news page renders notification modal with scrollable view structure', function () {
    $player = Player::create([
        'name' => 'ModalTestPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);

    // Modal structure exists
    $response->assertSee('id="notificationModal"', false);
    $response->assertSee('class="modal-overlay"', false);
    $response->assertSee('class="modal-box"', false);
    $response->assertSee('class="modal-header"', false);
    $response->assertSee('class="modal-body"', false);
    $response->assertSee('class="modal-actions"', false);
    $response->assertSee('id="modalDetailsGrid"', false);
});

test('notification modal styles define a scrollable view with bounded height', function () {
    $player = Player::create([
        'name' => 'ModalStylePlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Verify modal overlay has overflow handling
    expect($content)->toContain('.modal-overlay')
        ->and($content)->toContain('overflow-y: auto');

    // Verify modal box has bounded viewport height and flex column layout
    expect($content)->toContain('.modal-box')
        ->and($content)->toContain('max-height: 85vh')
        ->and($content)->toContain('flex-direction: column');

    // Verify modal body is the designated scrolling view
    expect($content)->toContain('.modal-body')
        ->and($content)->toContain('flex: 1 1 auto')
        ->and($content)->toContain('overscroll-behavior: contain');

    // Verify pinned header and action buttons
    expect($content)->toContain('flex-shrink: 0');
});

test('notification modal includes responsive scrolling styles for mobile screens', function () {
    $player = Player::create([
        'name' => 'MobileModalPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Mobile media query handles modal box and body heights
    expect($content)->toContain('@media (max-width: 768px)')
        ->and($content)->toContain('max-height: 92vh')
        ->and($content)->toContain('max-height: calc(92vh - 130px)');
});
