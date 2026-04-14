<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation — LuxeStay Hotels</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="./img/book.png" type="image/x-icon">
    <link rel="stylesheet" href="../HotelMS-PHP/css/bootstrap.min.css">
    <link rel="stylesheet" href="../HotelMS-PHP/css/font-awesome.min.css">
    <link rel="stylesheet" href="../HotelMS-PHP/css/datepicker3.css">
    <link rel="stylesheet" href="../HotelMS-PHP/css/styles.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        /* ═══════════════════════════════════════
           BLACK & GOLD LUXURY THEME
           Deep Obsidian + Burnished Gold + Ivory
        ═══════════════════════════════════════ */
        :root {
            --accent:       #C9A84C;
            --accent-light: #E2C97E;
            --accent-dim:   #A07830;
            --dark:         #080808;
            --charcoal:     #111111;
            --mid:          #1A1A1A;
            --muted:        #6B6252;
            --border:       rgba(201, 168, 76, .22);
            --border-soft:  rgba(201, 168, 76, .10);
            --white:        #F5F0E8;
            --success:      #22C55E;
        }

        body {
            background: var(--dark);
            font-family: 'DM Sans', sans-serif;
            color: var(--white);
            min-height: 100vh
        }

        /* ── HERO ── */
        .reservation-hero {
            position: relative;
            background: linear-gradient(160deg, #080808 0%, #161206 55%, #080808 100%);
            padding: 68px 0 48px;
            text-align: center;
            overflow: hidden
        }

        /* subtle gold shimmer radial */
        .reservation-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 55% 38% at 50% 0%,
                    rgba(201,168,76,.13) 0%, transparent 68%);
            pointer-events: none
        }

        /* thin gold line bottom */
        .reservation-hero::after {
            content: '';
            position: absolute;
            bottom: 0; left: 50%;
            transform: translateX(-50%);
            width: 140px; height: 1px;
            background: linear-gradient(90deg,
                transparent, var(--accent), transparent)
        }

        .hero-eyebrow {
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 16px;
            opacity: 0;
            animation: fadeUp .6s ease forwards .1s
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 5.5vw, 68px);
            font-weight: 700;
            color: var(--white);
            line-height: 1.08;
            letter-spacing: -.4px;
            opacity: 0;
            animation: fadeUp .7s ease forwards .2s
        }

        .hero-title span {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 60%, var(--accent-dim) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-style: italic
        }

        .hero-sub {
            margin-top: 14px;
            font-size: 14px;
            color: var(--muted);
            font-weight: 300;
            letter-spacing: .5px;
            opacity: 0;
            animation: fadeUp .7s ease forwards .35s
        }

        /* gold ornament divider under sub */
        .hero-ornament {
            margin: 20px auto 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            opacity: 0;
            animation: fadeUp .6s ease forwards .5s
        }

        .hero-ornament::before,
        .hero-ornament::after {
            content: '';
            width: 60px; height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent))
        }

        .hero-ornament::after {
            background: linear-gradient(90deg, var(--accent), transparent)
        }

        .hero-ornament span {
            color: var(--accent);
            font-size: 14px
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px) }
            to   { opacity: 1; transform: translateY(0) }
        }

        /* ── LAYOUT ── */
        .reservation-wrap {
            max-width: 900px;
            margin: 0 auto;
            padding: 44px 20px 88px
        }

        /* ── CARDS ── */
        .res-card {
            background: var(--charcoal);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 24px;
            opacity: 0;
            animation: fadeUp .6s ease forwards;
            box-shadow:
                0 1px 0 rgba(201,168,76,.08) inset,
                0 20px 50px rgba(0,0,0,.55)
        }

        .res-card:nth-child(1) { animation-delay: .4s }
        .res-card:nth-child(2) { animation-delay: .55s }
        .res-card:nth-child(3) { animation-delay: .70s }

        .res-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 26px;
            border-bottom: 1px solid var(--border-soft);
            background: linear-gradient(90deg,
                rgba(201,168,76,.06) 0%, transparent 100%)
        }

        .res-card-header-left {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .card-num {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: #080808;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(201,168,76,.35)
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 600;
            color: var(--white);
            letter-spacing: .3px
        }

        .res-card-body { padding: 26px }

        /* ── FORM ── */
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px
        }

        .form-row-1 { display: grid; gap: 20px }

        @media(max-width:640px) {
            .form-row-2 { grid-template-columns: 1fr }
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 7px
        }

        .field-label {
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent)
        }

        .field-input,
        .field-select {
            background: var(--mid);
            border: 1px solid rgba(201,168,76,.14);
            border-radius: 9px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            padding: 13px 16px;
            width: 100%;
            transition: border-color .2s, box-shadow .2s;
            appearance: none;
            -webkit-appearance: none
        }

        .field-input::placeholder { color: var(--muted) }

        .field-input:focus,
        .field-select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(201,168,76,.12)
        }

        .field-select { cursor: pointer }
        .field-select option { background: var(--mid) }

        .select-wrap { position: relative }

        .select-wrap::after {
            content: '';
            position: absolute;
            right: 14px; top: 50%;
            transform: translateY(-50%);
            width: 0; height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid var(--accent);
            pointer-events: none
        }

        .help-block { font-size: 12px; color: #e05555; margin-top: 4px }

        /* ── ROOM PREVIEW ── */
        .room-preview-wrap {
            display: none;
            margin-bottom: 24px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: var(--mid)
        }

        .room-preview-wrap.visible {
            display: block;
            animation: fadeUp .45s ease forwards
        }

        .room-img-overlay { position: relative; overflow: hidden }

        .room-main-img {
            width: 100%; height: 280px;
            object-fit: cover; display: block;
            transition: opacity .35s ease
        }

        .room-main-img.fading { opacity: 0 }

        .room-img-bar {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            padding: 14px 20px;
            background: linear-gradient(to top, rgba(0,0,0,.78) 0%, transparent 100%);
            display: flex;
            align-items: flex-end;
            justify-content: space-between
        }

        .room-img-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px; font-weight: 700;
            color: var(--white);
            text-shadow: 0 1px 6px rgba(0,0,0,.6)
        }

        .room-img-badge {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #080808;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 20px;
            padding: 4px 14px;
            white-space: nowrap;
            box-shadow: 0 2px 10px rgba(201,168,76,.4)
        }

        .room-thumb-strip {
            display: flex;
            gap: 8px;
            padding: 10px 14px;
            background: rgba(0,0,0,.3);
            overflow-x: auto;
            scrollbar-width: none
        }

        .room-thumb-strip::-webkit-scrollbar { display: none }

        .room-thumb {
            width: 64px; height: 46px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            border: 2px solid transparent;
            flex-shrink: 0;
            opacity: .5;
            transition: border-color .2s, opacity .2s
        }

        .room-thumb:hover,
        .room-thumb.active {
            border-color: var(--accent);
            opacity: 1
        }

        .room-amenities-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px 16px 16px;
            border-top: 1px solid var(--border-soft)
        }

        .amenity-pill {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 500;
            color: var(--accent);
            background: rgba(201,168,76,.07);
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 5px 12px;
            white-space: nowrap
        }

        .pill-icon { font-size: 13px }

        /* ── PRICING SUMMARY ── */
        .pricing-summary {
            margin-top: 24px;
            background: var(--mid);
            border: 1px solid var(--border-soft);
            border-radius: 11px;
            padding: 20px 24px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            position: relative;
            overflow: hidden
        }

        /* gold shimmer top edge */
        .pricing-summary::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg,
                transparent 0%, var(--accent) 50%, transparent 100%)
        }

        @media(max-width:540px) {
            .pricing-summary { grid-template-columns: 1fr }
        }

        .pricing-item { text-align: center }

        .pricing-item+.pricing-item { border-left: 1px solid var(--border-soft) }

        @media(max-width:540px) {
            .pricing-item+.pricing-item {
                border-left: none;
                border-top: 1px solid var(--border-soft);
                padding-top: 16px
            }
        }

        .pricing-label {
            font-size: 9px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px
        }

        .pricing-value {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1
        }

        .pricing-sub { font-size: 11px; color: var(--muted); margin-top: 4px }

        /* ── REPLAN BTN ── */
        .btn-replan {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--accent);
            border-radius: 8px;
            font-size: 11px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            padding: 7px 14px;
            cursor: pointer;
            letter-spacing: .5px;
            transition: background .2s, border-color .2s
        }

        .btn-replan:hover {
            background: rgba(201,168,76,.08);
            border-color: var(--accent)
        }

        /* ── SUBMIT ── */
        .submit-wrap { text-align: center; padding: 10px 0 10px }

        .btn-submit {
            position: relative;
            overflow: hidden;
            min-width: 220px;
            background: linear-gradient(135deg, var(--accent-dim) 0%, var(--accent) 45%, var(--accent-light) 100%);
            color: #080808;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: none;
            border-radius: 50px;
            padding: 18px 60px;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s, opacity .2s;
            box-shadow: 0 4px 24px rgba(201,168,76,.30)
        }

        /* sheen sweep on hover */
        .btn-submit::after {
            content: '';
            position: absolute;
            top: 0; left: -75%;
            width: 50%; height: 100%;
            background: linear-gradient(120deg,
                transparent 0%, rgba(255,255,255,.25) 50%, transparent 100%);
            transform: skewX(-20deg);
            transition: left .55s ease
        }

        .btn-submit:hover::after { left: 130% }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(201,168,76,.45);
            opacity: .96
        }

        .btn-submit:active { transform: translateY(0) }
        .btn-submit .btn-text { transition: opacity .2s }
        .btn-submit .btn-spinner { display: none }
        .btn-submit.loading .btn-text { opacity: 0 }
        .btn-submit.loading .btn-spinner { display: inline-block }

        @keyframes spin { to { transform: rotate(360deg) } }

        .spinner-ring {
            display: inline-block;
            width: 18px; height: 18px;
            border: 2px solid rgba(8,8,8,.3);
            border-top-color: #080808;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            vertical-align: middle
        }

        /* ── SECTION DIVIDER ── */
        .section-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 10px 0 24px;
            opacity: 0;
            animation: fadeUp .6s ease forwards .8s
        }

        .section-divider::before,
        .section-divider::after {
            content: '';
            flex: 1; height: 1px;
            background: var(--border-soft)
        }

        .section-divider span {
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--muted);
            white-space: nowrap
        }

        table { color: var(--dark) }

        /* ── FEEDBACK ── */
        .feedback-textarea {
            background: var(--mid);
            border: 1px solid rgba(201,168,76,.14);
            border-radius: 9px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            padding: 13px 16px;
            width: 100%;
            resize: vertical;
            min-height: 110px;
            transition: border-color .2s
        }

        .feedback-textarea::placeholder { color: var(--muted) }

        .feedback-textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(201,168,76,.10)
        }

        .feedback-actions {
            display: flex; gap: 12px;
            justify-content: center;
            margin-top: 20px
        }

        .btn-fb-submit {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: #080808;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 700;
            border: none; border-radius: 8px;
            padding: 11px 28px;
            cursor: pointer;
            transition: opacity .2s;
            box-shadow: 0 2px 10px rgba(201,168,76,.25)
        }

        .btn-fb-submit:hover { opacity: .85 }

        .btn-fb-reset {
            background: transparent;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            border: 1px solid rgba(201,168,76,.15);
            border-radius: 8px;
            padding: 11px 28px;
            cursor: pointer;
            transition: border-color .2s, color .2s
        }

        .btn-fb-reset:hover {
            border-color: var(--accent);
            color: var(--white)
        }

        /* ── ALERTS ── */
        .alert-success-custom {
            background: rgba(34,197,94,.10);
            border: 1px solid rgba(34,197,94,.30);
            color: #4ade80;
            border-radius: 9px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 20px
        }

        .alert-danger-custom {
            background: rgba(224,85,85,.08);
            border: 1px solid rgba(224,85,85,.28);
            color: #e07070;
            border-radius: 9px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 20px
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 5px }
        ::-webkit-scrollbar-track { background: var(--dark) }
        ::-webkit-scrollbar-thumb { background: #2a2a2a; border-radius: 3px }

        .main { margin-left: 0 !important }

        /* ══════════════════════════════
           SUCCESS OVERLAY
        ══════════════════════════════ */
        .success-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.92);
            backdrop-filter: blur(10px);
            z-index: 9999;
            align-items: center;
            justify-content: center
        }

        .success-overlay.show { display: flex }

        .success-card {
            background: var(--charcoal);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 44px 36px;
            max-width: 480px; width: 90%;
            text-align: center;
            animation: popIn .4s cubic-bezier(.34,1.56,.64,1) forwards;
            box-shadow:
                0 24px 80px rgba(0,0,0,.7),
                0 0 0 1px rgba(201,168,76,.10),
                0 1px 0 rgba(201,168,76,.20) inset
        }

        @keyframes popIn {
            from { opacity:0; transform:scale(.85) }
            to   { opacity:1; transform:scale(1) }
        }

        /* gold ring icon */
        .success-icon-wrap {
            width: 76px; height: 76px;
            border-radius: 50%;
            background: rgba(201,168,76,.08);
            border: 2px solid rgba(201,168,76,.45);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            animation: pulseGold 2s ease infinite;
            box-shadow: 0 0 0 0 rgba(201,168,76,.3)
        }

        @keyframes pulseGold {
            0%,100% { box-shadow: 0 0 0 0 rgba(201,168,76,.3) }
            50%      { box-shadow: 0 0 0 12px rgba(201,168,76,0) }
        }

        .success-icon {
            font-size: 32px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
        }

        .success-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px; font-weight: 700;
            color: var(--white); margin-bottom: 8px
        }

        .success-sub {
            font-size: 14px; color: var(--muted);
            line-height: 1.6; margin-bottom: 22px
        }

        .success-sub strong { color: var(--accent) }

        .success-details {
            background: var(--mid);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 4px 20px;
            margin-bottom: 20px;
            text-align: left;
            position: relative; overflow: hidden
        }

        .success-details::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg,
                transparent, var(--accent), transparent)
        }

        .success-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            font-size: 13px
        }

        .success-detail-row+.success-detail-row {
            border-top: 1px solid rgba(201,168,76,.08)
        }

        .sdl {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            font-weight: 500;
            flex-shrink: 0;
            margin-right: 12px
        }

        .sdv {
            color: var(--white);
            font-weight: 600;
            font-size: 13px;
            text-align: right
        }

        .sdv.blue { color: var(--accent) }

        .sdv.green {
            font-size: 18px;
            font-family: 'Playfair Display', serif;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
        }

        .success-email-note {
            font-size: 12px; color: var(--muted); margin-bottom: 22px
        }

        .success-email-note span {
            display: inline-block;
            background: rgba(201,168,76,.07);
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 5px 16px;
            color: var(--accent);
            font-size: 12px
        }

        .btn-success-close {
            background: linear-gradient(135deg, var(--accent-dim) 0%, var(--accent) 45%, var(--accent-light) 100%);
            color: #080808;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: none; border-radius: 50px;
            padding: 14px 0; cursor: pointer;
            transition: opacity .2s, transform .2s;
            box-shadow: 0 6px 24px rgba(201,168,76,.30);
            width: 100%
        }

        .btn-success-close:hover { opacity: .86; transform: translateY(-1px) }

        /* ── ERROR TOAST ── */
        .error-toast {
            display: none;
            position: fixed;
            bottom: 28px; left: 50%;
            transform: translateX(-50%);
            background: #2a1010;
            border: 1px solid rgba(224,85,85,.35);
            color: #e07070;
            border-radius: 10px;
            padding: 14px 24px;
            font-size: 13px;
            z-index: 9998;
            white-space: nowrap
        }

        @keyframes toastIn {
            from { opacity:0; transform:translateX(-50%) translateY(10px) }
            to   { opacity:1; transform:translateX(-50%) translateY(0) }
        }
    </style>
    
