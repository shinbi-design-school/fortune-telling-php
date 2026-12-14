
<?php

function getMessage($result) {

    $messages = [
        '大吉' => '何をしても物事がうまく進みそう!絶好調の運気に乗って、新しいことにも積極的に挑戦してみよう!【今日の歌：HOT LIMIT / T.M.Revolution】',

        '吉' => '思いがけないチャンスや素敵な出会いが待っているかも!いつもより少しだけ周囲に目を向けてみよう!【今日の歌：Lovers / sumika】',

        '中吉' => '小さな幸せがあちこちに見つかりそう!何気ない出来事にも目を向けて、今日という一日を楽しもう!【今日の歌：Love me, Love you / Mrs. GREEN APPLE】',

        '小吉' => '大きな変化はなくても、それが何よりの幸せ。焦らず自分のペースで、のんびり過ごしてみよう!【今日の歌：SUN / 星野源】',

        '凶' => '思い通りにいかないことがあるかも。でも大丈夫！そんな日こそ落ち着いて、一つずつ乗り越えていこう！【今日の歌：フィクション / sumika】',

        '大凶' => '今日は少し空回りしてしまうかも。無理に頑張らなくても大丈夫！好きなことをして気分を切り替え、明日に備えよう！【今日の歌：イロトリドリ / ゆず】'
    ];

    return $messages[$result] ?? '今日も素敵な一日になりますように！';
}


// =====================================
// JavaScript・CSSによる運勢別演出
// =====================================

echo <<<'HTML'

<style>

/* メッセージの登場演出 */
.fortune-message-effect {
    animation: messageAppear 1.2s ease;
}

@keyframes messageAppear {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* エフェクト用キャンバス */
#fortune-effect {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 99999;
}

</style>


<script>

