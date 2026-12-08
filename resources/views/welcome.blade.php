<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Give every table a simple QR menu and a smoother way to order with QR Food Menu.">
    <meta name="theme-color" content="#f8f7f2">
    <title>QR Food Menu | A simpler way to order</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <style>
        :root {
            --ink: #17241d;
            --muted: #627068;
            --green: #1c704f;
            --green-dark: #15583d;
            --mint: #e7f2e9;
            --cream: #f8f7f2;
            --line: #e7e9e3;
            --orange: #e7a65a;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            color: var(--ink);
            background: #fff;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .site-shell {
            width: min(1160px, calc(100% - 48px));
            margin: 0 auto;
        }

        .skip-link {
            position: absolute;
            left: 16px;
            top: -60px;
            z-index: 10;
            padding: 10px 14px;
            border-radius: 8px;
            color: white;
            background: var(--ink);
        }

        .skip-link:focus { top: 12px; }

        .site-header {
            position: relative;
            z-index: 2;
            border-bottom: 1px solid rgba(23, 36, 29, .07);
            background: rgba(248, 247, 242, .88);
        }

        .nav-row {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--ink);
            font-size: 17px;
            font-weight: 750;
            letter-spacing: -.04em;
            text-decoration: none;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: #fff;
            background: var(--green);
            font-size: 19px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .nav-login {
            padding: 10px 14px;
            color: var(--ink);
            font-size: 14px;
            font-weight: 650;
            text-decoration: none;
        }

        .button {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 19px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .button:hover { transform: translateY(-2px); }

        .button-primary {
            color: #fff;
            background: var(--green);
            box-shadow: 0 8px 18px rgba(28, 112, 79, .16);
        }

        .button-primary:hover {
            color: #fff;
            background: var(--green-dark);
            box-shadow: 0 11px 22px rgba(28, 112, 79, .22);
        }

        .button-outline {
            border-color: #d7ded7;
            color: var(--ink);
            background: #fff;
        }

        .button-outline:hover { color: var(--green-dark); background: #f4f8f3; }

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(231, 166, 90, .13), transparent 30%),
                var(--cream);
        }

        .hero-grid {
            min-height: 600px;
            display: grid;
            grid-template-columns: 1.04fr .96fr;
            align-items: center;
            gap: 64px;
            padding-top: 70px;
            padding-bottom: 76px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 21px;
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--orange);
            box-shadow: 0 0 0 4px rgba(231, 166, 90, .18);
        }

        h1, h2, h3, p { margin-top: 0; }

        .hero h1 {
            max-width: 650px;
            margin-bottom: 21px;
            font-size: clamp(42px, 5.2vw, 66px);
            font-weight: 780;
            letter-spacing: -.065em;
            line-height: 1.04;
        }

        .hero h1 span { color: var(--green); }

        .hero-copy {
            max-width: 525px;
            margin-bottom: 29px;
            color: var(--muted);
            font-size: 17px;
            line-height: 1.75;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 23px;
        }

        .hero-note {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            color: #66746b;
            font-size: 12px;
            font-weight: 600;
        }

        .hero-note span { display: inline-flex; align-items: center; gap: 6px; }
        .hero-note i { color: var(--green); }

        .preview-wrap {
            position: relative;
            min-height: 445px;
            display: grid;
            place-items: center;
        }

        .preview-orbit {
            position: absolute;
            width: 405px;
            height: 405px;
            border: 1px solid rgba(28, 112, 79, .13);
            border-radius: 50%;
        }

        .preview-orbit::before,
        .preview-orbit::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(28, 112, 79, .09);
            border-radius: 50%;
        }

        .preview-orbit::before { inset: 23px; }
        .preview-orbit::after { inset: 48px; }

        .menu-preview {
            position: relative;
            z-index: 1;
            width: min(100%, 375px);
            padding: 20px;
            border: 1px solid rgba(23, 36, 29, .08);
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 28px 75px rgba(30, 55, 42, .16);
            transform: rotate(2deg);
        }

        .preview-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .preview-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .preview-logo {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: #fff;
            background: #274c37;
        }

        .preview-brand strong { display: block; font-size: 13px; }
        .preview-brand small { color: #88948b; font-size: 10px; }
        .table-tag { padding: 6px 9px; border-radius: 20px; color: var(--green); background: var(--mint); font-size: 10px; font-weight: 750; }
        .preview-heading { margin: 0 0 12px; font-size: 18px; font-weight: 750; letter-spacing: -.04em; }

        .preview-categories {
            display: flex;
            gap: 7px;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .preview-categories span {
            flex: 0 0 auto;
            padding: 6px 10px;
            border: 1px solid #e8ece8;
            border-radius: 20px;
            color: #68756c;
            font-size: 9px;
        }

        .preview-categories span:first-child { border-color: var(--green); color: #fff; background: var(--green); }

        .preview-dish {
            display: grid;
            grid-template-columns: 65px 1fr auto;
            align-items: center;
            gap: 11px;
            padding: 11px 0;
            border-top: 1px solid #f0f1ed;
        }

        .dish-art {
            width: 65px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: #fff;
            font-size: 23px;
        }

        .dish-art-one { background: linear-gradient(140deg, #edb16f, #a95235); }
        .dish-art-two { background: linear-gradient(140deg, #99b678, #365f48); }
        .dish-art-three { background: linear-gradient(140deg, #e6a184, #9b4e45); }
        .dish-copy strong { display: block; margin-bottom: 4px; font-size: 11px; }
        .dish-copy small { color: #89938b; font-size: 9px; }
        .dish-price { color: var(--ink); font-size: 11px; font-weight: 750; }

        .preview-order {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 9px;
            padding: 12px 13px;
            border-radius: 12px;
            color: #fff;
            background: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .preview-order span:last-child { opacity: .8; font-size: 9px; font-weight: 600; }

        .floating-note {
            position: absolute;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border: 1px solid rgba(23, 36, 29, .07);
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(30, 55, 42, .12);
            font-size: 11px;
            font-weight: 700;
        }

        .floating-note i { color: var(--green); font-size: 18px; }
        .floating-note small { display: block; margin-top: 2px; color: #829087; font-size: 9px; font-weight: 500; }
        .note-top { top: 50px; right: -2px; }
        .note-bottom { bottom: 56px; left: -9px; }

        .trust-strip { border-bottom: 1px solid var(--line); background: #fff; }
        .trust-inner {
            min-height: 90px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }

        .trust-label { color: #7d8981; font-size: 12px; font-weight: 650; }
        .trust-point { display: flex; align-items: center; gap: 9px; color: #34453a; font-size: 13px; font-weight: 700; }
        .trust-point i { color: var(--green); font-size: 17px; }

        .section { padding: 96px 0; }
        .section-soft { background: #fbfcf9; }
        .section-heading { max-width: 650px; margin: 0 auto 46px; text-align: center; }
        .section-kicker { margin-bottom: 12px; color: var(--green); font-size: 11px; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
        .section-heading h2 { margin-bottom: 14px; font-size: clamp(30px, 4vw, 44px); font-weight: 760; letter-spacing: -.055em; line-height: 1.1; }
        .section-heading p { margin-bottom: 0; color: var(--muted); font-size: 15px; line-height: 1.7; }

        .feature-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 17px; }
        .feature-card {
            min-height: 220px;
            padding: 25px 22px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .feature-card:hover { transform: translateY(-4px); border-color: #c8dbcc; box-shadow: 0 16px 32px rgba(30, 55, 42, .07); }
        .feature-icon { width: 43px; height: 43px; display: grid; place-items: center; margin-bottom: 22px; border-radius: 13px; color: var(--green); background: var(--mint); font-size: 19px; }
        .feature-card h3 { margin-bottom: 9px; font-size: 15px; font-weight: 750; letter-spacing: -.02em; }
        .feature-card p { margin-bottom: 0; color: var(--muted); font-size: 12px; line-height: 1.7; }

        .steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .step-card { position: relative; padding: 5px 25px 0 0; }
        .step-number { width: 41px; height: 41px; display: grid; place-items: center; margin-bottom: 19px; border: 1px solid #d5e5d7; border-radius: 13px; color: var(--green); background: #f2f8f1; font-size: 14px; font-weight: 800; }
        .step-card h3 { margin-bottom: 9px; font-size: 16px; font-weight: 750; }
        .step-card p { max-width: 290px; margin-bottom: 0; color: var(--muted); font-size: 13px; line-height: 1.75; }

        .cta-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
            padding: 47px 52px;
            border-radius: 22px;
            color: #fff;
            background: #1c503a;
        }

        .cta-panel::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: 12%;
            top: -190px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            box-shadow: 0 0 0 27px rgba(255,255,255,.04), 0 0 0 58px rgba(255,255,255,.035);
        }

        .cta-copy { position: relative; z-index: 1; max-width: 590px; }
        .cta-copy h2 { margin-bottom: 10px; font-size: clamp(27px, 3.6vw, 39px); font-weight: 750; letter-spacing: -.05em; }
        .cta-copy p { margin-bottom: 0; color: rgba(255,255,255,.75); font-size: 14px; line-height: 1.7; }
        .cta-panel .button { position: relative; z-index: 1; flex: 0 0 auto; color: var(--green-dark); background: #fff; }
        .cta-panel .button:hover { background: #eff7ee; }

        .faq-grid { max-width: 760px; margin: 0 auto; }
        .faq-item { padding: 20px 0; border-bottom: 1px solid var(--line); }
        .faq-item:first-child { border-top: 1px solid var(--line); }
        .faq-item summary { display: flex; align-items: center; justify-content: space-between; gap: 20px; cursor: pointer; list-style: none; font-size: 14px; font-weight: 720; }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after { content: "+"; color: var(--green); font-size: 21px; font-weight: 400; }
        .faq-item[open] summary::after { content: "−"; }
        .faq-item p { max-width: 680px; margin: 13px 30px 0 0; color: var(--muted); font-size: 13px; line-height: 1.75; }

        .site-footer { padding: 26px 0; border-top: 1px solid var(--line); background: var(--cream); }
        .footer-row { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .footer-copy { margin: 0; color: #79857d; font-size: 11px; }
        .footer-links { display: flex; gap: 19px; }
        .footer-links a { color: #56645a; font-size: 11px; font-weight: 650; text-decoration: none; }
        .footer-links a:hover { color: var(--green); }

        @media (max-width: 900px) {
            .hero-grid { grid-template-columns: 1fr .85fr; gap: 24px; }
            .preview-orbit { width: 340px; height: 340px; }
            .feature-grid { grid-template-columns: repeat(2, 1fr); }
            .note-top { right: -8px; }
        }

        @media (max-width: 700px) {
            .site-shell { width: min(100% - 36px, 540px); }
            .nav-row { min-height: 68px; gap: 10px; }
            .brand { font-size: 15px; }
            .brand-mark { width: 34px; height: 34px; }
            .nav-actions { gap: 4px; }
            .nav-login { padding: 9px 8px; font-size: 12px; }
            .nav-actions .button { min-height: 39px; padding: 0 12px; font-size: 12px; }
            .hero-grid { display: block; padding-top: 62px; padding-bottom: 55px; }
            .hero h1 { font-size: clamp(42px, 12vw, 58px); }
            .hero-copy { font-size: 15px; }
            .preview-wrap { min-height: 420px; margin-top: 24px; }
            .preview-orbit { width: min(92vw, 360px); height: min(92vw, 360px); }
            .menu-preview { width: min(100% - 12px, 360px); }
            .note-top { top: 25px; right: -2px; }
            .note-bottom { bottom: 33px; left: -2px; }
            .trust-inner { justify-content: flex-start; flex-wrap: wrap; padding-top: 20px; padding-bottom: 20px; }
            .trust-label { flex: 0 0 100%; }
            .trust-point { font-size: 11px; }
            .section { padding: 70px 0; }
            .section-heading { margin-bottom: 32px; }
            .feature-grid { gap: 11px; }
            .feature-card { min-height: 210px; padding: 19px 16px; }
            .feature-icon { margin-bottom: 17px; }
            .steps-grid { grid-template-columns: 1fr; gap: 27px; }
            .step-card { padding-right: 0; }
            .cta-panel { align-items: flex-start; flex-direction: column; padding: 33px 25px; }
            .footer-row { align-items: flex-start; flex-direction: column; }
        }

        @media (max-width: 390px) {
            .site-shell { width: calc(100% - 28px); }
            .nav-login { font-size: 11px; }
            .nav-actions .button { padding: 0 9px; font-size: 11px; }
            .hero-actions .button { width: 100%; }
            .feature-card { min-height: 225px; padding: 16px 13px; }
            .feature-card p { font-size: 11px; }
            .preview-dish { grid-template-columns: 56px 1fr auto; gap: 8px; }
            .dish-art { width: 56px; height: 53px; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">
        <div class="site-shell nav-row">
            <a class="brand" href="{{ url('/') }}" aria-label="QR Food Menu home">
                <span class="brand-mark"><i class="bi bi-qr-code" aria-hidden="true"></i></span>
                <span>QR Food Menu</span>
            </a>
            <nav class="nav-actions" aria-label="Account navigation">
                @auth('web')
                    <a class="nav-login" href="{{ route('admin.dashboard') }}">Dashboard</a>
                @else
                    <a class="nav-login" href="{{ route('restaurant.login') }}">Sign in</a>
                    <a class="button button-primary" href="{{ route('restaurant.register') }}">Start free trial <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main">
        <section class="hero">
            <div class="site-shell hero-grid">
                <div>
                    <div class="eyebrow"><span class="eyebrow-dot"></span> A calmer way to run service</div>
                    <h1>Turn every table into a <span>better ordering</span> experience.</h1>
                    <p class="hero-copy">
                        Give guests a menu they can open in seconds, and give your team one clear place to manage incoming orders.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="{{ route('restaurant.register') }}">Create your restaurant account <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        <a class="button button-outline" href="#how-it-works">See how it works</a>
                    </div>
                    <div class="hero-note">
                        <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> 14-day free trial</span>
                        <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> No card details to get started</span>
                    </div>
                </div>

                <div class="preview-wrap" aria-label="Sample restaurant menu preview">
                    <div class="preview-orbit" aria-hidden="true"></div>
                    <div class="floating-note note-top">
                        <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
                        <span>Scan &amp; browse<small>No app download needed</small></span>
                    </div>
                    <div class="menu-preview">
                        <div class="preview-top">
                            <div class="preview-brand">
                                <span class="preview-logo"><i class="bi bi-shop" aria-hidden="true"></i></span>
                                <span><strong>Your Restaurant</strong><small>Fresh from our kitchen</small></span>
                            </div>
                            <span class="table-tag">TABLE 08</span>
                        </div>
                        <h2 class="preview-heading">Today's menu</h2>
                        <div class="preview-categories" aria-label="Sample menu categories">
                            <span>Popular</span><span>Breakfast</span><span>Drinks</span>
                        </div>
                        <div class="preview-dish">
                            <span class="dish-art dish-art-one"><i class="bi bi-egg-fried" aria-hidden="true"></i></span>
                            <span class="dish-copy"><strong>Garden brunch bowl</strong><small>Avocado, greens &amp; grains</small></span>
                            <span class="dish-price">₹249</span>
                        </div>
                        <div class="preview-dish">
                            <span class="dish-art dish-art-two"><i class="bi bi-cup-hot" aria-hidden="true"></i></span>
                            <span class="dish-copy"><strong>House masala chai</strong><small>Slow brewed, warmly spiced</small></span>
                            <span class="dish-price">₹89</span>
                        </div>
                        <div class="preview-dish">
                            <span class="dish-art dish-art-three"><i class="bi bi-emoji-smile" aria-hidden="true"></i></span>
                            <span class="dish-copy"><strong>Smoky paneer wrap</strong><small>Grilled paneer &amp; mint chutney</small></span>
                            <span class="dish-price">₹189</span>
                        </div>
                        <div class="preview-order"><span><i class="bi bi-bag-check me-2" aria-hidden="true"></i>View your cart</span><span>2 items · ₹338</span></div>
                    </div>
                    <div class="floating-note note-bottom">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                        <span>Order received<small>Ready for your team</small></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="trust-strip" aria-label="Product highlights">
            <div class="site-shell trust-inner">
                <span class="trust-label">Made for everyday restaurant service</span>
                <span class="trust-point"><i class="bi bi-phone" aria-hidden="true"></i> Guest-friendly menus</span>
                <span class="trust-point"><i class="bi bi-receipt" aria-hidden="true"></i> Clear order flow</span>
                <span class="trust-point"><i class="bi bi-people" aria-hidden="true"></i> One team workspace</span>
            </div>
        </section>

        <section class="section" id="features">
            <div class="site-shell">
                <div class="section-heading">
                    <div class="section-kicker">Everything in one place</div>
                    <h2>Less friction for guests. More clarity for your team.</h2>
                    <p>Keep the essentials of dine-in service connected, from the first menu scan to the payment at the counter.</p>
                </div>
                <div class="feature-grid">
                    <article class="feature-card">
                        <div class="feature-icon"><i class="bi bi-journal-richtext" aria-hidden="true"></i></div>
                        <h3>A menu that stays current</h3>
                        <p>Organize dishes by category and update availability, descriptions, photos, and prices from your workspace.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><i class="bi bi-qr-code" aria-hidden="true"></i></div>
                        <h3>QR codes for each table</h3>
                        <p>Give every table a unique link so guests land on the right menu and can build their order on their phone.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><i class="bi bi-fire" aria-hidden="true"></i></div>
                        <h3>Orders your team can follow</h3>
                        <p>Move orders through the kitchen workflow and keep waiters and managers up to date on what's next.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></div>
                        <h3>Useful daily oversight</h3>
                        <p>Review open orders, paid sales, staff, and subscription details from your restaurant dashboard.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-soft" id="how-it-works">
            <div class="site-shell">
                <div class="section-heading">
                    <div class="section-kicker">Simple to get started</div>
                    <h2>From setup to service in three steps.</h2>
                    <p>Start with the tools your restaurant needs today. Add your menu, set up tables, and let guests order.</p>
                </div>
                <div class="steps-grid">
                    <article class="step-card">
                        <span class="step-number">01</span>
                        <h3>Create your restaurant</h3>
                        <p>Register your business and open your private owner workspace.</p>
                    </article>
                    <article class="step-card">
                        <span class="step-number">02</span>
                        <h3>Build your menu &amp; tables</h3>
                        <p>Add categories and dishes, then create tables with their own QR links.</p>
                    </article>
                    <article class="step-card">
                        <span class="step-number">03</span>
                        <h3>Take orders with your team</h3>
                        <p>Guests order from the table; your staff can track preparation and service.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="site-shell">
                <div class="cta-panel">
                    <div class="cta-copy">
                        <h2>Make your next service a little smoother.</h2>
                        <p>Set up your restaurant and try the QR ordering workflow free for 14 days. Payments are recorded at your counter.</p>
                    </div>
                    <a class="button" href="{{ route('restaurant.register') }}">Start your free trial <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

        <section class="section section-soft" id="faq">
            <div class="site-shell">
                <div class="section-heading">
                    <div class="section-kicker">Good to know</div>
                    <h2>Frequently asked questions</h2>
                </div>
                <div class="faq-grid">
                    <details class="faq-item">
                        <summary>Do guests need to install an app?</summary>
                        <p>No. Guests scan the table QR code and open the menu in their browser.</p>
                    </details>
                    <details class="faq-item">
                        <summary>How do guests pay for an order?</summary>
                        <p>Orders are placed through the menu and payment is handled at the restaurant counter. Staff can record cash or UPI payments in the admin workspace.</p>
                    </details>
                    <details class="faq-item">
                        <summary>Can I manage more than one restaurant?</summary>
                        <p>Each owner account is linked to its own restaurant. Restaurant data and plan access are kept within that account's workspace.</p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="site-shell footer-row">
            <p class="footer-copy">© {{ date('Y') }} QR Food Menu. Built for better restaurant service.</p>
            <nav class="footer-links" aria-label="Footer navigation">
                <a href="#features">Features</a>
                <a href="#how-it-works">How it works</a>
                <a href="{{ route('restaurant.login') }}">Owner login</a>
            </nav>
        </div>
    </footer>
</body>
</html>
