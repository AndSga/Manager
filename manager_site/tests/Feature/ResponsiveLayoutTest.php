<?php

use App\Models\Player;

test('external css and js asset files exist in resources and public folders', function () {
    $resourceCss = resource_path('css/app.css');
    $resourceJs = resource_path('js/app.js');
    $publicCss = public_path('css/app.css');
    $publicJs = public_path('js/app.js');

    expect(file_exists($resourceCss))->toBeTrue();
    expect(file_exists($resourceJs))->toBeTrue();
    expect(file_exists($publicCss))->toBeTrue();
    expect(file_exists($publicJs))->toBeTrue();
});

test('app.css contains mobile responsive media queries and layout definitions', function () {
    $cssContent = file_get_contents(resource_path('css/app.css'));

    // Responsive breakpoints
    expect($cssContent)->toContain('@media (max-width: 768px)');
    expect($cssContent)->toContain('@media (max-width: 480px)');

    // Fluid / mobile-friendly styling rules preventing overlaps
    expect($cssContent)->toContain('grid-template-columns: 1fr');
    expect($cssContent)->toContain('word-break: break-word');
    expect($cssContent)->toContain('.table-responsive');
    expect($cssContent)->toContain('.global-notification-overlay');
});

test('app.js contains notification overlay and auto-dismiss logic', function () {
    $jsContent = file_get_contents(resource_path('js/app.js'));

    expect($jsContent)->toContain('showNotificationOverlay');
    expect($jsContent)->toContain('dismissNotificationOverlay');
    expect($jsContent)->toContain('3000'); // 3 seconds timeout
    expect($jsContent)->toContain('/notifications/check-overlay');
});

test('views include external stylesheet, script, and mobile viewport meta tag', function () {
    $player = Player::create(['name' => 'ResponsiveTestUser', 'capital' => 1000000]);

    $viewsToCheck = ['/dashboard', '/news', '/operations', '/ranking'];

    foreach ($viewsToCheck as $uri) {
        $response = $this->withSession(['player_id' => $player->id])->get($uri);

        $response->assertStatus(200);
        $response->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1.0">', false);
        $response->assertSee('/css/app.css');
        $response->assertSee('/js/app.js');
    }
});
