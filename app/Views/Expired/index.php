<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Panel Expired - <?= esc($message) ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #F8FAFC;
            background:
                radial-gradient(circle at 15% 15%, rgba(47, 128, 237, .30), transparent 42%),
                radial-gradient(circle at 85% 85%, rgba(167, 139, 250, .25), transparent 42%),
                linear-gradient(145deg, #050A14, #0B1220 55%, #0B1B3A);
        }
        .card {
            width: 100%;
            max-width: 560px;
            padding: 42px 30px 36px;
            text-align: center;
            border-radius: 24px;
            border: 1px solid rgba(96, 165, 250, .35);
            background: linear-gradient(160deg, rgba(11, 18, 32, .97), rgba(6, 11, 22, .97));
            box-shadow: 0 24px 70px rgba(0, 0, 0, .6), 0 0 45px rgba(47, 128, 237, .16);
        }
        .logo {
            width: 108px;
            height: 108px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid rgba(96, 165, 250, .75);
            box-shadow: 0 0 34px rgba(47, 128, 237, .45);
            margin-bottom: 18px;
        }
        .brand {
            letter-spacing: 4px;
            font-size: 13px;
            font-weight: 700;
            color: #7BB8FF;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        h1 {
            margin: 0 0 14px;
            font-size: clamp(24px, 6vw, 34px);
            line-height: 1.25;
            background: linear-gradient(90deg, #60A5FA, #A78BFA);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .message {
            margin: 0 0 10px;
            font-size: clamp(17px, 4.4vw, 21px);
            font-weight: 700;
            color: #F8FAFC;
        }
        .sub {
            margin: 0 0 28px;
            font-size: 14px;
            line-height: 1.65;
            color: #94A3B8;
        }
        .dm-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            border-radius: 999px;
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(135deg, #2F80ED, #7C3AED);
            box-shadow: 0 12px 32px rgba(47, 128, 237, .42);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .dm-btn:hover { transform: translateY(-2px); box-shadow: 0 16px 40px rgba(124, 58, 237, .5); }
        .dm-btn svg { width: 22px; height: 22px; flex: none; }
        .note {
            margin: 22px 0 0;
            font-size: 12px;
            color: #64748B;
        }
    </style>
</head>
<body>
    <main class="card">
        <img class="logo" src="<?= base_url('logo-ashish.jpg') ?>" alt="Ashish VIP Panel">
        <div class="brand">Ashish VIP Panel</div>
        <h1>Panel Expired</h1>
        <p class="message"><?= esc($message) ?></p>
        <p class="sub">
            30 din ki validity khatam ho gayi hai (<?= esc($expiresAt) ?>).<br>
            Panel renew ya buy karne ke liye owner ko DM karein.
        </p>
        <a class="dm-btn" href="https://t.me/<?= esc($contact, 'url') ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M21.94 4.18a1.5 1.5 0 0 0-1.53-.22L3.4 11.02c-.62.25-.96.82-.88 1.47.08.64.54 1.13 1.17 1.28l4.06.99 1.63 5.2c.17.55.66.94 1.24.94h.05c.59 0 1.09-.4 1.25-.97l.86-3.16 4.28 3.16c.27.2.6.31.93.31.2 0 .41-.04.6-.13.47-.21.78-.65.83-1.16l2.04-13.13c.06-.42-.12-.83-.48-1.1Z"/>
            </svg>
            DM @<?= esc($contact) ?>
        </a>
        <p class="note">Contact: @<?= esc($contact) ?></p>
        <p class="note">Telegram par automatic redirect ho raha hai&hellip; <span id="redirect-count">7</span>s</p>
    </main>
    <script>
        (function () {
            var contact = <?= json_encode($contact) ?>;
            var remaining = 7;
            var label = document.getElementById('redirect-count');
            var timer = setInterval(function () {
                remaining--;
                if (label) label.textContent = remaining;
                if (remaining <= 0) {
                    clearInterval(timer);
                    window.location.href = 'https://t.me/' + contact;
                }
            }, 1000);
        })();
    </script>
</body>
</html>