document.addEventListener('DOMContentLoaded', function() {

    // =================================
    // ① 運勢ごとの色設定
    // =================================

    const colors = {

        '大吉': {
            text: '#D9A72E',
            bg: '#FFF8E5',
            particles: ['#FFD700', '#FFF2A6', '#FFC107', '#FFFFFF']
        },

        '吉': {
            text: '#E85B68',
            bg: '#FFF0F1',
            particles: ['#FF8FA3', '#FFC0CB', '#FFB7C5', '#FFFFFF']
        },

        '中吉': {
            text: '#EF9B38',
            bg: '#FFF5E9',
            particles: ['#FFB347', '#FFD166', '#FFE4A3', '#FFFFFF']
        },

        '小吉': {
            text: '#58A77A',
            bg: '#EDFAF1',
            particles: ['#76C893', '#95D5B2', '#B7E4C7', '#FFFFFF']
        },

        '凶': {
            text: '#568BCB',
            bg: '#EDF5FF',
            particles: ['#80BFFF', '#A8D8FF', '#C5E7FF', '#FFFFFF']
        },

        '大凶': {
            text: '#8064A9',
            bg: '#F5F0FA',
            particles: ['#A78BFA', '#C4B5FD', '#DDD6FE', '#FFFFFF']
        }

    };


    // =================================
    // ② index.phpから運勢を取得
    // =================================

    const paragraphs = document.querySelectorAll('p');

    let result = '';

    paragraphs.forEach(function(p) {

        if (p.textContent.includes('結果:')) {

            result = p.textContent
                .replace('結果:', '')
                .trim();

        }

    });

    const color = colors[result];

    if (!color) {
        return;
    }


    // =================================
    // ③ 背景色・文字色を変更
    // =================================

    document.body.style.backgroundColor = color.bg;
    document.body.style.transition = 'background-color 1s ease';

    const resultParagraph = Array.from(paragraphs).find(
        p => p.textContent.includes('結果:')
    );

    if (resultParagraph) {

        resultParagraph.style.color = color.text;
        resultParagraph.style.fontSize = '32px';
        resultParagraph.style.fontWeight = 'bold';

        resultParagraph.classList.add('fortune-message-effect');

    }


    // メッセージにも登場演出
    const messageParagraph = paragraphs[paragraphs.length - 1];

    if (messageParagraph) {
        messageParagraph.classList.add('fortune-message-effect');
    }


    // =================================
    // ④ キャンバスを作成
    // =================================

    const canvas = document.createElement('canvas');

    canvas.id = 'fortune-effect';

    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');

    let width;
    let height;

    function resize() {

        const dpr = Math.min(
            window.devicePixelRatio || 1,
            2
        );

        width = window.innerWidth;
        height = window.innerHeight;

        canvas.width = width * dpr;
        canvas.height = height * dpr;

        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    }

    resize();

    window.addEventListener('resize', resize);


    // =================================
    // ⑤ 粒子を生成
    // =================================

    const particles = [];

    const particleCount = result === '大吉' ? 120 : 65;

    for (let i = 0; i < particleCount; i++) {

        particles.push({

            x: Math.random() * width,

            y: Math.random() * height,

            size: Math.random() * 5 + 2,

            speed: Math.random() * 1.5 + 0.7,

            rotation: Math.random() * 360,

            rotateSpeed: Math.random() * 3 - 1.5,

            color: color.particles[
                Math.floor(Math.random() * color.particles.length)
            ],

            alpha: Math.random() * 0.5 + 0.4

        });

    }


    // =================================
    // ⑥ 星の描画（大吉・大凶）
    // =================================

    function drawStar(p) {

        ctx.save();

        ctx.translate(p.x, p.y);

        ctx.rotate(p.rotation * Math.PI / 180);

        ctx.globalAlpha = p.alpha;

        ctx.fillStyle = p.color;

        ctx.shadowBlur = 12;

        ctx.shadowColor = p.color;

        ctx.beginPath();

        for (let i = 0; i < 10; i++) {

            const radius = i % 2 === 0
                ? p.size
                : p.size / 2;

            const angle = Math.PI * i / 5;

            const x = Math.cos(angle) * radius;
            const y = Math.sin(angle) * radius;

            if (i === 0) {
                ctx.moveTo(x, y);
            } else {
                ctx.lineTo(x, y);
            }

        }

        ctx.closePath();
        ctx.fill();

        ctx.restore();

    }


    // =================================
    // ⑦ 紙吹雪（大吉）
    // =================================

    function drawConfetti(p) {

        ctx.save();

        ctx.translate(p.x, p.y);

        ctx.rotate(p.rotation * Math.PI / 180);

        ctx.globalAlpha = p.alpha;

        ctx.fillStyle = p.color;

        ctx.fillRect(
            -p.size / 2,
            -p.size / 2,
            p.size,
            p.size * 1.8
        );

        ctx.restore();

    }


    // =================================
    // ⑧ 桜の花びら（吉）
    // =================================

    function drawPetal(p) {

        ctx.save();

        ctx.translate(p.x, p.y);

        ctx.rotate(p.rotation * Math.PI / 180);

        ctx.globalAlpha = p.alpha;

        ctx.fillStyle = p.color;

        ctx.beginPath();

        ctx.ellipse(
            0, 0,
            p.size,
            p.size * 1.8,
            0,
            0,
            Math.PI * 2
        );

        ctx.fill();

        ctx.restore();

    }


    // =================================
    // ⑨ 光の粒子（中吉）
    // =================================

    function drawLight(p) {

        ctx.save();

        ctx.globalAlpha = p.alpha;

        ctx.fillStyle = p.color;

        ctx.shadowBlur = 15;

        ctx.shadowColor = p.color;

        ctx.beginPath();

        ctx.arc(
            p.x,
            p.y,
            p.size,
            0,
            Math.PI * 2
        );

        ctx.fill();

        ctx.restore();

    }


    // =================================
    // ⑩ 葉っぱ（小吉）
    // =================================

    function drawLeaf(p) {

        ctx.save();

        ctx.translate(p.x, p.y);

        ctx.rotate(p.rotation * Math.PI / 180);

        ctx.globalAlpha = p.alpha;

        ctx.fillStyle = p.color;

        ctx.beginPath();

        ctx.ellipse(
            0, 0,
            p.size,
            p.size * 2,
            Math.PI / 4,
            0,
            Math.PI * 2
        );

        ctx.fill();

        ctx.restore();

    }


    // =================================
    // ⑪ 雨粒（凶）
    // =================================

    function drawRain(p) {

        ctx.save();

        ctx.globalAlpha = p.alpha * 0.7;

        ctx.strokeStyle = p.color;

        ctx.lineWidth = 1.5;

        ctx.beginPath();

        ctx.moveTo(p.x, p.y);

        ctx.lineTo(
            p.x - 2,
            p.y + p.size * 4
        );

        ctx.stroke();

        ctx.restore();

    }


    // =================================
    // ⑫ 常時アニメーション
    // =================================

    function animate() {

        ctx.clearRect(0, 0, width, height);

        particles.forEach(function(p) {

            // 運勢ごとの動き
            switch (result) {

                case '大吉':
                    p.y += p.speed * 1.4;
                    p.x += Math.sin(p.y / 30) * 0.8;
                    break;

                case '吉':
                    p.y += p.speed;
                    p.x += Math.sin(p.y / 25) * 1.5;
                    break;

                case '中吉':
                    p.y += p.speed * 0.5;
                    p.x += Math.sin(Date.now() / 500 + p.y) * 0.5;
                    break;

                case '小吉':
                    p.y += p.speed * 0.7;
                    p.x += Math.sin(p.y / 35) * 1.8;
                    break;

                case '凶':
                    p.y += p.speed * 2.5;
                    p.x -= 0.5;
                    break;

                case '大凶':
                    p.y += p.speed * 0.4;
                    p.x += Math.sin(Date.now() / 700 + p.y) * 0.6;
                    break;

            }

            p.rotation += p.rotateSpeed;

            // 画面下に到達したら上に戻す
            if (p.y > height + 30) {

                p.y = -30;

                p.x = Math.random() * width;

            }

            // 左右の画面外に出た場合
            if (p.x < -30) {
                p.x = width + 20;
            }

            if (p.x > width + 30) {
                p.x = -20;
            }


            // 運勢ごとの描画
            switch (result) {

                case '大吉':

                    if (p.size > 4) {
                        drawStar(p);
                    } else {
                        drawConfetti(p);
                    }

                    break;

                case '吉':
                    drawPetal(p);
                    break;

                case '中吉':
                    drawLight(p);
                    break;

                case '小吉':
                    drawLeaf(p);
                    break;

                case '凶':
                    drawRain(p);
                    break;

                case '大凶':
                    drawStar(p);
                    break;

            }

        });

        // 終了条件を設けず、常に継続
        requestAnimationFrame(animate);

    }

    animate();

});

</script>

HTML;
