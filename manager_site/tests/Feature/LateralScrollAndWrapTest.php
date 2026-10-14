<?php

use App\Models\Player;

test('app.css prevents entire page from scrolling laterally and restricts lateral scroll strictly to cards and tables', function () {
    $cssContent = file_get_contents(resource_path('css/app.css'));

    // 1. Entire page must not scroll laterally
    expect($cssContent)->toMatch('/html,\s*body\s*\{[^}]*overflow-x:\s*hidden\s*!important/s');

    // 2. Elements wrap/move down instead of pushing page width
    expect($cssContent)->toContain('flex-wrap: wrap !important;');
    expect($cssContent)->toContain('word-break: break-word;');

    // 3. Tables scroll laterally
    expect($cssContent)->toMatch('/\.table-responsive\s*\{[^}]*overflow-x:\s*auto\s*!important/s');

    // 4. Cards scroll laterally
    expect($cssContent)->toContain('.card');
    expect($cssContent)->toContain('.ranking-card');
    expect($cssContent)->toContain('.movement-card');
    expect($cssContent)->toContain('overflow-x: auto;');
});

test('public/css/app.css contains root lateral scroll prevention and element wrapping rules', function () {
    $publicCss = file_get_contents(public_path('css/app.css'));

    expect($publicCss)->toContain('overflow-x: hidden !important');
    expect($publicCss)->toContain('flex-wrap: wrap !important');
    expect($publicCss)->toContain('overflow-x: auto !important');
});

test('all blade view files prevent page-level lateral scroll and include app.css', function () {
    $bladeFiles = glob(resource_path('views/**/*.blade.php'));
    $bladeFiles = array_merge($bladeFiles, glob(resource_path('views/*.blade.php')));

    // Filter out partials or includes like notification_overlay, shares_movement
    $viewsToVerify = array_filter($bladeFiles, function ($file) {
        $basename = basename($file);

        return ! in_array($basename, ['notification_overlay.blade.php', 'shares_movement.blade.php']);
    });

    foreach ($viewsToVerify as $viewFile) {
        $content = file_get_contents($viewFile);

        // Every main view must include app.css
        expect($content)->toContain('/css/app.css');

        // Every main view must prevent page lateral scrolling
        expect($content)->toMatch('/overflow-x:\s*hidden\s*!important/');
    }
});

test('key application routes render without lateral page scrolling and allow card/table lateral scrolling', function () {
    $player = Player::create([
        'name' => 'ScrollWrapTester',
        'capital' => 1500000,
    ]);

    $routes = [
        '/dashboard',
        '/CompaniesDashboard',
        '/news',
        '/operations',
        '/ranking',
        "/players/{$player->id}",
        "/players/{$player->id}/holdings",
        '/newHoldings',
    ];

    foreach ($routes as $route) {
        $response = $this->withSession(['player_id' => $player->id])->get($route);

        $response->assertStatus(200);
        $response->assertSee('/css/app.css');

        $html = $response->getContent();

        // Ensure page prevents horizontal overflow
        expect($html)->toContain('overflow-x: hidden !important');
    }
});
