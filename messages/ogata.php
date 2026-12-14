<?php

function getMessage($result) {
    $messages = [
        '大吉' => '最強の一日。絶対にいいことがあります。 [今日の歌: Jump Around（ハウスオブペイン）]',
        '吉'   => 'ちょい熱になるでしょう。[今日の歌: Really Into You（アラウンド・ザ・ウェイ）]',
        '中吉' => 'まあまチャンスあり。仲間との協力がカギです。[今日の歌: I’ll Be Missing You（パフ・ダディ）]',
        '小吉' => 'マイペースで。小さな成功を掴もう。[今日の歌: チェンジズ（2Pac）]',
        '凶'   => '思い通りにいかなくても、笑顔で。[今日の歌: Gangsta’s Paradise（クーリオ）]',
        '大凶' => '今日は試練の日。次へ切り替えよう。[今日の歌: The Next Episode（ドクター・ドレー）]'
    ];
    return $messages[$result];
}