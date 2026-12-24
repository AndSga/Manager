<?php

use Illuminate\Support\Facades\DB;

test('minigame effects migration seeds rewards and penalties with correct difficulties', function () {
    $effects = DB::table('minigame_effects');

    expect($effects->count())->toBe(40)
        ->and((clone $effects)->where('pool', 'reward')->count())->toBe(32)
        ->and((clone $effects)->where('pool', 'penalty')->count())->toBe(8)
        ->and((clone $effects)->where('pool', 'reward')->where('effect', 'money')->count())->toBe(27)
        ->and((clone $effects)->where('weight', '!=', 1)->count())->toBe(0)
        ->and((clone $effects)->where('value', 40)->where('effect', 'money')->value('min_difficulty'))->toBe('Easy')
        ->and((clone $effects)->where('value', 45)->where('effect', 'money')->value('min_difficulty'))->toBe('Medium')
        ->and((clone $effects)->where('value', 65)->where('effect', 'money')->value('min_difficulty'))->toBe('Hard')
        ->and((clone $effects)->where('value', 85)->where('effect', 'money')->value('min_difficulty'))->toBe('Very Hard');
});
