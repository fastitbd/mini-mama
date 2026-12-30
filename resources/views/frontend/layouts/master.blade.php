<!DOCTYPE html>
<html lang="en" mir="ltr" brd="sh">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Shop The Latest Styles | Fashion Clothes for Women, Men & Kids Online | ' . (get_setting('com_name') ?: 'FAST IT'))</title>
    <meta name="description" content="Shop affordable and fashionable items on Women, Kids & more! ✓Get ৳100 Off Your First Order ✓Cash On Delivery ✓Inside Dhaka ৳70 & Outside Dhaka ৳150 Delivery ✓Secured Checkout ✓20-Day Easy Return ✓1000+ New Arrivals Dropped Daily.">
    <link rel="icon" type="image/png" href="{{ !empty(get_setting('system_icon')) && file_exists(public_path('uploads/logo/' . get_setting('system_icon'))) ? url('uploads/logo/' . get_setting('system_icon')) : 'https://sc.ltwebstatic.com/she_dist/images/touch-icon-ipad-144-47ceee2d97.png' }}">
    
    <!-- Shein Fonts: Muli and Jost -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&family=Mulish:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Official Shein SUI Core Stylesheet -->
    <link rel="stylesheet" href="{{ asset('frontend/css/shein-all.css') }}">
    <!-- Custom Shein Components Stylesheet -->
    <link rel="stylesheet" href="{{ asset('frontend/css/shein-components.css') }}">
    <!-- Swiper Web Components Bundle for Shein Carousels -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>

    <style>
        /* Mini & Mama Playful Boutique Design System Tokens */
        :root {
            --mm-pink: #E91E63;
            --mm-pink-bright: #FF1E74;
            --mm-pink-dark: #D80B65;
            --mm-pink-soft: #FFF0F6;
            --mm-pink-border: #FCE7F3;
            --mm-sky: #0EA5E9;
            --mm-yellow: #F59E0B;
            --mm-green: #10B981;
            --mm-purple: #8B5CF6;
            --mm-navy: #1E293B;
            --shein-black: #1E293B;
            --shein-dark: #1E293B;
            --shein-red: #E91E63;
            --shein-red-dark: #D80B65;
            --shein-orange: #FF6B35;
            --shein-gold: #FFB800;
            --shein-bg: #FFFFFF;
            --shein-light-bg: #FFF9FC;
            --shein-border: #F5E6F0;
            --shein-border-dark: #FBCFE8;
            --shein-text: #1E293B;
            --shein-text-muted: #64748B;
            --shein-font: 'Jost', 'Mulish', -apple-system, system-ui, 'Helvetica Neue', Arial, sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            max-width: 100vw !important;
            width: 100% !important;
            overflow-x: hidden !important;
            box-sizing: border-box;
        }

        body {
            font-family: var(--shein-font) !important;
            color: var(--shein-text);
            background-color: #FFFBFD;
            background-image:
                radial-gradient(circle at 2% 16%, rgba(255, 224, 102, 0.42) 0%, rgba(255, 190, 92, 0.20) 14%, transparent 32%),
                radial-gradient(circle at 97% 18%, rgba(56, 189, 248, 0.25) 0%, rgba(167, 139, 250, 0.14) 16%, transparent 34%),
                radial-gradient(circle at 3% 58%, rgba(244, 114, 182, 0.20) 0%, rgba(251, 146, 60, 0.12) 15%, transparent 32%),
                radial-gradient(circle at 95% 65%, rgba(74, 222, 128, 0.22) 0%, rgba(250, 204, 21, 0.16) 18%, transparent 35%),
                radial-gradient(circle at 98% 92%, rgba(250, 204, 21, 0.42) 0%, rgba(34, 197, 94, 0.22) 18%, transparent 38%),
                linear-gradient(135deg, #FFF7ED 0%, #FFF5F8 26%, #FFFFFF 52%, #F0F9FF 78%, #F7FEE7 100%);
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.4;
            -webkit-font-smoothing: antialiased;
            position: relative;
        }

        a { color: inherit; text-decoration: none; }
        a:hover { color: var(--shein-red); text-decoration: none; }
        button { font-family: inherit; cursor: pointer; border: none; outline: none; background: transparent; }
        img { max-width: 100%; height: auto; display: block; }

        .product-card img, .super-deal-card img, .trend-deal-card img, .shein-product-item img {
            object-fit: cover !important;
            object-position: top center !important;
        }

        .shein-wrap {
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* --- 1. TOP RAINBOW UTILITY BAR --- */
        .shein-top-ticker {
            background: linear-gradient(90deg, #FF512F 0%, #E91E63 22%, #FF9800 45%, #22C55E 68%, #0EA5E9 85%, #1D4ED8 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            letter-spacing: 0.2px;
            z-index: 1001;
            position: relative;
        }

        .ticker-pill-tag {
            background: #E91E63;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            margin-right: 8px;
            text-transform: uppercase;
        }

        .ticker-right-tools {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 11px;
            color: #cccccc;
        }

        .ticker-right-tools a, .ticker-right-tools span {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            color: #cccccc;
            transition: color 0.15s;
        }

        .ticker-right-tools a:hover, .ticker-right-tools span:hover {
            color: #ffffff;
        }

        /* --- 2. SHEIN MAIN HEADER --- */
        .shein-main-header {
            background: #ffffff;
            border-bottom: 1px solid var(--shein-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        .shein-header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            gap: 24px;
        }

        .shein-logo-svg {
            display: flex;
            align-items: center;
        }

        .shein-search-container {
            flex: 1;
            max-width: 640px;
            position: relative;
        }

        .shein-search-bar {
            display: flex;
            align-items: center;
            border: 2px solid #000000;
            height: 40px;
            background: #ffffff;
        }

        .shein-search-bar input {
            flex: 1;
            border: none;
            padding: 0 16px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            color: #222222;
        }

        .shein-search-bar input::placeholder {
            color: #999999;
        }

        .shein-camera-btn {
            padding: 0 12px;
            color: #666666;
            font-size: 17px;
            cursor: pointer;
            transition: color 0.15s;
        }

        .shein-camera-btn:hover {
            color: #000000;
        }

        .shein-search-btn {
            background: #000000;
            color: #ffffff;
            width: 48px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: background 0.15s;
        }

        .shein-search-btn:hover {
            background: #333333;
        }

        /* Search Autocomplete Overlay */
        .shein-search-popup {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid var(--shein-border);
            box-shadow: 0 12px 28px rgba(0,0,0,0.12);
            margin-top: 4px;
            padding: 16px;
            display: none;
            z-index: 1002;
        }

        .shein-search-popup.active { display: block; }

        .search-chips-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .search-chip {
            background: #f7f7f7;
            padding: 5px 12px;
            font-size: 12px;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .search-chip:hover {
            background: #000000;
            color: #ffffff;
        }

        .search-chip.hot {
            color: var(--shein-red);
            background: #FFF1F0;
        }

        /* Header Right Action Icons */
        .shein-header-tools {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .shein-tool-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 11px;
            font-weight: 600;
            color: #222222;
            position: relative;
            cursor: pointer;
            padding: 2px;
        }

        .shein-tool-btn svg, .shein-tool-btn i {
            font-size: 20px;
            margin-bottom: 2px;
        }

        .shein-badge-num {
            position: absolute;
            top: -3px;
            right: -6px;
            background: var(--shein-red);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        /* User Menu Flyout */
        .user-flyout-box {
            position: absolute;
            top: 100%;
            right: 0;
            width: 250px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border: 1px solid var(--shein-border);
            padding: 16px;
            display: none;
            z-index: 1003;
            margin-top: 8px;
        }

        .user-parent:hover .user-flyout-box {
            display: block;
        }

        .btn-shein-black {
            display: block;
            width: 100%;
            background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%);
            color: #ffffff;
            text-align: center;
            padding: 11px 0;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(233, 30, 99, 0.25);
            transition: all 0.2s;
        }

        .btn-shein-black:hover { background: linear-gradient(90deg, #D80B65 0%, #B90854 100%); color: #ffffff; transform: translateY(-1px); }

        .btn-shein-outline {
            display: block;
            width: 100%;
            border: 1.5px solid #E91E63;
            color: #E91E63;
            background: #ffffff;
            text-align: center;
            padding: 10px 0;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            border-radius: 999px;
            transition: all 0.2s;
        }

        .btn-shein-outline:hover {
            background: #E91E63;
            color: #ffffff;
        }

        .user-flyout-links a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 0;
            border-top: 1px solid #f2f2f2;
            font-size: 12px;
            color: #444444;
        }

        .user-flyout-links a:hover {
            color: var(--shein-red);
        }

        /* --- 3. SHEIN CHANNELS & SECONDARY NAV BAR --- */
        .shein-channels-strip {
            background: #ffffff;
            border-bottom: 1px solid var(--shein-border);
        }

        .channels-row {
            display: flex;
            align-items: center;
            list-style: none;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .channels-row::-webkit-scrollbar { display: none; }

        .ch-item {
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            color: #666666;
            position: relative;
            cursor: pointer;
        }

        .ch-item:hover, .ch-item.active {
            color: #000000;
        }

        .ch-item.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 20px;
            right: 20px;
            height: 3px;
            background: #000000;
        }

        .ch-item.sale-highlight {
            color: var(--shein-red);
        }

        /* Sub-Categories Navigation Bar */
        .shein-subnav-strip {
            background: #ffffff;
            border-bottom: 1px solid var(--shein-border);
            position: relative;
        }

        .subnav-row {
            display: flex;
            align-items: center;
            list-style: none;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .subnav-row::-webkit-scrollbar { display: none; }

        .subnav-item {
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
            color: #222222;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .subnav-item:hover { color: var(--shein-red); }
        .subnav-item.is-sale { color: var(--shein-red); font-weight: 900; }

        .subnav-tag-badge {
            font-size: 9px;
            font-weight: 800;
            padding: 1px 4px;
            border-radius: 2px;
            color: #ffffff;
            background: var(--shein-red);
            line-height: 1;
        }

        /* SHEIN MEGA MENU DROPDOWN */
        .shein-mega-menu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #ffffff;
            box-shadow: 0 16px 36px rgba(0,0,0,0.12);
            border-top: 1px solid var(--shein-border);
            padding: 30px 40px;
            display: none;
            z-index: 998;
        }

        .subnav-item:hover .shein-mega-menu {
            display: block;
        }

        .mega-menu-inner-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr) 260px;
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .mega-column h4 {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 12px;
            color: #000000;
            border-bottom: 1px solid #f2f2f2;
            padding-bottom: 6px;
        }

        .mega-column ul { list-style: none; }
        .mega-column ul li { margin-bottom: 8px; }
        .mega-column ul li a { color: #666666; font-size: 12px; }
        .mega-column ul li a:hover { color: var(--shein-red); padding-left: 3px; }

        .mega-banner-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 4px;
        }

        /* --- 4. SHEIN PRODUCT CARD (EXACT 5-COLUMN RATIO & HOVER) --- */
        .shein-card-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px 12px;
        }

        .shein-prod-card {
            background: #ffffff;
            position: relative;
            display: flex;
            flex-direction: column;
            transition: box-shadow 0.2s ease;
        }

        .shein-prod-card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        .shein-img-container {
            position: relative;
            width: 100%;
            padding-top: 133.33%; /* Exact Shein 3:4 aspect ratio */
            overflow: hidden;
            background: #f7f7f7;
        }

        .shein-img-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.3s ease, transform 0.4s ease;
        }

        .shein-img-container .img-hover { opacity: 0; }
        .shein-prod-card:hover .shein-img-container .img-primary { opacity: 0; }
        .shein-prod-card:hover .shein-img-container .img-hover { opacity: 1; transform: scale(1.02); }

        .shein-heart-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333333;
            font-size: 15px;
            z-index: 5;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .shein-heart-btn:hover, .shein-heart-btn.active {
            background: #ffffff;
            color: var(--shein-red);
        }

        .shein-discount-tag {
            position: absolute;
            top: 8px;
            left: 8px;
            background: var(--shein-red);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 6px;
            border-radius: 2px;
            z-index: 5;
            line-height: 1;
        }

        .shein-quick-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.85);
            color: #ffffff;
            padding: 9px 0;
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0;
            transform: translateY(100%);
            transition: all 0.2s ease;
            z-index: 6;
            cursor: pointer;
        }

        .shein-prod-card:hover .shein-quick-bar {
            opacity: 1;
            transform: translateY(0);
        }

        .shein-card-body {
            padding: 10px 4px 6px;
        }

        .shein-color-dots {
            display: flex;
            gap: 6px;
            margin-bottom: 6px;
        }

        .color-bubble {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 1px solid #cccccc;
            cursor: pointer;
            transition: transform 0.15s;
        }

        .color-bubble:hover { transform: scale(1.3); }

        .shein-card-brand {
            font-size: 10px;
            font-weight: 800;
            color: #999999;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .shein-card-title {
            font-size: 12px;
            font-weight: 500;
            color: #222222;
            line-height: 1.35;
            height: 32px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            margin-bottom: 6px;
        }

        .shein-card-title:hover { color: var(--shein-red); }

        .shein-price-strip {
            display: flex;
            align-items: baseline;
            gap: 6px;
            margin-bottom: 4px;
        }

        .sale-price {
            font-size: 15px;
            font-weight: 800;
            color: var(--shein-red);
        }

        .orig-price {
            font-size: 11px;
            color: #999999;
            text-decoration: line-through;
        }

        .disc-pct {
            font-size: 11px;
            font-weight: 700;
            color: var(--shein-red);
        }

        .shein-reviews-info {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #767676;
        }

        .rating-stars {
            color: #FFB800;
            font-size: 10px;
        }

        /* --- 5. SLIDE-OUT CART BAG DRAWER --- */
        .drawer-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s;
        }

        .drawer-overlay.active { opacity: 1; visibility: visible; }

        .shein-cart-drawer {
            position: fixed;
            top: 0;
            right: 0;
            width: 440px;
            max-width: 90vw;
            height: 100vh;
            background: #ffffff;
            z-index: 2001;
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: -5px 0 25px rgba(0,0,0,0.15);
        }

        .shein-cart-drawer.active { transform: translateX(0); }

        .cart-header-row {
            padding: 18px 20px;
            border-bottom: 1px solid var(--shein-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-shipping-banner {
            background: #FFF0F6;
            padding: 12px 20px;
            border-bottom: 1px solid #FCE7F3;
            font-size: 12px;
            font-weight: 600;
            color: #D80B65;
        }

        .shipping-meter-bg {
            height: 6px;
            background: #FCE7F3;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 6px;
        }

        .shipping-meter-fill {
            height: 100%;
            background: linear-gradient(90deg, #FF1E74, #F59E0B, #10B981);
            border-radius: 999px;
            transition: width 0.3s;
        }

        .cart-items-container {
            flex: 1;
            overflow-y: auto;
            padding: 16px 20px;
        }

        .cart-item-card {
            display: flex;
            gap: 14px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f2f2f2;
            position: relative;
        }

        .cart-item-card img {
            width: 75px;
            height: 100px;
            object-fit: cover;
            border-radius: 2px;
        }

        .cart-footer-box {
            padding: 20px;
            border-top: 1px solid var(--shein-border);
            background: #ffffff;
        }

        /* --- 6. QUICK VIEW MODAL --- */
        .quick-view-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.6);
            z-index: 2500;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            padding: 20px;
        }

        .quick-view-backdrop.active { opacity: 1; visibility: visible; }

        .quick-modal-inner {
            background: #ffffff;
            width: 860px;
            max-width: 95vw;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 4px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        .modal-close-x {
            position: absolute;
            top: 14px;
            right: 16px;
            font-size: 24px;
            color: #333333;
            cursor: pointer;
            z-index: 10;
        }

        /* --- 7. TOAST NOTIFICATION --- */
        .shein-toast-box {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: linear-gradient(90deg, #1E293B 0%, #6D28D9 60%, #D80B65 100%);
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 24px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 3000;
            transition: transform 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28);
            box-shadow: 0 8px 25px rgba(233, 30, 99, 0.28);
        }

        .shein-toast-box.show { transform: translateX(-50%) translateY(0); }

        /* --- 8. MOBILE BOTTOM APP BAR --- */
        .shein-mobile-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 56px;
            background: #ffffff;
            border-top: 1px solid #FCE7F3;
            z-index: 1500;
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 -2px 14px rgba(233,30,99,0.08);
        }

        .mobile-tab-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 10px;
            font-weight: 700;
            color: #64748B;
            position: relative;
        }

        .mobile-tab-item.active { color: #E91E63; }
        .mobile-tab-item i { font-size: 18px; margin-bottom: 2px; }

        @media (max-width: 900px) {
            .shein-top-ticker .ticker-center, .shein-top-ticker .ticker-right-tools { display: none; }
            .shein-channels-strip, .shein-subnav-strip { display: none; }
            .shein-mobile-bar { display: flex; }
            body { padding-bottom: 56px; }
            .quick-modal-inner { grid-template-columns: 1fr; }
            .trust-badges-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 16px !important; }
            .shein-product-grid { grid-template-columns: repeat(3, 1fr) !important; gap: 12px 10px !important; }
        }

        @media (max-width: 640px) {
            .shein-wrap, .shein-container { padding-left: 12px !important; padding-right: 12px !important; }
            .shein-card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px 8px !important; }
            .shein-product-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 10px 8px !important; }
            .trust-badges-grid { grid-template-columns: 1fr !important; gap: 14px !important; }
            .shein-top-ticker { padding: 0 12px !important; font-size: 10px !important; height: 28px !important; }
            .shein-top-ticker span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 90vw; }
            .j-up-to-top_container { bottom: 64px !important; right: 14px !important; width: 38px !important; height: 38px !important; }
        }
    </style>
    @stack('styles')
    @stack('css')
