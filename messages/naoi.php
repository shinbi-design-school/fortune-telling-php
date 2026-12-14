<?php

function getMessage($result) {
    $messages = [
        '大吉' => '" HTTP 200 OK. "【大吉】LUCK 100% - PERFECT!!!',
        '吉'   => '" HTTP 200 OK. "【吉】LUCK 80% - VERY NICE!',
        '中吉' => '" HTTP 200 OK. "【中吉】LUCK 60% - GOOD DAY!',
        '小吉' => '" HTTP 200 OK. "【小吉】LUCK 40% - NOT BAD!',
        '凶'   => '" HTTP 404 NOT FOUND! "【凶】LUCK NOT FOUND...',
        '大凶' => '" HTTP 500 SERVER ERROR!! "【大凶】LUCK SYSTEM CRASHED!!!'
    ];
    return $messages[$result];
}