</head>

<body>

    <?php
    if (isset($_GET['room_id'])) {
        $get_room_id  = $_GET['room_id'];
        $get_room_sql = "SELECT * FROM room NATURAL JOIN room_type WHERE room_id = '$get_room_id'";
        $get_room_result = mysqli_query($connection, $get_room_sql);
        $get_room     = mysqli_fetch_assoc($get_room_result);
        $get_room_type_id = $get_room['room_type_id'];
        $get_room_type    = $get_room['room_type'];
        $get_room_no      = $get_room['room_no'];
        $get_room_price   = $get_room['price'];
    }
    ?>

    <!-- Hero -->
    <div class="reservation-hero">
        <p class="hero-eyebrow">LuxeStay Hotels</p>
        <h1 class="hero-title">Reserve Your <span>Room</span></h1>
        <p class="hero-sub">Complete the form below to secure your perfect stay</p>
        <div class="hero-ornament"><span>&#10022;</span></div>
    </div>

    <div class="reservation-wrap">

        <form id="booking" data-toggle="validator" action="https://formspree.io/f/xlgpbnqz" method="POST" required>

            <!-- Card 1: Room Info -->
            <div class="res-card">
                <div class="res-card-header">
                    <div class="res-card-header-left">
                        <div class="card-num">1</div>
                        <span class="card-title">Room Information</span>
                    </div>
                    <?php if (isset($_GET['room_id'])): ?>
                        <button class="btn-replan" type="reset">&#8634; Replan Booking</button>
                    <?php else: ?>
                        <button class="btn-replan" type="reset">&#8634; Replan Booking</button>
                    <?php endif; ?>
                </div> 
                <div class="res-card-body">
                    <div class="room-preview-wrap" id="roomPreviewWrap">
                        <div class="room-img-overlay">
                            <img id="roomMainImg" class="room-main-img" src="" alt="Room Preview">
                            <div class="room-img-bar">
                                <span class="room-img-name" id="roomPreviewName"></span>
                                <span class="room-img-badge" id="roomPreviewBadge"></span>
                            </div>
                        </div>
                        <div class="room-thumb-strip" id="roomThumbStrip"></div>
                        <div class="room-amenities-wrap" id="roomAmenities"></div>
                    </div>

                    <div class="form-row-2">
                        <div class="field-group">
                            <label class="field-label">Room Type</label>
                            <div class="select-wrap">
                                <?php if (isset($_GET['room_id'])): ?>
                                    <select class="field-select" id="room_type" name="room_type" required>
                                        <option value="<?php echo $get_room_type_id; ?>" selected><?php echo $get_room_type; ?></option>
                                    </select>
                                <?php else: ?>
                                    <select class="field-select" id="room_type" name="room_type" onchange="fetch_room(this.value); onRoomTypeChange(this)" required>
                                        <option value="" disabled selected>Select Room Type</option>
                                        <?php
                                        include('db.php');
                                        $query  = "SELECT * FROM room_type";
                                        $result = mysqli_query($connection, $query);
                                        if (mysqli_num_rows($result) > 0) {
                                            while ($rt = mysqli_fetch_assoc($result)) {
                                                echo '<option value="' . $rt['room_type_id'] . '">' . $rt['room_type'] . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                <?php endif; ?>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Room No</label>
                            <div class="select-wrap">
                                <?php if (isset($_GET['room_id'])): ?>
                                    <select class="field-select" id="room_no" name="room_no" onchange="fetch_price(this.value)" required>
                                        <option value="<?php echo $get_room_id; ?>" selected><?php echo $get_room_no; ?></option>
                                    </select>
                                <?php else: ?>
                                    <select class="field-select" id="room_no" name="room_no" onchange="fetch_price(this.value)" required>
                                        <option value="" disabled selected>Select Room No</option>
                                    </select>
                                <?php endif; ?>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Check In Date</label>
                            <input type="text" class="field-input" placeholder="mm/dd/yyyy" id="check_in_date" name="check_in_date" required>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Check Out Date</label>
                            <input type="text" class="field-input" placeholder="mm/dd/yyyy" id="check_out_date" name="check_out_date" required>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="pricing-summary">
                        <div class="pricing-item">
                            <p class="pricing-label">Total Nights</p>
                            <p class="pricing-value"><span id="staying_day">0</span></p>
                            <p class="pricing-sub">nights</p>
                        </div>
                        <div class="pricing-item">
                            <p class="pricing-label">Price per Night</p>
                            <p class="pricing-value"><span id="price"><?php echo isset($get_room_price) ? $get_room_price : '&#8377; 0'; ?></span></p>
                            <p class="pricing-sub">per night</p>
                        </div>
                        <div class="pricing-item">
                            <p class="pricing-label">Total Amount</p>
                            <p class="pricing-value"><span id="total_price">&#8377; 0</span></p>
                            <p class="pricing-sub">incl. taxes</p>
                        </div>
                    </div>

                    <input type="hidden" name="total_nights"    id="h_nights" value="0">
                    <input type="hidden" name="total_amount"    id="h_total"  value="0">
                    <input type="hidden" name="price_per_night" id="h_price"  value="<?php echo isset($get_room_price) ? $get_room_price : '0'; ?>">
                </div>
            </div>

            <!-- Card 2: Guest Details -->
            <div class="res-card">
                <div class="res-card-header">
                    <div class="res-card-header-left">
                        <div class="card-num">2</div>
                        <span class="card-title">Customer Details</span>
                    </div>
                </div>
                <div class="res-card-body">
                    <div class="form-row-2">
                        <div class="field-group">
                            <label class="field-label">First Name</label>
                            <input class="field-input" placeholder="First name" id="first_name" name="first_name" required>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Last Name</label>
                            <input class="field-input" placeholder="Last name" id="last_name" name="last_name" required>
                            <div class="help-block with-errors"></div> 
                        </div>
                        <div class="field-group">
                            <label class="field-label">Contact Number</label>
                            <input type="number" class="field-input" placeholder="10-digit mobile number" id="contact_no" name="contact_no" data-minlength="10" data-error="Enter Min 10 Digit" required>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Email Address</label>
                            <input type="email" class="field-input" placeholder="you@example.com" id="email" name="email" data-error="Enter Valid Email Address" required>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">ID Card Type</label>
                            <div class="select-wrap">
                                <select class="field-select" id="id_card_id" name="id_card_type" onchange="validId(this.value);" required>
                                    <option value="" disabled selected>Select ID Card Type</option>
                                    <?php
                                    $query  = "SELECT * FROM id_card_type";
                                    $result = mysqli_query($connection, $query);
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($ic = mysqli_fetch_assoc($result)) {
                                            echo '<option value="' . $ic['id_card_type_id'] . '">' . $ic['id_card_type'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">ID Card Number</label>
                            <input type="text" class="field-input" placeholder="ID card number" id="id_card_no" name="id_card_no" data-error="Enter Valid ID Card No" required>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="form-row-1" style="margin-top:20px">
                        <div class="field-group">
                            <label class="field-label">Residential Address</label>
                            <input type="text" class="field-input" placeholder="Full residential address" id="address" name="address" required>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="submit-wrap">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="btn-text">&#10022; Confirm Reservation</span>
                    <span class="btn-spinner"><span class="spinner-ring"></span></span>
                </button>
            </div>

        </form>

        
        <!-- Feedback Section -->
        <div class="section-divider"><span>Share Your Experience</span></div>
        <div class="res-card" style="animation-delay:.9s">
            <div class="res-card-header">
                <div class="res-card-header-left">
                    <div class="card-num" style="background:var(--muted)">&#10022;</div>
                    <span class="card-title">Guest Feedback</span>
                </div>
            </div>
            <div class="res-card-body">
                <?php
                if (isset($_GET['error']))   echo '<div class="alert-danger-custom">&#9888; There was an error submitting your feedback. Please try again.</div>';
                if (isset($_GET['success'])) echo '<div class="alert-success-custom">&#10003; Thank you! Your feedback has been received.</div>';
                ?>
                <form role="form" data-toggle="validator" method="post" action="ajax.php">
                    <div class="form-row-2">
                        <div class="field-group">
                            <label class="field-label">Your Name</label>
                            <input type="text" class="field-input" placeholder="Full name" name="complainant_name" required>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Feedback Type</label>
                            <input type="text" class="field-input" placeholder="e.g. Room quality, Service..." name="complaint_type" required>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="field-group" style="margin-top:20px">
                        <label class="field-label">Your Feedback</label>
                        <textarea class="feedback-textarea" name="complaint" placeholder="Share your experience with us..." required></textarea>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="feedback-actions">
                        <button type="submit" class="btn-fb-submit" name="createComplaint">Submit Feedback</button>
                        <button type="reset" class="btn-fb-reset">Clear</button>
                    </div>
                </form>
            </div>
        </div>

    </div><!-- /.reservation-wrap -->

    <!-- Success Overlay -->
    <div class="success-overlay" id="successOverlay">
        <div class="success-card">
            <div class="success-icon-wrap">
                <span class="success-icon">&#10003;</span>
            </div>
            <h2 class="success-title">Booking Confirmed!</h2>
            <p class="success-sub">
                Your reservation at <strong>LuxeStay Hotels</strong> has been confirmed.<br>
                A confirmation email has been sent to <strong id="sc_email">-</strong>
            </p>
            <div class="success-details">
                <div class="success-detail-row">
                    <span class="sdl">Guest</span>
                    <span class="sdv" id="sc_name">-</span>
                </div>
                <div class="success-detail-row">
                    <span class="sdl">Room</span>
                    <span class="sdv" id="sc_room">-</span>
                </div>
                <div class="success-detail-row">
                    <span class="sdl">Check In</span>
                    <span class="sdv" id="sc_checkin">-</span>
                </div>
                <div class="success-detail-row">
                    <span class="sdl">Check Out</span>
                    <span class="sdv" id="sc_checkout">-</span>
                </div>
                <div class="success-detail-row">
                    <span class="sdl">Nights</span>
                    <span class="sdv blue" id="sc_nights">-</span>
                </div>
                <div class="success-detail-row">
                    <span class="sdl">Total Amount</span>
                    <span class="sdv green" id="sc_total">-</span>
                </div>
            </div>
            <p class="success-email-note">
                <span>&#128231; Confirmation sent to your email</span>
            </p>
            <button class="btn-success-close" id="closeSuccess">Done</button>
        </div>
    </div>

    <!-- Error Toast -->
    <div class="error-toast" id="errorToast">&#9888; Something went wrong. Please try again.</div>

    <script src="./js/jquery-1.11.1.min.js"></script>
    <script src="./js/bootstrap.min.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap.min.js"></script>
    <script src="./js/foundation-datepicker.min.js"></script>
    <script src="./js/validator.min.js"></script>
    <script src="./js/custom.js"></script>
    <script src="./ajax.js"></script>

<script>
        (function () {
            'use strict';

            var form      = document.getElementById('booking');
            var submitBtn = document.getElementById('submitBtn');
            var overlay   = document.getElementById('successOverlay');
            var toast     = document.getElementById('errorToast');

            var ROOMS = {
                'single':             { label:'Single Room',        badge:'Cozy & Compact',    imgs:['https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=900&q=80','https://images.unsplash.com/photo-1505693314120-0d443867891c?w=900&q=80','https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=900&q=80'], amenities:[{icon:'&#128716;',text:'1 Single Bed'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#10052;',text:'Air Conditioning'},{icon:'&#128703;',text:'En-suite Bathroom'},{icon:'&#128250;',text:'Smart TV'},{icon:'&#128188;',text:'Work Desk'}] },
                'double':             { label:'Double Room',         badge:'Classic Comfort',   imgs:['https://images.unsplash.com/photo-1591088398332-8a7791972843?w=900&q=80','https://images.unsplash.com/photo-1540518614846-7eded433c457?w=900&q=80','https://images.unsplash.com/photo-1567016432779-094069958ea5?w=900&q=80'], amenities:[{icon:'&#128716;',text:'1 Double Bed'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#10052;',text:'Air Conditioning'},{icon:'&#127864;',text:'Mini Bar'},{icon:'&#128250;',text:'Smart TV'},{icon:'&#128718;',text:'Room Service'}] },
                'triple':             { label:'Triple Room',         badge:'Group Friendly',    imgs:['https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=900&q=80','https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=900&q=80','https://images.unsplash.com/photo-1564078516393-cf04bd966897?w=900&q=80'], amenities:[{icon:'&#128716;',text:'3 Single Beds'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#10052;',text:'Air Conditioning'},{icon:'&#128250;',text:'Smart TV'},{icon:'&#129529;',text:'Wardrobe'},{icon:'&#129529;',text:'Daily Housekeeping'}] },
                'family':             { label:'Family Room',         badge:'Family Retreat',    imgs:['https://images.unsplash.com/photo-1631049552057-403cdb8f0658?w=900&q=80','https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=900&q=80','https://images.unsplash.com/photo-1584132905271-512c958d674a?w=900&q=80'], amenities:[{icon:'&#128716;',text:'2 Queen Beds'},{icon:'&#129528;',text:'Kids Area'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#127859;',text:'Mini Kitchen'},{icon:'&#128250;',text:'Smart TV'},{icon:'&#128715;',text:'Sofa Set'}] },
                'kingsize':           { label:'King Size Room',      badge:'Spacious Luxury',   imgs:['https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=900&q=80','https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=900&q=80','https://images.unsplash.com/photo-1551882547-ff40c4a49a60?w=900&q=80'], amenities:[{icon:'&#128081;',text:'King Bed'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#10052;',text:'Air Conditioning'},{icon:'&#128703;',text:'Jacuzzi'},{icon:'&#128250;',text:'55 inch Smart TV'},{icon:'&#127864;',text:'Mini Bar'},{icon:'&#10024;',text:'Premium Linen'}] },
                'master suite':       { label:'Master Suite',        badge:'Premium Suite',     imgs:['https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900&q=80','https://images.unsplash.com/photo-1602872030219-ad2b9a54315c?w=900&q=80','https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=900&q=80'], amenities:[{icon:'&#128716;',text:'King Bed'},{icon:'&#128715;',text:'Living Room'},{icon:'&#128717;',text:'Walk-in Closet'},{icon:'&#128703;',text:'Whirlpool Bath'},{icon:'&#128718;',text:'Butler Service'},{icon:'&#127794;',text:'Private Balcony'}] },
                'mini suite':         { label:'Mini Suite',          badge:'Boutique Comfort',  imgs:['https://images.unsplash.com/photo-1566073771259-6a8506099945?w=900&q=80','https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=900&q=80','https://images.unsplash.com/photo-1587985064135-0366536eab42?w=900&q=80'], amenities:[{icon:'&#128716;',text:'Queen Bed'},{icon:'&#128715;',text:'Sitting Area'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#9749;',text:'Espresso Machine'},{icon:'&#128250;',text:'Smart TV'},{icon:'&#128703;',text:'Rain Shower'}] },
                'connecting rooms':   { label:'Connecting Rooms',    badge:'Adjoining Access',  imgs:['https://images.unsplash.com/photo-1512918728672-8f2bb89d3b0a?w=900&q=80','https://images.unsplash.com/photo-1598928636135-d146006ff4be?w=900&q=80','https://images.unsplash.com/photo-1560185007-c5ca9d2c014d?w=900&q=80'], amenities:[{icon:'&#128279;',text:'2 Linked Rooms'},{icon:'&#128682;',text:'Private Doors'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#128703;',text:'Dual Bathrooms'},{icon:'&#128250;',text:'2 Smart TVs'},{icon:'&#10052;',text:'Air Conditioning'}] },
                'presidential suite': { label:'Presidential Suite',  badge:'Top Floor',         imgs:['https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=900&q=80','https://images.unsplash.com/photo-1549294413-26f195200c16?w=900&q=80','https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=900&q=80'], amenities:[{icon:'&#128716;',text:'Master Bedroom'},{icon:'&#127946;',text:'Private Pool'},{icon:'&#127749;',text:'Panoramic View'},{icon:'&#128718;',text:'Butler 24/7'},{icon:'&#127909;',text:'Home Theatre'},{icon:'&#127932;',text:'Grand Piano'},{icon:'&#127869;',text:'Dining Room'}] },
                'murphy room':        { label:'Murphy Room',         badge:'Smart Space',       imgs:['https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=900&q=80','https://images.unsplash.com/photo-1505693314120-0d443867891c?w=900&q=80','https://images.unsplash.com/photo-1523755231516-e43fd2e8dca5?w=900&q=80'], amenities:[{icon:'&#128716;',text:'Murphy Fold Bed'},{icon:'&#128260;',text:'Multi-use Space'},{icon:'&#128246;',text:'Free Wi-Fi'},{icon:'&#128188;',text:'Work Desk'},{icon:'&#128230;',text:'Smart Storage'},{icon:'&#10052;',text:'Air Conditioning'}] }
            };

            function setMainImage(src) {
                var img = document.getElementById('roomMainImg');
                img.classList.add('fading');
                setTimeout(function () {
                    img.src = src;
                    img.onload = function () { img.classList.remove('fading') };
                    if (img.complete) img.classList.remove('fading')
                }, 280)
            }

            function buildThumbs(imgs) {
                var strip = document.getElementById('roomThumbStrip');
                strip.innerHTML = '';
                imgs.forEach(function (src, i) {
                    var t = document.createElement('img');
                    t.className = 'room-thumb' + (i === 0 ? ' active' : '');
                    t.src = src; t.alt = 'View ' + (i + 1);
                    t.addEventListener('click', function () {
                        strip.querySelectorAll('.room-thumb').forEach(function (th) { th.classList.remove('active') });
                        t.classList.add('active'); setMainImage(src)
                    });
                    strip.appendChild(t)
                })
            }

            function buildAmenities(list) {
                var wrap = document.getElementById('roomAmenities');
                wrap.innerHTML = '';
                list.forEach(function (a) {
                    var pill = document.createElement('span');
                    pill.className = 'amenity-pill';
                    pill.innerHTML = '<span class="pill-icon">' + a.icon + '</span>' + a.text;
                    wrap.appendChild(pill)
                })
            }

            function lookupRoom(n) {
                var k = n.trim().toLowerCase();
                if (ROOMS[k]) return ROOMS[k];
                var ks = Object.keys(ROOMS);
                for (var i = 0; i < ks.length; i++) {
                    if (k.indexOf(ks[i]) !== -1 || ks[i].indexOf(k) !== -1) return ROOMS[ks[i]]
                }
                return null
            }

            window.onRoomTypeChange = function (sel) {
                var chosen = sel.options[sel.selectedIndex].text, data = lookupRoom(chosen);
                if (!data) return;
                var wrap = document.getElementById('roomPreviewWrap');
                wrap.classList.add('visible');
                document.getElementById('roomPreviewName').textContent = data.label;
                document.getElementById('roomPreviewBadge').textContent = data.badge;
                setMainImage(data.imgs[0]); buildThumbs(data.imgs); buildAmenities(data.amenities); calcNights()
            };

            function calcNights() {
                var ci = new Date(document.getElementById('check_in_date').value),
                    co = new Date(document.getElementById('check_out_date').value),
                    n  = Math.round((co - ci) / 86400000);
                if (isNaN(n) || n <= 0) return;
                var p = parseFloat(document.getElementById('price').textContent.replace(/[^\d.]/g, '')) || 0;
                document.getElementById('staying_day').textContent = n;
                document.getElementById('total_price').textContent = '\u20B9 ' + (n * p)
            }
            window.calcNights = calcNights;
            document.getElementById('check_in_date').addEventListener('change', calcNights);
            document.getElementById('check_out_date').addEventListener('change', calcNights);

            function showError(msg) {
                toast.textContent = '\u26A0 ' + (msg || 'Something went wrong.');
                toast.style.animation = 'none'; void toast.offsetWidth;
                toast.style.animation = 'toastIn .3s ease forwards';
                toast.style.display = 'block';
                setTimeout(function () { toast.style.display = 'none' }, 4000)
            }

            function showSuccess(d) {
                document.getElementById('sc_name').textContent     = d.name;
                document.getElementById('sc_email').textContent    = d.email;
                document.getElementById('sc_room').textContent     = d.room;
                document.getElementById('sc_checkin').textContent  = d.checkin;
                document.getElementById('sc_checkout').textContent = d.checkout;
                document.getElementById('sc_nights').textContent   = d.nights;
                document.getElementById('sc_total').textContent    = d.total;
                overlay.classList.add('show')
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var fn    = document.getElementById('first_name').value.trim();
                var ln    = document.getElementById('last_name').value.trim();
                var name  = (fn + ' ' + ln).trim() || 'Not provided';
                var email = document.getElementById('email').value.trim() || 'Not provided';
                var rtSel = document.getElementById('room_type'), rnSel = document.getElementById('room_no');
                var rt    = rtSel.selectedIndex >= 0 ? rtSel.options[rtSel.selectedIndex].text : '';
                var rn    = rnSel.selectedIndex >= 0 ? rnSel.options[rnSel.selectedIndex].text : '';
                var room  = (rt && !rt.includes('Select') && rn && !rn.includes('Select')) ? rt + ' \u2014 Room ' + rn : 'Not selected';
                var checkin  = document.getElementById('check_in_date').value.trim()  || '\u2014';
                var checkout = document.getElementById('check_out_date').value.trim() || '\u2014';
                var nights   = document.getElementById('staying_day').textContent.trim() || '0';
                var total    = document.getElementById('total_price').textContent.trim()  || '\u20B9 0';
                var captured = { name, email, room, checkin, checkout, nights, total };
                document.getElementById('h_nights').value = nights;
                document.getElementById('h_total').value  = total;
                document.getElementById('h_price').value  = document.getElementById('price').textContent;
                submitBtn.classList.add('loading'); submitBtn.disabled = true;
                fetch(form.action, { method:'POST', body:new FormData(form), headers:{'Accept':'application/json'} })
                    .then(function (res) {
                        if (res.ok) {
                            showSuccess(captured); form.reset();
                            document.getElementById('staying_day').textContent = '0';
                            document.getElementById('total_price').textContent = '\u20B9 0';
                            document.getElementById('roomPreviewWrap').classList.remove('visible')
                        } else {
                            return res.json().then(function (d) {
                                showError(d.errors ? d.errors.map(function(er){return er.message}).join(', ') : 'Submission failed.')
                            })
                        }
                    })
                    .catch(function () { showError('Network error. Check your connection.') })
                    .finally(function () { submitBtn.classList.remove('loading'); submitBtn.disabled = false })
            });

            overlay.addEventListener('click', function (e) { if (e.target === overlay) overlay.classList.remove('show') });
            document.getElementById('closeSuccess').addEventListener('click', function () { overlay.classList.remove('show') });

        }());
</script>
</body>
</html>