</head>
<body>

    <!-- PLAYFUL MINI & MAMA RAINBOW BOKEH / BUBBLE THEME BACKDROP -->
    <div id="mmThemeBackdrop" aria-hidden="true" style="position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden;">
        <!-- Top Left Warm Yellow & Peach Splashes -->
        <div style="position: absolute; top: 90px; left: -65px; width: 170px; height: 170px; border-radius: 50%; background: radial-gradient(circle, rgba(250,204,21,0.45) 0%, rgba(251,146,60,0.22) 65%, transparent 100%);"></div>
        <div style="position: absolute; top: 185px; left: 26px; width: 32px; height: 32px; border-radius: 50%; background: rgba(233,30,99,0.20);"></div>
        <div style="position: absolute; top: 245px; left: -24px; width: 88px; height: 88px; border-radius: 50%; background: rgba(56,189,248,0.22);"></div>
        <!-- Mid/Bottom Left Pastel Dots -->
        <div style="position: absolute; top: 52%; left: -40px; width: 120px; height: 120px; border-radius: 50%; background: radial-gradient(circle, rgba(244,114,182,0.28) 0%, transparent 72%);"></div>
        <div style="position: absolute; bottom: 80px; left: 20px; width: 48px; height: 48px; border-radius: 50%; background: rgba(74,222,128,0.28);"></div>
        <div style="position: absolute; bottom: 32px; left: -30px; width: 110px; height: 110px; border-radius: 50%; background: rgba(250,204,21,0.30);"></div>
        <!-- Top Right Sky Blue & Lilac Dots -->
        <div style="position: absolute; top: 105px; right: -45px; width: 145px; height: 145px; border-radius: 50%; background: radial-gradient(circle, rgba(14,165,233,0.28) 0%, rgba(139,92,246,0.16) 70%, transparent 100%);"></div>
        <div style="position: absolute; top: 265px; right: 22px; width: 36px; height: 36px; border-radius: 50%; background: rgba(251,146,60,0.26);"></div>
        <div style="position: absolute; top: 340px; right: -22px; width: 78px; height: 78px; border-radius: 50%; background: rgba(233,30,99,0.18);"></div>
        <!-- Bottom Right Sunny Yellow, Mint Green & Pink Playful Confetti -->
        <div style="position: absolute; bottom: 130px; right: 28px; width: 44px; height: 44px; border-radius: 50%; background: rgba(56,189,248,0.25);"></div>
        <div style="position: absolute; bottom: 48px; right: -38px; width: 155px; height: 155px; border-radius: 50%; background: radial-gradient(circle, rgba(250,204,21,0.48) 0%, rgba(74,222,128,0.30) 65%, transparent 100%);"></div>
        <div style="position: absolute; bottom: 12px; right: 92px; width: 28px; height: 28px; border-radius: 50%; background: rgba(233,30,99,0.24);"></div>
    </div>

    <!-- OFFICIAL SHEIN FULL HEADER -->
    @include('frontend.layouts.header')

    <!-- CONTENT WRAPPER -->
    <main id="main" style="position: relative; z-index: 1;">
        @yield('content')
    </main>

    @if(!request()->routeIs('frontend.home'))
    <!-- 5. TRUST & SERVICE BADGES (DYNAMIC) -->
    @php
        $globalTrustBadges = get_trust_badges();
        $globalBadgeCols = max(1, min(4, count($globalTrustBadges)));
    @endphp
    <section style="background: linear-gradient(90deg, #FFF5F9 0%, #FFFDF2 50%, #F0F9FF 100%); border-top: 1px solid #FCE7F3; border-bottom: 1px solid #FCE7F3; padding: 26px 0; position: relative; z-index: 1;">
        <div class="shein-wrap">
            <div class="trust-badges-grid" style="display:grid; grid-template-columns:repeat({{ $globalBadgeCols }}, 1fr); gap:20px;">
                @foreach($globalTrustBadges as $gBadge)
                    <div style="display:flex; align-items:center; gap:14px; background:#ffffff; padding:14px 16px; border-radius:14px; border:1px solid #FCE7F3; box-shadow:0 3px 10px rgba(233,30,99,0.05);">
                        <div style="width:44px; height:44px; border-radius:50%; background:{{ $gBadge['bg_color'] ?? '#FCE7F3' }}; color:{{ $gBadge['color'] ?? '#E91E63' }}; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
                            <i class="{{ $gBadge['icon'] ?? 'fa-solid fa-star' }}"></i>
                        </div>
                        <div>
                            <div style="font-size:12px; font-weight:800; color:#1E293B; text-transform:uppercase;">{{ $gBadge['title'] ?? '' }}</div>
                            <div style="font-size:11px; color:#64748B;">{{ $gBadge['subtitle'] ?? '' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif


    <!-- 7. OFFICIAL SHEIN FOOTER -->
    @include('frontend.layouts.footer')

    <!-- 8. SLIDE-OUT CART BAG DRAWER -->
    <div class="drawer-overlay" id="drawerOverlay" onclick="closeCartDrawer()"></div>
    <div class="shein-cart-drawer" id="sheinCartDrawer">
        <div class="cart-header-row">
            <div style="font-size:15px; font-weight:800; text-transform:uppercase;">Shopping Bag (<span id="drawerBagCount">0</span>)</div>
            <button onclick="closeCartDrawer()" style="font-size:20px; color:#666;"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="cart-shipping-banner">
            <div id="drawerMeterText">🚚 Delivery Charge: <strong>৳ 70</strong> (Dhaka) | <strong>৳ 150</strong> (Outside Dhaka Advance)</div>
            <div class="shipping-meter-bg">
                <div class="shipping-meter-fill" id="drawerMeterFill" style="width:100%;"></div>
            </div>
        </div>

        <div class="cart-items-container" id="drawerCartList">
            <!-- Populated via JS -->
        </div>

        <div class="cart-footer-box">
            <div style="display:flex; gap:8px; margin-bottom:12px;">
                <input type="text" id="drawerPromoInput" placeholder="Promo Code (NEW15)" style="flex:1; height:38px; border:1.5px solid #FBCFE8; border-radius:999px; padding:0 14px; font-size:12px; text-transform:uppercase; outline:none;">
                <button type="button" onclick="applyDrawerPromo()" style="background:linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color:#fff; font-size:11px; font-weight:800; padding:0 18px; border-radius:999px; text-transform:uppercase;">APPLY</button>
            </div>

            <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:5px; color:#64748B;">
                <span>Subtotal</span>
                <span id="drawerSubtotalText">৳ 0.00</span>
            </div>
            <div id="drawerDiscountRow" style="display:none; justify-content:space-between; font-size:12px; margin-bottom:5px; color:#E91E63;">
                <span>Discount (<span id="drawerDiscountCode"></span>)</span>
                <span id="drawerDiscountVal">-৳ 0.00</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:5px; color:#64748B;">
                <span>Shipping</span>
                <span id="drawerShippingVal">৳ 70.00</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:15px; font-weight:900; color:#1E293B; border-top:1px solid #FCE7F3; padding-top:8px; margin-top:8px;">
                <span>Estimated Total</span>
                <span id="drawerTotalText" style="color:#E91E63;">৳ 0.00</span>
            </div>

            <div style="display:flex; gap:10px; margin-top:12px;">
                <a href="{{ route('frontend.cart') }}" class="btn-shein-outline" style="margin-bottom:0; flex:1; padding:12px 0;">VIEW BAG</a>
                <button type="button" class="btn-shein-black" style="margin-bottom:0; flex:1; padding:12px 0;" onclick="checkoutAction()">CHECKOUT</button>
            </div>
        </div>
    </div>

    <!-- 9. QUICK VIEW PRODUCT MODAL -->
    <div class="quick-view-backdrop" id="quickViewBackdrop" onclick="if(event.target === this) closeQuickModal()">
        <div class="quick-modal-inner">
            <button class="modal-close-x" onclick="closeQuickModal()"><i class="fa-solid fa-xmark"></i></button>
            <div style="padding:24px; background:#fbfbfb;">
                <img id="qModalImg" src="" alt="View" style="width:100%; height:400px; object-fit:cover; border-radius:2px;">
            </div>
            <div style="padding:28px; display:flex; flex-direction:column;">
                <span id="qModalBrand" style="font-size:11px; font-weight:800; color:#999; text-transform:uppercase;"></span>
                <h3 id="qModalTitle" style="font-size:17px; font-weight:700; margin:4px 0 10px; line-height:1.35;"></h3>
                <div style="display:flex; align-items:baseline; gap:10px; margin-bottom:14px;">
                    <span id="qModalPrice" style="font-size:22px; font-weight:900; color:var(--shein-red);"></span>
                    <span id="qModalOrigPrice" style="font-size:13px; color:#999; text-decoration:line-through;"></span>
                    <span id="qModalDisc" style="font-size:12px; font-weight:800; color:var(--shein-red);"></span>
                </div>

                <div style="margin-bottom:14px;">
                    <div style="font-size:12px; font-weight:700; margin-bottom:6px;">Select Size:</div>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;" id="qModalSizes"></div>
                </div>

                <div style="margin-bottom:18px;">
                    <div style="font-size:12px; font-weight:700; margin-bottom:6px;">Quantity:</div>
                    <div style="display:flex; align-items:center; border:1px solid #ccc; width:fit-content;">
                        <button style="width:30px; height:30px;" onclick="adjustQModalQty(-1)">-</button>
                        <span id="qModalQtyVal" style="width:36px; text-align:center; font-weight:700;">1</span>
                        <button style="width:30px; height:30px;" onclick="adjustQModalQty(1)">+</button>
                    </div>
                </div>

                <button type="button" class="btn-shein-black" onclick="submitQModalToBag()" style="padding:14px 0; margin-bottom:10px;">
                    <i class="fa-solid fa-bag-shopping"></i> ADD TO BAG
                </button>

                <div style="font-size:11px; color:#666; line-height:1.6; margin-top:10px;">
                    ✓ Inside Dhaka Delivery: ৳ 70 | Outside Dhaka: ৳ 150 (Advance)<br>
                    ✓ 20-Day Easy Return Policy<br>
                    ✓ Cash on Delivery Available
                </div>
            </div>
        </div>
    </div>

    <!-- 10. SPECIAL DEALS POPUP (1:1 SHEIN OFFICIAL) -->
    @include('frontend.partials.welcome-popup')

    <!-- 11. TOAST NOTIFICATION -->
    <div class="shein-toast-box" id="sheinToast">
        <i class="fa-solid fa-circle-check" style="color:#4ADE80;"></i>
        <span id="toastText">Item added to bag!</span>
    </div>

    <!-- 11. MOBILE BOTTOM APP BAR -->
    <div class="shein-mobile-bar">
        <a href="{{ route('frontend.home') }}" class="mobile-tab-item active">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('frontend.category', 'all') }}" class="mobile-tab-item">
            <i class="fa-solid fa-table-cells-large"></i>
            <span>Category</span>
        </a>
        <a href="{{ route('frontend.category', 'new-in') }}" class="mobile-tab-item">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            <span>New In</span>
        </a>
        <a href="{{ route('frontend.wishlist') }}" class="mobile-tab-item">
            <i class="fa-regular fa-heart"></i>
            <span>Wishlist</span>
        </a>
        <div class="mobile-tab-item" onclick="openCartDrawer()">
            <i class="fa-solid fa-bag-shopping"></i>
            <span>Bag</span>
            <span class="shein-badge-num" id="mobileCartNum" style="position:absolute; top:-2px; right:14px; font-size:9px; width:15px; height:15px;">0</span>
        </div>
        <a href="{{ route('frontend.login') }}" class="mobile-tab-item">
            <i class="fa-regular fa-user"></i>
            <span>Me</span>
        </a>
    </div>

    <!-- JAVASCRIPT GLOBAL STATE -->
    <script>
        let sheinCart = JSON.parse(localStorage.getItem('shein_cart') || '[]');
        let sheinWishlist = JSON.parse(localStorage.getItem('shein_wishlist') || '[]');
        let discountRate = 0;
        let discountCodeName = '';
        let currentModalItem = null;
        let currentModalChosenSize = 'M';
        let currentModalQty = 1;

        document.addEventListener('DOMContentLoaded', () => {
            refreshCartUI();
            refreshWishlistUI();
            setupSearchUI();

            // Setup User Dropdown
            const userContainer = document.querySelector('.bsc-user-container');
            const userDropdown = document.getElementById('sheinUserDropdown');
            if (userContainer && userDropdown) {
                userContainer.style.position = 'relative';
                userContainer.addEventListener('mouseenter', () => userDropdown.style.display = 'block');
                userContainer.addEventListener('mouseleave', () => userDropdown.style.display = 'none');
            }

            // Close categories flyout on outside click
            document.addEventListener('click', (e) => {
                const flyout = document.getElementById('sheinCategoriesFlyout');
                const btn = document.querySelector('.first-cate');
                if (flyout && btn && !flyout.contains(e.target) && !btn.contains(e.target)) {
                    flyout.style.display = 'none';
                }
            });

            // Initialize all swiper containers
            setTimeout(() => {
                document.querySelectorAll('swiper-container').forEach(sw => {
                    if (typeof sw.initialize === 'function') {
                        try { sw.initialize(); } catch(e) {}
                    }
                });
            }, 100);
        });

        function isHomeSidebarVisible() {
            const sb = document.querySelector('.mm-hero-cats-sidebar');
            return sb && window.innerWidth > 900 && window.scrollY < 320;
        }

        function toggleCategoriesMenu(forceState) {
            const el = document.getElementById('sheinCategoriesFlyout');
            const chevron = document.getElementById('sheinCatChevron');
            if (!el) return;

            if (isHomeSidebarVisible() && forceState !== false) {
                el.style.display = 'none';
                if (chevron) chevron.style.transform = 'rotate(0deg)';
                const sb = document.querySelector('.mm-hero-cats-sidebar');
                if (sb && typeof forceState !== 'boolean') {
                    sb.style.boxShadow = '0 0 0 3px rgba(233,30,99,0.35)';
                    setTimeout(() => { sb.style.boxShadow = '0 4px 18px rgba(233,30,99,0.06)'; }, 700);
                }
                return;
            }

            const isOpen = (typeof forceState === 'boolean') ? !forceState : (el.style.display === 'block');
            if (isOpen) {
                el.style.display = 'none';
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            } else {
                el.style.display = 'block';
                if (chevron) chevron.style.transform = 'rotate(180deg)';
            }
        }

        function showMegaTab(tabId, linkEl) {
            document.querySelectorAll('.mega-cat-panel').forEach(p => p.style.display = 'none');
            const target = document.getElementById('tab-' + tabId);
            if (target) target.style.display = 'block';

            document.querySelectorAll('.mega-cat-link').forEach(l => {
                l.classList.remove('active');
                l.style.background = '#ffffff';
                l.style.fontWeight = '500';
                l.style.borderLeftColor = 'transparent';
                l.style.color = '#1E293B';
                const icon = l.querySelector('i');
                if (icon) icon.style.color = '#CBD5E1';
            });
            if (linkEl) {
                linkEl.classList.add('active');
                linkEl.style.background = '#FFF0F6';
                linkEl.style.fontWeight = '700';
                linkEl.style.borderLeftColor = '#E91E63';
                linkEl.style.color = '#E91E63';
                const icon = linkEl.querySelector('i');
                if (icon) icon.style.color = '#E91E63';
            }
        }

        document.addEventListener('click', function(e) {
            const flyout = document.getElementById('sheinCategoriesFlyout');
            const btn = document.getElementById('sheinCatBtn');
            if (flyout && btn && !flyout.contains(e.target) && !btn.contains(e.target)) {
                toggleCategoriesMenu(false);
            }
        });

        // Categories Mega Menu hover listeners
        document.addEventListener('DOMContentLoaded', function() {
            let catMenuTimer = null;
            const catBtn = document.getElementById('sheinCatBtn');
            const flyout = document.getElementById('sheinCategoriesFlyout');

            if (catBtn && flyout) {
                catBtn.addEventListener('mouseenter', () => {
                    if (isHomeSidebarVisible()) return;
                    if (catMenuTimer) clearTimeout(catMenuTimer);
                    toggleCategoriesMenu(true);
                });
                catBtn.addEventListener('mouseleave', () => {
                    catMenuTimer = setTimeout(() => {
                        toggleCategoriesMenu(false);
                    }, 300);
                });
                flyout.addEventListener('mouseenter', () => {
                    if (catMenuTimer) clearTimeout(catMenuTimer);
                });
                flyout.addEventListener('mouseleave', () => {
                    catMenuTimer = setTimeout(() => {
                        toggleCategoriesMenu(false);
                    }, 300);
                });
            }
        });

        function scrollCatNav(distance) {
            const nav = document.getElementById('categoryNavInner');
            if (nav) {
                nav.scrollBy({ left: distance, behavior: 'smooth' });
            }
        }

        function setupSearchUI() {
            const input = document.getElementById('headerSearchBox');
            const popup = document.getElementById('search-suggestions');
            if (!input || !popup) return;
            input.addEventListener('focus', () => popup.style.display = 'block');
            input.addEventListener('blur', () => setTimeout(() => popup.style.display = 'none', 300));
        }

        function runSearch(term) {
            const input = document.getElementById('headerSearchBox');
            if (input) {
                input.value = term;
                input.form.submit();
            }
        }

        // Cart Drawer
        function openCartDrawer() {
            renderDrawerItems();
            document.getElementById('sheinCartDrawer').classList.add('active');
            document.getElementById('drawerOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeCartDrawer() {
            document.getElementById('sheinCartDrawer').classList.remove('active');
            document.getElementById('drawerOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        function addToBag(item, size = '', color = '', qtyToAdd = 1) {
            const normSize = (size === null || size === undefined) ? '' : String(size);
            const normColor = (color === null || color === undefined) ? '' : String(color);
            const maxStock = (typeof item.max_stock === 'number') ? item.max_stock : ((typeof item.stock_qty === 'number') ? Math.floor(item.stock_qty) : null);
            const addCount = Math.max(1, parseInt(qtyToAdd, 10) || 1);

            if (maxStock !== null && maxStock <= 0) {
                showToast('⚠️ Sorry, this product is out of stock!');
                return false;
            }

            const matchIndex = sheinCart.findIndex(c => c.id === item.id && (c.size || '') === normSize && (c.color || '') === normColor);
            const currentQty = matchIndex > -1 ? (parseInt(sheinCart[matchIndex].qty, 10) || 0) : 0;

            if (maxStock !== null && (currentQty + addCount) > maxStock) {
                showToast(`⚠️ Stock limit! Only ${maxStock} pcs available${currentQty > 0 ? ` (${currentQty} already in your bag)` : ''}.`);
                return false;
            }

            if (matchIndex > -1) {
                sheinCart[matchIndex].qty = currentQty + addCount;
                if (maxStock !== null) sheinCart[matchIndex].max_stock = maxStock;
                if (item.variation_id) sheinCart[matchIndex].variation_id = item.variation_id;
            } else {
                sheinCart.push({
                    id: item.id,
                    variation_id: item.variation_id || null,
                    name: item.name,
                    price: parseFloat(item.price),
                    image: item.image_primary || item.image || item.img,
                    size: normSize,
                    color: normColor,
                    max_stock: maxStock,
                    qty: addCount
                });
            }
            saveSheinCart();
            const labelParts = [normColor, normSize].filter(Boolean).join(' / ');
            showToast(`🛍️ Added "${item.name.substring(0, 24)}..."${labelParts ? ` (${labelParts})` : ''} to Bag!`);
            openCartDrawer();
            return true;
        }

        function saveSheinCart() {
            localStorage.setItem('shein_cart', JSON.stringify(sheinCart));
            refreshCartUI();
            renderDrawerItems();
        }

        function refreshCartUI() {
            const total = sheinCart.reduce((sum, item) => sum + item.qty, 0);
            const b1 = document.getElementById('navCartBadge');
            const b2 = document.getElementById('mobileCartNum');
            const b3 = document.getElementById('drawerBagCount');
            if (b1) b1.innerText = total;
            if (b2) b2.innerText = total;
            if (b3) b3.innerText = total;
        }

        function renderDrawerItems() {
            const list = document.getElementById('drawerCartList');
            if (!list) return;

            if (sheinCart.length === 0) {
                list.innerHTML = `
                    <div style="text-align:center; padding:60px 20px;">
                        <i class="fa-solid fa-bag-shopping" style="font-size:48px; color:#ddd; margin-bottom:12px;"></i>
                        <h4 style="font-size:15px; font-weight:800; margin-bottom:4px;">Your Bag is empty</h4>
                        <p style="color:#767676; font-size:12px; margin-bottom:16px;">Shop 10,000+ top trending items on sale!</p>
                        <a href="{{ route('frontend.category', 'sale') }}" class="btn-shein-black" style="display:inline-block; padding:10px 24px; width:auto;" onclick="closeCartDrawer()">SHOP NOW</a>
                    </div>
                `;
                calculateDrawerTotals(0);
                return;
            }

            let subtotal = 0;
            let html = '';
            sheinCart.forEach((item, idx) => {
                const rowTotal = item.price * item.qty;
                subtotal += rowTotal;
                html += `
                    <div class="cart-item-card">
                        <img src="${item.image}" alt="${item.name}">
                        <div style="flex:1;">
                            <div style="font-size:12px; font-weight:600; line-height:1.3; margin-bottom:4px;">${item.name}</div>
                            <div style="font-size:11px; color:#767676; margin-bottom:6px;">
                                ${item.color ? `Color: <strong>${item.color}</strong>` : ''}
                                ${item.color && item.size ? ' • ' : ''}
                                ${item.size ? `Size: <strong>${item.size}</strong>` : ''}
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:13px; font-weight:800; color:var(--shein-red);">৳ ${item.price.toFixed(2)}</span>
                                <div style="display:flex; align-items:center; border:1px solid #ddd; border-radius:2px;">
                                    <button style="width:22px; height:22px;" onclick="alterCartQty(${idx}, -1)">-</button>
                                    <span style="width:26px; text-align:center; font-size:11px; font-weight:700;">${item.qty}</span>
                                    <button style="width:22px; height:22px;" onclick="alterCartQty(${idx}, 1)">+</button>
                                </div>
                            </div>
                        </div>
                        <button onclick="deleteCartRow(${idx})" style="position:absolute; top:0; right:0; color:#999; font-size:14px;"><i class="fa-regular fa-trash-can"></i></button>
                    </div>
                `;
            });
            list.innerHTML = html;
            calculateDrawerTotals(subtotal);
        }

        function alterCartQty(idx, d) {
            if (!sheinCart[idx]) return;
            const nextQty = sheinCart[idx].qty + d;
            const maxStock = (typeof sheinCart[idx].max_stock === 'number') ? sheinCart[idx].max_stock : null;
            if (d > 0 && maxStock !== null && nextQty > maxStock) {
                showToast(`⚠️ Maximum available stock is ${maxStock} pcs!`);
                return;
            }
            sheinCart[idx].qty = nextQty;
            if (sheinCart[idx].qty <= 0) sheinCart.splice(idx, 1);
            saveSheinCart();
        }

        function deleteCartRow(idx) {
            sheinCart.splice(idx, 1);
            saveSheinCart();
            showToast('Item removed from shopping bag');
        }

        function calculateDrawerTotals(subtotal) {
            const meterText = document.getElementById('drawerMeterText');
            const meterFill = document.getElementById('drawerMeterFill');

            if (meterText) {
                meterText.innerHTML = `🚚 Delivery Charge: <strong>৳ 70</strong> (Dhaka) &bull; <strong>৳ 150 Advance</strong> (Outside Dhaka)`;
            }
            if (meterFill) {
                meterFill.style.width = subtotal > 0 ? '100%' : '0%';
            }

            const discount = subtotal * discountRate;
            const shipping = subtotal === 0 ? 0.00 : 70.00;
            const finalTotal = Math.max(0, subtotal - discount + shipping);

            document.getElementById('drawerSubtotalText').innerText = `৳ ${subtotal.toFixed(2)}`;
            if (discountRate > 0) {
                document.getElementById('drawerDiscountRow').style.display = 'flex';
                document.getElementById('drawerDiscountCode').innerText = discountCodeName;
                document.getElementById('drawerDiscountVal').innerText = `-৳ ${discount.toFixed(2)}`;
            } else {
                document.getElementById('drawerDiscountRow').style.display = 'none';
            }

            document.getElementById('drawerShippingVal').innerText = shipping === 0 ? '৳ 0.00' : `৳ ${shipping.toFixed(2)}`;
            document.getElementById('drawerTotalText').innerText = `৳ ${finalTotal.toFixed(2)}`;
        }

        function applyDrawerPromo() {
            const input = document.getElementById('drawerPromoInput');
            const code = input.value.trim().toUpperCase();
            if (!code) return;

            if (code === 'NEW15') {
                discountRate = 0.15;
                discountCodeName = code;
                showToast(`🎉 15% OFF applied via code ${code}!`);
            } else if (code === 'NEW29') {
                discountRate = 0.29;
                discountCodeName = code;
                showToast(`🎉 29% OFF Welcome Deal applied via code ${code}!`);
            } else if (code === 'NEW36') {
                discountRate = 0.36;
                discountCodeName = code;
                showToast(`🎉 36% OFF Welcome Deal applied via code ${code}!`);
            } else if (code === 'NEW38') {
                discountRate = 0.38;
                discountCodeName = code;
                showToast(`🎉 38% OFF Super Welcome Deal applied via code ${code}!`);
            } else if (code === 'MY10' || code === 'SHEIN10') {
                discountRate = 0.10;
                discountCodeName = code;
                showToast(`🎉 10% OFF applied via code ${code}!`);
            } else if (code === 'MY25') {
                discountRate = 0.20;
                discountCodeName = code;
                showToast(`🎉 20% OFF applied via code ${code}!`);
            } else if (code === 'MY50') {
                discountRate = 0.25;
                discountCodeName = code;
                showToast(`🎉 25% OFF applied via code ${code}!`);
            } else {
                showToast(`❌ Invalid or expired coupon: ${code}`);
                return;
            }
            renderDrawerItems();
        }

        function checkoutAction() {
            if (sheinCart.length === 0) {
                showToast('Your shopping bag is empty.');
                return;
            }
            showToast('🚀 Proceeding to ' + {!! json_encode(get_setting('com_name') ?: 'FAST IT') !!} + ' Secured Checkout...');
            setTimeout(() => {
                window.location.href = "{{ route('frontend.checkout') }}";
            }, 400);
        }

        // Wishlist
        function toggleWishlist(item) {
            const idx = sheinWishlist.findIndex(w => w.id === item.id);
            if (idx > -1) {
                sheinWishlist.splice(idx, 1);
                showToast('Removed from Wishlist');
            } else {
                sheinWishlist.push(item);
                showToast('❤️ Added to Wishlist!');
            }
            localStorage.setItem('shein_wishlist', JSON.stringify(sheinWishlist));
            refreshWishlistUI();
        }

        function refreshWishlistUI() {
            const total = sheinWishlist.length;
            const b = document.getElementById('navWishlistBadge');
            if (b) b.innerText = total;

            document.querySelectorAll('.shein-heart-btn').forEach(btn => {
                const pid = parseInt(btn.dataset.id);
                if (sheinWishlist.some(w => w.id === pid)) {
                    btn.classList.add('active');
                    btn.innerHTML = '<i class="fa-solid fa-heart" style="color:var(--shein-red);"></i>';
                } else {
                    btn.classList.remove('active');
                    btn.innerHTML = '<i class="fa-regular fa-heart"></i>';
                }
            });
        }

        // Voucher Coupon Collection
        function collectCoupon(code, btn) {
            btn.style.background = '#E8F5E9';
            btn.style.color = '#2E7D32';
            btn.innerText = 'COLLECTED ✓';
            showToast(`🎉 Coupon "${code}" collected and applied to your account!`);
            document.getElementById('drawerPromoInput').value = code;
            applyDrawerPromo();
        }

        // Quick View Modal
        function openQuickModal(item) {
            currentModalItem = item;
            currentModalQty = 1;
            const modalSizes = Array.isArray(item.sizes) ? item.sizes.filter(Boolean) : [];
            currentModalChosenSize = modalSizes.length > 0 ? modalSizes[0] : '';

            document.getElementById('qModalImg').src = item.image_primary || item.image || item.img;
            document.getElementById('qModalBrand').innerText = item.brand || {!! json_encode(get_setting('com_name') ?: 'FAST IT') !!};
            document.getElementById('qModalTitle').innerText = item.name;
            document.getElementById('qModalPrice').innerText = `৳ ${parseFloat(item.price).toFixed(2)}`;
            document.getElementById('qModalOrigPrice').innerText = `৳ ${parseFloat(item.original_price || item.orig_price || item.price * 1.8).toFixed(2)}`;
            document.getElementById('qModalDisc').innerText = item.discount ? `-${item.discount}%` : '-50%';
            document.getElementById('qModalQtyVal').innerText = currentModalQty;

            const box = document.getElementById('qModalSizes');
            box.innerHTML = '';
            if (modalSizes.length > 0) {
                box.parentElement.style.display = '';
                modalSizes.forEach(sz => {
                    const b = document.createElement('button');
                    b.style.cssText = `border:1.5px solid ${sz === currentModalChosenSize ? '#E91E63' : '#F3E8F0'}; background:${sz === currentModalChosenSize ? '#E91E63' : '#fff'}; color:${sz === currentModalChosenSize ? '#fff' : '#1E293B'}; padding:5px 12px; font-size:11px; font-weight:700; border-radius:999px;`;
                    b.innerText = sz;
                    b.onclick = () => {
                        currentModalChosenSize = sz;
                        box.querySelectorAll('button').forEach(btn => {
                            btn.style.border = '1.5px solid #F3E8F0';
                            btn.style.background = '#fff';
                            btn.style.color = '#1E293B';
                        });
                        b.style.border = '1.5px solid #E91E63';
                        b.style.background = '#E91E63';
                        b.style.color = '#fff';
                    };
                    box.appendChild(b);
                });
            } else {
                box.parentElement.style.display = 'none';
            }

            document.getElementById('quickViewBackdrop').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeQuickModal() {
            document.getElementById('quickViewBackdrop').classList.remove('active');
            document.body.style.overflow = '';
        }

        function adjustQModalQty(d) {
            const maxStock = (currentModalItem && typeof currentModalItem.stock_qty === 'number') ? Math.floor(currentModalItem.stock_qty) : null;
            const nextQty = currentModalQty + d;
            if (d > 0 && maxStock !== null && nextQty > maxStock) {
                showToast(`⚠️ Maximum available stock is ${maxStock} pcs!`);
                return;
            }
            currentModalQty = Math.max(1, nextQty);
            document.getElementById('qModalQtyVal').innerText = currentModalQty;
        }

        function submitQModalToBag() {
            if (!currentModalItem) return;
            const color = (Array.isArray(currentModalItem.colors) && currentModalItem.colors.length > 0) ? currentModalItem.colors[0] : '';
            if (addToBag(currentModalItem, currentModalChosenSize, color, currentModalQty)) {
                closeQuickModal();
            }
        }

        function showToast(msg) {
            const toast = document.getElementById('sheinToast');
            document.getElementById('toastText').innerText = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
    </script>
    @include('frontend.partials.floating-chat')
    @stack('scripts')
</body>
</html>
