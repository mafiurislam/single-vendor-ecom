<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $settings['primary_color'] ?? '#d97676' }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $settings['site_name'] ?? 'Aachho' }}">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="{{ $settings['favicon_url'] ?? '/images/favicon.png' }}">
    <title>{{ $settings['site_name'] ?? 'Aachho' }} — Handcrafted Ethnic &amp; Fusion Wear Online | Jaipur</title>
    <link rel="icon" type="image/png" href="{{ $settings['favicon_url'] ?? '/images/favicon.png' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Tenor+Sans&display=swap" rel="stylesheet">
    <style>
        :root {
            --colorBody: #ffffff;
            --colorBodyLightDim: #fafafa;
            --colorBodyMediumDim: #f5f5f5;
            --colorBodyDim: #f2f2f2;
            --colorCream: {{ $settings['cream_bg_color'] ?? '#fff5e8' }};
            --colorNav: #ffffff;
            --colorNavText: {{ $settings['text_color'] ?? '#404040' }};
            --colorAnnouncement: {{ $settings['announcement_bg'] ?? '#404040' }};
            --colorAnnouncementText: #ffffff;
            --colorBtnPrimary: {{ $settings['primary_color'] ?? '#d97676' }};
            --colorBtnPrimaryLight: #e49e9e;
            --colorBtnPrimaryDim: {{ $settings['primary_hover_color'] ?? '#d36262' }};
            --colorBtnPrimaryText: #ffffff;
            --colorSaleTag: {{ $settings['primary_color'] ?? '#d97676' }};
            --colorCartDot: #d46d6e;
            --colorTextSavings: #d46d6e;
            --colorTextBody: {{ $settings['text_color'] ?? '#404040' }};
            --colorPrice: {{ $settings['text_color'] ?? '#404040' }};
            --colorBorder: {{ $settings['border_color'] ?? '#e8e8e1' }};
            --colorFooter: {{ $settings['footer_bg_color'] ?? '#fdeee7' }};
            --colorFooterText: {{ $settings['text_color'] ?? '#404040' }};
            --buttonRadius: 3px;
            --fontHeading: 'Tenor Sans', sans-serif;
            --fontBody: 'Outfit', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--colorBody);
            color: var(--colorTextBody);
            font-family: var(--fontBody);
            font-weight: 300;
            font-size: 16px;
            line-height: 1.45;
            letter-spacing: 0.025em;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .tenor-heading {
            font-family: var(--fontHeading);
            font-weight: 400;
            line-height: 1.4;
            color: var(--colorTextBody);
        }

        a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        img {
            max-width: 100%;
            display: block;
        }

        button {
            font-family: var(--fontBody);
            cursor: pointer;
        }

        /* Announcement Bar */
        .announcement-bar {
            background: var(--colorAnnouncement);
            color: var(--colorAnnouncementText);
            text-align: center;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        /* Header Layout (--center matching Aachho Shopify theme) */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--colorNav);
            border-bottom: 1px solid var(--colorBorder);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .header-top-row {
            max-width: 1440px;
            margin: 0 auto;
            padding: 14px 28px 10px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .slide-menu-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            border: 1px solid var(--colorBorder);
            padding: 8px 13px;
            border-radius: var(--buttonRadius);
            color: var(--colorTextBody);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            transition: all 0.2s;
        }

        .slide-menu-trigger:hover {
            border-color: var(--colorBtnPrimary);
            color: var(--colorBtnPrimary);
        }

        .search-box-wrap {
            position: relative;
            width: 310px;
            max-width: 100%;
        }

        .st-search-input {
            width: 100%;
            height: 38px;
            padding: 0 64px 0 14px;
            border: 1px solid var(--colorBorder);
            border-radius: 4px;
            font-family: var(--fontBody);
            font-size: 14px;
            font-weight: 300;
            color: var(--colorTextBody);
            background: #ffffff;
            outline: none;
            transition: border-color 0.2s;
        }

        .st-search-input:focus {
            border-color: var(--colorBtnPrimary);
        }

        .st-search-clear-btn {
            position: absolute;
            right: 36px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: none;
            background: #eee;
            color: #555;
            font-size: 13px;
            line-height: 1;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .st-search-icon {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            color: #666;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 3px;
            transition: color 0.2s, background 0.2s;
        }

        .st-search-icon:hover {
            color: var(--colorBtnPrimary);
            background: var(--colorCream);
        }

        .search-category-match {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 14px;
            background: var(--colorCream);
            border-bottom: 1px solid #eedbc2;
            cursor: pointer;
            transition: background 0.15s;
        }

        .search-category-match:hover {
            background: #fbead5;
        }

        .search-view-all-row {
            display: block;
            text-align: center;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 600;
            color: var(--colorBtnPrimary);
            background: #fffaf7;
            border-top: 1px solid #f0e4d8;
            cursor: pointer;
        }

        .search-view-all-row:hover {
            background: var(--colorCream);
        }

        .search-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 380px;
            max-height: 440px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid var(--colorBorder);
            border-radius: 4px;
            box-shadow: 0 12px 32px rgba(0,0,0,0.12);
            z-index: 1200;
            display: none;
        }

        .search-dropdown.active {
            display: block;
        }

        .search-result-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-bottom: 1px solid #f3f3f3;
            cursor: pointer;
            transition: background 0.15s;
        }

        .search-result-item:hover {
            background: var(--colorCream);
        }

        .search-result-item img {
            width: 46px;
            height: 58px;
            object-fit: cover;
            border-radius: 2px;
        }

        .header-logo h1 {
            margin: 0;
            line-height: 1;
        }

        .header-logo img {
            height: 52px;
            width: auto;
            margin: 0 auto;
        }

        .header-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 18px;
        }

        .header-icon-btn {
            position: relative;
            background: none;
            border: none;
            color: var(--colorTextBody);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            transition: color 0.2s;
        }

        .header-icon-btn:hover {
            color: var(--colorBtnPrimary);
        }

        .badge-dot {
            position: absolute;
            top: 0;
            right: -2px;
            background: var(--colorCartDot);
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            min-width: 17px;
            height: 17px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        /* Profile Dropdown (.bottom-profile-dropdown) */
        .profile-dropdown-wrap {
            position: relative;
        }

        .profile-dropdown-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 220px;
            background: #ffffff;
            border: 1px solid var(--colorBorder);
            border-radius: 4px;
            box-shadow: 0 10px 28px rgba(0,0,0,0.1);
            padding: 8px 0;
            display: none;
            z-index: 1200;
        }

        .profile-dropdown-wrap:hover .profile-dropdown-menu,
        .profile-dropdown-menu.active {
            display: block;
        }

        .profile-dropdown-menu a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            font-size: 14px;
            color: var(--colorTextBody);
            border-bottom: 1px solid #f7f7f7;
        }

        .profile-dropdown-menu a:hover {
            background: var(--colorCream);
            color: var(--colorBtnPrimary);
        }

        /* 12-Item Centered Navigation Bar */
        .header-nav-row {
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 4px;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 11px 13px;
            font-size: 15px;
            font-weight: 300;
            color: var(--colorNavText);
            letter-spacing: 0.03em;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            cursor: pointer;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--colorBtnPrimary);
            border-bottom-color: var(--colorBtnPrimary);
        }

        .nav-link .nav-badge {
            font-size: 9px;
            font-weight: 600;
            background: var(--colorBtnPrimary);
            color: #fff;
            padding: 1px 5px;
            border-radius: 2px;
            letter-spacing: 0.05em;
            margin-left: 3px;
        }

        /* Dropdown & 5-Column Mega Menu */
        .nav-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 210px;
            background: #ffffff;
            border: 1px solid var(--colorBorder);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            padding: 12px 0;
            display: none;
            z-index: 1100;
        }

        .nav-item:hover .nav-dropdown {
            display: block;
        }

        .nav-dropdown a {
            display: block;
            padding: 8px 18px;
            font-size: 14px;
            color: var(--colorTextBody);
        }

        .nav-dropdown a:hover {
            background: var(--colorCream);
            color: var(--colorBtnPrimary);
        }

        .mega-menu {
            position: absolute;
            top: 100%;
            left: -260px;
            width: 980px;
            background: #ffffff;
            border: 1px solid var(--colorBorder);
            box-shadow: 0 14px 36px rgba(0,0,0,0.1);
            padding: 26px 32px;
            display: none;
            grid-template-columns: repeat(5, 1fr);
            gap: 24px;
            z-index: 1100;
        }

        .nav-item:hover .mega-menu {
            display: grid;
        }

        .mega-col h4 {
            font-family: var(--fontHeading);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--colorBtnPrimary);
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--colorBorder);
        }

        .mega-col a {
            display: block;
            padding: 6px 0;
            font-size: 14px;
            color: var(--colorTextBody);
        }

        .mega-col a:hover {
            color: var(--colorBtnPrimary);
            padding-left: 4px;
        }

        /* Slide-Out Menu Drawer (Left) */
        .drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(26, 26, 26, 0.45);
            z-index: 2000;
            display: none;
        }

        .drawer-backdrop.active {
            display: block;
        }

        .slide-menu-drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 360px;
            max-width: 90vw;
            background: #ffffff;
            z-index: 2100;
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--colorBorder);
        }

        .slide-menu-drawer.active {
            transform: translateX(0);
        }

        .slide-menu-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--colorBorder);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--colorFooter);
        }

        .slide-menu-body {
            flex: 1;
            overflow-y: auto;
            padding: 12px 0;
        }

        .slide-nav-group {
            border-bottom: 1px solid #f2f2f2;
        }

        .slide-nav-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 20px;
            font-size: 15px;
            font-weight: 400;
            color: var(--colorTextBody);
            cursor: pointer;
        }

        .slide-nav-main:hover {
            background: var(--colorCream);
            color: var(--colorBtnPrimary);
        }

        .slide-nav-children {
            background: #fafafa;
            padding: 6px 0 10px 32px;
            display: none;
        }

        .slide-nav-children.open {
            display: block;
        }

        .slide-nav-children a {
            display: block;
            padding: 7px 14px;
            font-size: 14px;
            color: #555;
        }

        .slide-nav-children a:hover {
            color: var(--colorBtnPrimary);
        }

        .slide-menu-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--colorBorder);
            background: var(--colorCream);
            display: grid;
            gap: 8px;
        }

        .admin-quick-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px 16px;
            background: #404040;
            color: #ffffff;
            border-radius: var(--buttonRadius);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .admin-quick-btn:hover {
            background: var(--colorBtnPrimary);
            color: #fff;
        }

        /* Homepage Sections & Full-Width Auto-Sliding Hero Banner Carousel */
        .hero-banner-carousel-section {
            width: 100%;
            background: linear-gradient(180deg, #fffaf7 0%, #ffffff 100%);
            padding: 10px 0 14px;
        }

        .hero-banner-carousel-container {
            max-width: 1460px;
            width: 100%;
            margin: 0 auto;
            padding: 0 16px;
        }

        .hero-banner-carousel-frame {
            position: relative;
            width: 100%;
            height: 440px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 34px rgba(104, 24, 31, 0.12);
            background: #2a1215;
            border: 1px solid rgba(198, 59, 61, 0.14);
        }

        .hero-banner-slider-track {
            display: flex;
            width: 100%;
            height: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .hero-banner-slider-track::-webkit-scrollbar {
            display: none;
        }

        .hero-banner-slide {
            flex: 0 0 100%;
            width: 100%;
            height: 100%;
            scroll-snap-align: center;
            scroll-snap-stop: always;
            position: relative;
            overflow: hidden;
            display: block;
            text-decoration: none;
            color: #ffffff;
            user-select: none;
        }

        .hero-banner-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 22%;
            display: block;
            transition: transform 1.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hero-banner-slide:hover img {
            transform: scale(1.03);
        }

        .hero-banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(24, 10, 12, 0.76) 0%, rgba(24, 10, 12, 0.42) 48%, rgba(24, 10, 12, 0.12) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 36px 68px;
            z-index: 2;
        }

        .hero-banner-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(198, 59, 61, 0.92);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            padding: 5px 13px;
            border-radius: 999px;
            margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.22);
            backdrop-filter: blur(4px);
        }

        .hero-banner-title {
            font-family: var(--fontHeader);
            font-size: 34px;
            font-weight: 400;
            line-height: 1.22;
            letter-spacing: 0.06em;
            color: #ffffff;
            max-width: 620px;
            margin: 0 0 10px;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.45);
        }

        .hero-banner-subtitle {
            font-family: var(--fontBody);
            font-size: 15px;
            font-weight: 300;
            line-height: 1.45;
            color: rgba(255, 255, 255, 0.92);
            max-width: 540px;
            margin: 0 0 20px;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.4);
        }

        .hero-banner-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: #1f1415;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 11px 22px;
            border-radius: 999px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
            transition: all 0.25s ease;
        }

        .hero-banner-slide:hover .hero-banner-cta {
            background: var(--colorBtnPrimary);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .hero-slider-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            color: #222222;
            border: 1px solid rgba(198, 59, 61, 0.22);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            z-index: 10;
            transition: all 0.22s ease;
            backdrop-filter: blur(6px);
        }

        .hero-slider-nav-btn:hover,
        .hero-slider-nav-btn:active {
            background: var(--colorBtnPrimary);
            color: #ffffff;
            border-color: var(--colorBtnPrimary);
            transform: translateY(-50%) scale(1.06);
        }

        .hero-slider-nav-btn.prev {
            left: 14px;
        }

        .hero-slider-nav-btn.next {
            right: 14px;
        }

        .hero-slider-dots {
            position: absolute;
            bottom: 14px;
            left: 50%;
            transform: translateX(-50%);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(20, 10, 12, 0.42);
            backdrop-filter: blur(6px);
            z-index: 10;
        }

        .hero-slider-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.52);
            border: none;
            padding: 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .hero-slider-dot.active {
            width: 26px;
            background: #ffffff;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
        }

        .hp-section-heading-clean {
            max-width: 1460px;
            margin: 0 auto;
            padding: 22px 24px 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hp-section-heading-clean h2 {
            font-family: var(--fontHeader);
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #2c1e1f;
            margin: 0;
        }

        @media (max-width: 1024px) {
            .hero-banner-carousel-section {
                padding: 8px 0 10px;
            }

            .hero-banner-carousel-container {
                padding: 0 10px;
            }

            .hero-banner-carousel-frame {
                height: 300px;
                border-radius: 14px;
            }

            .hero-banner-overlay {
                padding: 22px 52px;
                background: linear-gradient(90deg, rgba(20, 8, 10, 0.8) 0%, rgba(20, 8, 10, 0.45) 62%, rgba(20, 8, 10, 0.14) 100%);
            }

            .hero-banner-title {
                font-size: 23px;
                margin-bottom: 6px;
            }

            .hero-banner-subtitle {
                font-size: 13px;
                margin-bottom: 14px;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .hero-banner-cta {
                font-size: 11px;
                padding: 8px 16px;
            }

            .hero-slider-nav-btn {
                width: 36px;
                height: 36px;
                font-size: 20px;
            }

            .hero-slider-nav-btn.prev {
                left: 8px;
            }

            .hero-slider-nav-btn.next {
                right: 8px;
            }
        }

        @media (max-width: 640px) {
            .hero-banner-carousel-frame {
                height: 225px;
                border-radius: 13px;
            }

            .hero-banner-overlay {
                padding: 16px 46px 26px;
            }

            .hero-banner-badge {
                font-size: 9.5px;
                padding: 3.5px 10px;
                margin-bottom: 7px;
            }

            .hero-banner-title {
                font-size: 18px;
                line-height: 1.24;
                margin-bottom: 5px;
            }

            .hero-banner-subtitle {
                font-size: 11.5px;
                line-height: 1.35;
                margin-bottom: 11px;
            }

            .hero-banner-cta {
                font-size: 10.5px;
                padding: 7px 14px;
            }

            .hero-slider-nav-btn {
                width: 32px;
                height: 32px;
                font-size: 18px;
                background: rgba(255, 255, 255, 0.9);
            }

            .hero-slider-nav-btn.prev {
                left: 6px;
            }

            .hero-slider-nav-btn.next {
                right: 6px;
            }

            .hero-slider-dots {
                bottom: 8px;
                padding: 4px 9px;
                gap: 6px;
            }

            .hero-slider-dot {
                width: 6px;
                height: 6px;
            }

            .hero-slider-dot.active {
                width: 20px;
            }

            .hp-section-heading-clean {
                padding: 16px 12px 2px;
            }

            .hp-section-heading-clean h2 {
                font-size: 17px;
                letter-spacing: 0.1em;
            }
        }

        .hp-section {
            width: 100%;
        }

        .hp-header-graphic {
            max-width: 1440px;
            margin: 0 auto;
            padding: 24px 16px 10px;
            text-align: center;
        }

        .hp-header-graphic img {
            margin: 0 auto;
            max-height: 76px;
            width: auto;
        }

        .hp-single-banner img {
            width: 100%;
            height: auto;
            display: block;
            cursor: pointer;
        }

        .hp-multi-grid {
            max-width: 1480px;
            margin: 0 auto;
            padding: 18px 24px 32px;
            display: grid;
            gap: 18px;
        }

        .hp-multi-grid.cols-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .hp-multi-grid.cols-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .hp-multi-grid.cols-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        .hp-grid-tile {
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .hp-grid-tile img {
            width: 100%;
            height: auto;
            transition: transform 0.45s ease;
        }

        .hp-grid-tile:hover img {
            transform: scale(1.03);
        }

        /* Featured Collection & Product Cards (Exact Aachho 2-Column Mobile & 4-Column Desktop Layout) */
        .collection-container {
            max-width: 1460px;
            margin: 0 auto;
            padding: 20px 24px 36px;
        }

        .product-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px 18px;
            width: 100%;
        }

        .product-card {
            position: relative;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            min-width: 0;
            width: 100%;
        }

        .product-card-media {
            position: relative;
            width: 100%;
            padding-bottom: 132%;
            overflow: hidden;
            background: #f8f5f2;
            cursor: pointer;
        }

        .product-card-media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.5s ease, opacity 0.35s ease;
        }

        .product-card:hover .product-card-media img.primary-img {
            transform: scale(1.04);
        }

        .card-badge-top-left {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #e28b8b;
            color: #ffffff;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.08em;
            padding: 3px 9px;
            border-radius: 2px;
            text-transform: uppercase;
            z-index: 2;
        }

        .card-wishlist-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 30px;
            height: 30px;
            background: transparent;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            z-index: 2;
            transition: transform 0.2s;
            filter: drop-shadow(0 1px 3px rgba(0,0,0,0.35));
        }

        .card-wishlist-btn.active,
        .card-wishlist-btn:hover {
            color: var(--colorBtnPrimary);
            transform: scale(1.12);
        }

        .product-card-info {
            padding: 10px 0 6px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
            width: 100%;
        }

        .product-card-title {
            font-family: var(--fontBody);
            font-size: 15.5px;
            font-weight: 300;
            color: #404040;
            line-height: 1.35;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
            width: 100%;
            cursor: pointer;
        }

        .product-card-title:hover {
            color: var(--colorBtnPrimary);
        }

        .product-card-vendor {
            font-size: 12px;
            font-weight: 300;
            color: #888888;
            text-transform: uppercase;
            letter-spacing: 0.24em;
            margin-top: 1px;
        }

        .product-card-price-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 3px;
        }

        .price-sale {
            font-size: 13.5px;
            font-weight: 500;
            color: #d46d6e;
        }

        .price-compare {
            font-size: 12px;
            font-weight: 400;
            color: #404040;
            text-decoration: line-through;
        }

        .price-discount-pill {
            font-size: 11.5px;
            font-weight: 500;
            background: #d97676;
            color: #ffffff;
            padding: 2px 7px;
            border-radius: 0;
            margin-left: 2px;
        }

        .rts-card-badge {
            display: inline-flex;
            align-items: center;
            margin-top: 4px;
            margin-bottom: 2px;
        }

        .rts-card-badge img {
            height: 20px;
            width: auto;
        }

        .card-size-chips {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 3px;
        }

        .card-size-chip {
            font-size: 10.5px;
            font-weight: 400;
            padding: 2px 5px;
            border: 1px solid #ebbcc1;
            border-radius: 1px;
            color: #404040;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
            line-height: 1.25;
        }

        .card-size-chip:hover {
            border-color: var(--colorBtnPrimary);
            background: #fff5f5;
        }

        .card-size-chip svg.bolt-svg {
            width: 8px;
            height: 10px;
            fill: #d97676;
            flex-shrink: 0;
        }

        .view-all-wrap {
            text-align: center;
            margin-top: 28px;
        }

        .btn-aachho-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--colorBtnPrimary);
            color: var(--colorBtnPrimaryText);
            border: 1px solid var(--colorBtnPrimary);
            padding: 11px 28px;
            border-radius: var(--buttonRadius);
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            transition: background 0.2s;
        }

        .btn-aachho-primary:hover {
            background: var(--colorBtnPrimaryDim);
            color: #fff;
        }

        /* Shoppable Video Reels Carousel */
        .video-reels-section {
            max-width: 1440px;
            margin: 0 auto;
            padding: 28px 24px 40px;
        }

        .video-reels-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-top: 18px;
        }

        .video-reel-card {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            background: #1a1a1a;
            aspect-ratio: 9 / 15;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        .video-reel-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.92;
            transition: transform 0.5s ease;
        }

        .video-reel-card:hover img {
            transform: scale(1.05);
        }

        .video-reel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.82) 0%, rgba(0,0,0,0.1) 55%, transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 14px;
            color: #fff;
        }

        /* Instant Category Click Reload Spinner & Shimmer */
        .category-reload-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(3px);
            z-index: 3200;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
        }

        .category-reload-overlay.active {
            display: flex;
        }

        .category-reload-pill {
            background: #ffffff;
            border: 1.5px solid #efd9c8;
            border-radius: 999px;
            padding: 10px 20px;
            box-shadow: 0 10px 28px rgba(217, 118, 118, 0.22);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--colorTextBody);
        }

        .category-reload-spinner {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2.5px solid #f5d6d6;
            border-top-color: var(--colorBtnPrimary);
            animation: aachhoSpin 0.45s linear infinite;
        }

        @keyframes aachhoSpin {
            to { transform: rotate(360deg); }
        }

        /* Collection Page Layout */
        .collection-header-box {
            max-width: 1180px;
            margin: 14px auto 16px;
            padding: 18px 20px;
            text-align: center;
            background: linear-gradient(135deg, #fffaf4 0%, #fff5e8 100%);
            border: 1px solid #f0dec6;
            border-radius: 12px;
        }

        .collection-title-h1 {
            font-family: var(--fontHeading);
            font-size: 24px;
            color: var(--colorBtnPrimary);
            text-transform: uppercase;
            letter-spacing: 0.14em;
            margin-bottom: 6px;
        }

        /* Top Homepage & Collection One-Row Circular Categories Showcase */
        .hero-categories-showcase {
            width: 100%;
            background: linear-gradient(180deg, #fffaf4 0%, #ffffff 100%);
            border-bottom: 1px solid #f2e6d8;
            padding: 18px 0 16px;
            position: relative;
        }

        .hero-categories-inner {
            max-width: 1460px;
            margin: 0 auto;
            padding: 0 44px;
            position: relative;
            display: flex;
            align-items: center;
        }

        .hero-categories-track,
        .subcat-circles-strip {
            display: flex;
            align-items: flex-start;
            justify-content: safe center;
            flex-wrap: nowrap;
            gap: 28px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x proximity;
            width: 100%;
            padding: 4px 6px 6px;
        }

        .hero-categories-track::-webkit-scrollbar,
        .subcat-circles-strip::-webkit-scrollbar {
            display: none;
        }

        .subcat-circles-strip {
            max-width: 1420px;
            margin: 12px auto 22px;
            padding: 4px 20px 8px;
        }

        .hero-cat-scroll-btn {
            position: absolute;
            top: 42%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid #ead8c8;
            background: #ffffff;
            color: var(--colorTextBody);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            line-height: 1;
            z-index: 10;
            transition: all 0.2s ease;
        }

        .hero-cat-scroll-btn:hover {
            background: var(--colorBtnPrimary);
            border-color: var(--colorBtnPrimary);
            color: #ffffff;
        }

        .hero-cat-scroll-btn.prev {
            left: 6px;
        }

        .hero-cat-scroll-btn.next {
            right: 6px;
        }

        .subcat-circle-item,
        .hero-cat-circle-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            width: 96px;
            flex-shrink: 0;
            text-align: center;
            cursor: pointer;
            scroll-snap-align: start;
            user-select: none;
        }

        .hero-cat-circle-ring {
            position: relative;
            width: 86px;
            height: 86px;
            border-radius: 50%;
            padding: 3px;
            background: linear-gradient(135deg, #d97676 0%, #f0c39e 50%, #d97676 100%);
            box-shadow: 0 4px 14px rgba(217, 118, 118, 0.16);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-cat-circle-ring img,
        .subcat-circle-item img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            object-position: top center;
            border: 2px solid #ffffff;
            background: #faf6f2;
            transition: transform 0.3s ease;
        }

        .subcat-circle-item img {
            width: 84px;
            height: 84px;
            border: 2px solid #e7cfc0;
            padding: 2px;
        }

        .hero-cat-circle-item:hover .hero-cat-circle-ring,
        .hero-cat-circle-item.active .hero-cat-circle-ring,
        .subcat-circle-item:hover img,
        .subcat-circle-item.active img {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(217, 118, 118, 0.32);
            border-color: var(--colorBtnPrimary);
        }

        .hero-cat-badge {
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--colorBtnPrimary);
            color: #ffffff;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 1.5px 7px;
            border-radius: 10px;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            border: 1.5px solid #ffffff;
        }

        .hero-cat-circle-name,
        .subcat-circle-item span {
            font-size: 13px;
            font-weight: 600;
            color: #241819;
            line-height: 1.25;
            max-width: 96px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }

        .hero-cat-circle-item:hover .hero-cat-circle-name,
        .hero-cat-circle-item.active .hero-cat-circle-name,
        .subcat-circle-item:hover span,
        .subcat-circle-item.active span {
            color: var(--colorBtnPrimary);
            font-weight: 600;
        }

        .collection-main-layout {
            max-width: 1460px;
            margin: 0 auto;
            padding: 0 24px 48px;
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 28px;
        }

        .filter-sidebar {
            border-right: 1px solid var(--colorBorder);
            padding-right: 20px;
        }

        .filter-group {
            border-bottom: 1px solid var(--colorBorder);
            padding: 14px 0;
        }

        .filter-group-title {
            font-family: var(--fontHeading);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        /* Product Detail Page (PDP) */
        .pdp-container {
            max-width: 1360px;
            margin: 0 auto;
            padding: 24px 24px 56px;
        }

        .pdp-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 44px;
            align-items: start;
        }

        .pdp-gallery-wrap {
            display: grid;
            grid-template-columns: 82px 1fr;
            gap: 14px;
            position: sticky;
            top: 130px;
        }

        .pdp-thumbs-rail {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 640px;
            overflow-y: auto;
        }

        .pdp-thumb {
            width: 76px;
            height: 96px;
            object-fit: cover;
            border: 2px solid transparent;
            border-radius: 2px;
            cursor: pointer;
            opacity: 0.75;
            transition: all 0.2s;
        }

        .pdp-thumb.active,
        .pdp-thumb:hover {
            border-color: var(--colorBtnPrimary);
            opacity: 1;
        }

        .pdp-main-viewer {
            position: relative;
            background: #faf8f6;
            border-radius: 2px;
            overflow: hidden;
        }

        .pdp-main-viewer img {
            width: 100%;
            max-height: 680px;
            object-fit: cover;
        }

        .pdp-title-h1 {
            font-family: var(--fontHeading);
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--colorTextBody);
            margin: 6px 0 10px;
        }

        .pdp-size-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 12px 0 18px;
        }

        .pdp-size-pill {
            min-width: 52px;
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--colorBorder);
            border-radius: var(--buttonRadius);
            background: #ffffff;
            color: var(--colorTextBody);
            font-size: 13.5px;
            font-weight: 400;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 3px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .pdp-size-pill.active {
            background: var(--colorBtnPrimary);
            color: #ffffff;
            border-color: var(--colorBtnPrimary);
            font-weight: 600;
        }

        .pdp-rts-box {
            background: var(--colorCream);
            border: 1px solid #f2dec4;
            border-radius: 4px;
            padding: 12px 16px;
            margin: 16px 0;
            font-size: 14px;
        }

        .pdp-specs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 24px;
            padding: 16px;
            background: #fafafa;
            border: 1px solid var(--colorBorder);
            border-radius: 4px;
            margin: 20px 0;
        }

        .pdp-spec-item {
            border-bottom: 1px dashed #e5e5e0;
            padding-bottom: 6px;
        }

        .pdp-spec-label {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .pdp-spec-val {
            font-size: 14.5px;
            font-weight: 500;
            color: var(--colorTextBody);
        }

        /* GoKwik Slide-Out Cart Drawer (Right) */
        .gokwik-cart-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 420px;
            max-width: 94vw;
            background: #ffffff;
            z-index: 2200;
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            box-shadow: -8px 0 32px rgba(0,0,0,0.14);
        }

        .gokwik-cart-drawer.active {
            transform: translateX(0);
        }

        .gokwik-top-login {
            background: #fff5e8;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--colorBorder);
            font-size: 13.5px;
            font-weight: 500;
        }

        .gokwik-promo-strip {
            background: var(--colorBtnPrimary);
            color: #ffffff;
            text-align: center;
            padding: 7px 12px;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.08em;
        }

        .gokwik-cart-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }

        .gokwik-item {
            display: grid;
            grid-template-columns: 70px 1fr auto;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .gokwik-item img {
            width: 70px;
            height: 88px;
            object-fit: cover;
            border-radius: 3px;
        }

        .qty-stepper {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--colorBorder);
            border-radius: 3px;
            margin-top: 6px;
        }

        .qty-stepper button {
            width: 26px;
            height: 26px;
            border: none;
            background: #fafafa;
            font-size: 14px;
        }

        .qty-stepper span {
            padding: 0 10px;
            font-size: 13px;
            font-weight: 500;
        }

        .gokwik-coupon-box {
            background: #fdf9f5;
            border: 1px dashed var(--colorBtnPrimary);
            border-radius: 6px;
            padding: 12px;
            margin: 12px 0;
        }

        .gokwik-footer {
            padding: 14px 18px;
            border-top: 1px solid var(--colorBorder);
            background: #ffffff;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.04);
        }

        .gokwik-checkout-btn {
            width: 100%;
            background: #1a1a1a;
            color: #ffffff;
            border: none;
            border-radius: 30px;
            padding: 14px 20px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.08em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            transition: background 0.2s;
        }

        .gokwik-checkout-btn:hover {
            background: var(--colorBtnPrimary);
        }

        /* Size Chart Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(26, 26, 26, 0.55);
            z-index: 2500;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-card {
            background: #ffffff;
            max-width: 680px;
            width: 100%;
            max-height: 88vh;
            overflow-y: auto;
            border-radius: 4px;
            padding: 28px;
            position: relative;
        }

        .size-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            font-size: 14px;
        }

        .size-table th, .size-table td {
            border: 1px solid var(--colorBorder);
            padding: 9px 12px;
            text-align: center;
        }

        .size-table th {
            background: var(--colorFooter);
            font-weight: 600;
        }

        /* Footer (#fdeee7 exact 5-Column Aachho Footer) */
        .site-footer {
            background: var(--colorFooter);
            color: var(--colorFooterText);
            padding: 54px 28px 32px;
            border-top: 1px solid var(--colorBorder);
        }

        .footer-grid {
            max-width: 1440px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr) 1.35fr;
            gap: 32px;
        }

        .footer-col h4 {
            font-family: var(--fontHeading);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            margin-bottom: 18px;
            color: var(--colorTextBody);
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 9px;
        }

        .footer-col ul li a {
            font-size: 14.5px;
            color: var(--colorFooterText);
            cursor: pointer;
        }

        .footer-col ul li a:hover {
            color: var(--colorBtnPrimary);
        }

        .footer-newsletter-input {
            display: flex;
            border-bottom: 1px solid var(--colorTextBody);
            padding-bottom: 6px;
            margin: 14px 0 18px;
        }

        .footer-newsletter-input input {
            flex: 1;
            border: none;
            background: transparent;
            font-family: var(--fontBody);
            font-size: 14px;
            outline: none;
            color: var(--colorTextBody);
        }

        .social-links-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 12px;
        }

        .social-links-row a {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--colorTextBody);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .social-links-row a:hover {
            background: var(--colorBtnPrimary);
            border-color: var(--colorBtnPrimary);
            color: #fff;
        }

        .footer-bottom {
            max-width: 1440px;
            margin: 40px auto 0;
            padding-top: 22px;
            border-top: 1px solid rgba(64,64,64,0.12);
            text-align: center;
            font-size: 13px;
        }

        /* SEO Editorial Block */
        .seo-editorial-wrap {
            max-width: 1360px;
            margin: 0 auto;
            padding: 36px 28px 48px;
            border-top: 1px solid var(--colorBorder);
            font-size: 14px;
            color: #555;
            line-height: 1.7;
        }

        .seo-editorial-wrap h2, .seo-editorial-wrap h3 {
            font-family: var(--fontHeading);
            color: var(--colorTextBody);
            margin: 16px 0 8px;
            font-size: 18px;
        }

        /* Floating Support Chat Circle Widget (Exact match to mobile screenshot) */
        .support-float-btn {
            position: fixed;
            bottom: 76px;
            right: 16px;
            z-index: 1700;
            background: var(--colorBtnPrimary);
            color: #ffffff;
            border: none;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s;
        }

        .support-float-btn:hover {
            transform: scale(1.07);
        }

        /* Mobile App Back Button & Full-Width One-Row Search Bar Section */
        .mobile-app-back-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid var(--colorBorder);
            background: #fff5e8;
            color: var(--colorTextBody);
            padding: 0;
            flex-shrink: 0;
        }

        .mobile-search-bar-drawer {
            display: none;
            width: 100%;
            padding: 6px 12px 11px;
            background: #ffffff;
            border-top: 1px solid #f5efe8;
            position: relative;
        }

        .mobile-full-search-pill {
            display: flex;
            align-items: center;
            width: 100%;
            height: 44px;
            background: #faf6f1;
            border: 1.5px solid #e7d4c4;
            border-radius: 999px;
            padding: 0 5px 0 14px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02), 0 3px 10px rgba(217, 118, 118, 0.08);
            transition: all 0.2s ease;
        }

        .mobile-full-search-pill:focus-within {
            background: #ffffff;
            border-color: var(--colorBtnPrimary);
            box-shadow: 0 4px 16px rgba(217, 118, 118, 0.18);
        }

        .mobile-search-lead-icon {
            color: var(--colorBtnPrimary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .mobile-full-search-input {
            flex: 1;
            width: 100%;
            min-width: 0;
            height: 100%;
            border: none;
            background: transparent;
            padding: 0 10px;
            font-family: var(--fontBody);
            font-size: 15px;
            font-weight: 400;
            color: var(--colorTextBody);
            outline: none;
        }

        .mobile-full-search-input::placeholder {
            color: #8c827a;
            font-weight: 300;
        }

        .mobile-search-clear-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: none;
            background: #ebe3dc;
            color: #555;
            font-size: 14px;
            line-height: 1;
            margin-right: 6px;
            flex-shrink: 0;
        }

        .mobile-search-submit-pill {
            height: 34px;
            padding: 0 15px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, var(--colorBtnPrimary) 0%, var(--colorBtnPrimaryDim) 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(217, 118, 118, 0.28);
        }

        /* Mobile App Horizontal Story / Quick Category Pill Bar */
        .mobile-app-pill-strip {
            display: none;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: #ffffff;
            border-top: 1px solid #f3f0ec;
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
        }

        .mobile-app-pill-strip::-webkit-scrollbar {
            display: none;
        }

        .app-story-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 20px;
            border: 1px solid #ece6df;
            background: #faf7f4;
            color: var(--colorTextBody);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.02em;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        .app-story-pill.active,
        .app-story-pill:active {
            background: var(--colorBtnPrimary);
            border-color: var(--colorBtnPrimary);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(217, 118, 118, 0.28);
        }

        /* Product Card Quick Add Button */
        .card-mobile-add-btn {
            display: none;
            width: 100%;
            margin-top: 6px;
            padding: 7px 10px;
            background: #fff5f5;
            color: var(--colorBtnPrimary);
            border: 1px solid #ebbcc1;
            border-radius: 4px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .card-mobile-add-btn:active {
            background: var(--colorBtnPrimary);
            color: #ffffff;
            transform: scale(0.98);
        }

        /* Mobile Collection Sticky Filter & Sort Bar */
        .mobile-filter-bar {
            display: none;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 14px;
            position: sticky;
            top: 96px;
            z-index: 800;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            padding: 8px 0;
            border-bottom: 1px solid var(--colorBorder);
        }

        .mobile-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 12px;
            border: 1px solid var(--colorBorder);
            border-radius: 6px;
            background: #ffffff;
            color: var(--colorTextBody);
            font-size: 12.5px;
            font-weight: 500;
        }

        .mobile-filter-sheet-header,
        .mobile-filter-sheet-footer {
            display: none;
        }

        /* Mobile PDP Sticky Bottom Buy / Add to Bag Bar */
        .mobile-pdp-sticky-bar {
            display: none;
            position: fixed;
            bottom: calc(60px + env(safe-area-inset-bottom, 0px));
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--colorBorder);
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.08);
            padding: 9px 12px;
            z-index: 1820;
            grid-template-columns: 42px 1fr 1fr;
            gap: 8px;
            align-items: center;
        }

        /* Native App Floating Toast Banner */
        .app-toast-banner {
            position: fixed;
            top: 72px;
            left: 50%;
            transform: translateX(-50%) translateY(-20px);
            background: #1a1a1a;
            color: #ffffff;
            padding: 11px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.25);
            z-index: 3500;
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            max-width: 92vw;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .app-toast-banner.active {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        /* Responsive Layout Helper Classes */
        .checkout-address-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .checkout-span-2 {
            grid-column: span 2;
        }

        .order-tracking-timeline {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin: 20px 0;
            padding: 16px;
            background: var(--colorCream);
            border-radius: 6px;
        }

        .order-tracking-step {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .delivery-methods-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 36px;
        }

        .static-page-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
            background: var(--colorCream);
            padding: 28px;
            border-radius: 6px;
            border: 1px solid #eedbc2;
        }

        .review-form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        /* Mobile App Account Hub & Categories Explorer */
        .app-hub-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 28px 20px 64px;
        }

        .app-profile-hero {
            background: linear-gradient(135deg, #fff5e8 0%, #fdeee7 100%);
            border: 1px solid #efd9c1;
            border-radius: 14px;
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }

        .app-avatar-circle {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: var(--colorBtnPrimary);
            color: #ffffff;
            font-family: var(--fontHeading);
            font-size: 22px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(217, 118, 118, 0.35);
            flex-shrink: 0;
        }

        .app-quick-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }

        .app-quick-stat-tile {
            background: #ffffff;
            border: 1px solid var(--colorBorder);
            border-radius: 12px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .app-quick-stat-tile:hover,
        .app-quick-stat-tile:active {
            border-color: var(--colorBtnPrimary);
            background: #fffafa;
            transform: translateY(-1px);
        }

        .app-menu-list {
            background: #ffffff;
            border: 1px solid var(--colorBorder);
            border-radius: 12px;
            overflow: hidden;
        }

        .app-menu-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid #f3f3f3;
            cursor: pointer;
            font-size: 14.5px;
            transition: background 0.15s;
        }

        .app-menu-row:last-child {
            border-bottom: none;
        }

        .app-menu-row:hover,
        .app-menu-row:active {
            background: var(--colorCream);
        }

        .app-cat-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .app-cat-card {
            background: #ffffff;
            border: 1px solid var(--colorBorder);
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.22s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
            cursor: pointer;
        }

        .app-cat-card:hover {
            border-color: var(--colorBtnPrimary);
            box-shadow: 0 8px 22px rgba(217, 118, 118, 0.16);
            transform: translateY(-2px);
        }

        .app-cat-card-media {
            position: relative;
            width: 100%;
            height: 210px;
            overflow: hidden;
            background: #faf6f2;
        }

        .app-cat-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.45s ease;
        }

        .app-cat-card:hover .app-cat-card-media img {
            transform: scale(1.04);
        }

        .app-cat-card-body {
            padding: 11px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            background: #ffffff;
        }

        .app-cat-card-title {
            font-size: 14.5px;
            font-weight: 600;
            color: #241819;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .app-cat-card-meta {
            font-size: 11.5px;
            color: var(--colorBtnPrimary);
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Fixed 5-Tab Mobile Bottom Navigation Bar (HOME, CATEGORY, SALE, WISHLIST, ACCOUNT) */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: calc(62px + env(safe-area-inset-bottom, 0px));
            padding-bottom: env(safe-area-inset-bottom, 0px);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-top: 1px solid #ebebeb;
            box-shadow: 0 -2px 12px rgba(0,0,0,0.06);
            z-index: 1850;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
        }

        .mobile-bottom-nav-item {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            height: 100%;
            color: #404040;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.15s, transform 0.1s;
        }

        .mobile-bottom-nav-item:active {
            transform: scale(0.93);
        }

        .mobile-bottom-nav-item.active,
        .mobile-bottom-nav-item:hover {
            color: var(--colorBtnPrimary);
            font-weight: 600;
        }

        .mobile-bottom-nav-item.active::before {
            content: '';
            position: absolute;
            top: 0;
            width: 28px;
            height: 2.5px;
            border-radius: 0 0 3px 3px;
            background: var(--colorBtnPrimary);
        }

        .mobile-nav-badge {
            position: absolute;
            top: 6px;
            right: calc(50% - 18px);
            background: var(--colorCartDot);
            color: #ffffff;
            font-size: 9px;
            font-weight: 700;
            min-width: 15px;
            height: 15px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0 3px;
        }

        .mobile-sale-tag-icon {
            background: var(--colorBtnPrimary);
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            padding: 3px 8px 3px 10px;
            border-radius: 3px 4px 4px 3px;
            position: relative;
            line-height: 1.1;
            display: inline-flex;
            align-items: center;
        }

        .mobile-sale-tag-icon::before {
            content: '';
            width: 4px;
            height: 4px;
            background: #ffffff;
            border-radius: 50%;
            margin-right: 4px;
        }

        /* Responsive & Native Mobile WebView Application Design */
        @media (max-width: 1024px) {
            html, body {
                -webkit-tap-highlight-color: transparent;
                overscroll-behavior-y: contain;
            }
            body {
                padding-bottom: calc(74px + env(safe-area-inset-bottom, 0px));
            }
            body.pdp-view-active {
                padding-bottom: calc(134px + env(safe-area-inset-bottom, 0px));
            }
            body.pdp-view-active .mobile-pdp-sticky-bar {
                display: grid;
            }
            body.pdp-view-active .support-float-btn {
                bottom: calc(134px + env(safe-area-inset-bottom, 0px));
            }
            .announcement-bar {
                font-size: 10.5px;
                padding: 6px 10px;
                letter-spacing: 0.06em;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .header-top-row {
                grid-template-columns: 1fr auto 1fr;
                padding: 9px 12px;
                gap: 6px;
            }
            .header-left {
                gap: 6px;
            }
            /* Hide desktop search box & menu border/text on mobile */
            .search-box-wrap {
                display: none;
            }
            .slide-menu-trigger {
                border: none;
                padding: 6px 4px;
            }
            .slide-menu-trigger span {
                display: none;
            }
            .slide-menu-trigger svg {
                width: 25px;
                height: 25px;
                stroke-width: 1.7;
            }
            .header-logo img {
                height: 36px;
            }
            .header-right {
                gap: 8px;
            }
            .desktop-wishlist-btn {
                display: none;
            }
            /* Always show full-width one-row search bar section right below header top row on mobile */
            .mobile-search-bar-drawer {
                display: block;
            }
            /* Hide 12-item desktop horizontal text nav row on mobile */
            .header-nav-row {
                display: none;
            }
            /* Show Mobile App Quick-Category Story Pill Strip & 5-Tab Mobile Bottom Nav Bar */
            .mobile-app-pill-strip {
                display: flex;
            }
            .mobile-bottom-nav {
                display: grid;
            }
            .card-mobile-add-btn {
                display: inline-flex;
            }
            .mobile-filter-bar {
                display: grid;
            }
            /* Transform Filter Sidebar into a Native Mobile Bottom-Sheet Drawer */
            .filter-sidebar {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                max-height: 82vh;
                background: #ffffff;
                z-index: 2400;
                border-right: none;
                border-radius: 18px 18px 0 0;
                padding: 18px 18px calc(22px + env(safe-area-inset-bottom, 0px));
                overflow-y: auto;
                box-shadow: 0 -10px 36px rgba(0, 0, 0, 0.22);
                transform: translateY(105%);
                transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .filter-sidebar.mobile-open {
                transform: translateY(0);
            }
            .mobile-filter-sheet-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-bottom: 12px;
                margin-bottom: 10px;
                border-bottom: 1px solid var(--colorBorder);
            }
            .mobile-filter-sheet-footer {
                display: grid;
                grid-template-columns: 1fr 1.5fr;
                gap: 10px;
                padding-top: 14px;
                margin-top: 10px;
                border-top: 1px solid var(--colorBorder);
            }
            /* Square Hero Banner on Mobile matching Screenshot 2 */
            .hp-section[data-section-key="single_banner_6xGNez"] .hp-single-banner img {
                aspect-ratio: 1 / 1.02;
                object-fit: cover;
                object-position: center;
            }
            .hp-header-graphic {
                padding: 16px 12px 6px;
            }
            .hp-header-graphic img {
                width: 100%;
                max-height: none;
                height: auto;
            }
            .collection-container {
                padding: 10px 12px 24px;
            }
            .product-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 18px 10px !important;
            }
            .product-card-title {
                font-size: 14px;
            }
            .price-sale {
                font-size: 12.5px;
            }
            .price-compare {
                font-size: 11px;
            }
            .price-discount-pill {
                font-size: 10px;
                padding: 2px 5px;
            }
            .card-size-chips {
                gap: 3px;
            }
            .card-size-chip {
                font-size: 9.5px;
                padding: 2px 4px;
            }
            .hp-multi-grid {
                padding: 10px 12px 20px;
                gap: 10px;
            }
            .hp-multi-grid.cols-3,
            .hp-multi-grid.cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }
            .video-reels-section {
                padding: 20px 12px 28px;
            }
            .video-reels-grid {
                display: flex;
                overflow-x: auto;
                gap: 12px;
                padding-bottom: 8px;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
            }
            .video-reel-card {
                min-width: 200px;
                flex-shrink: 0;
                scroll-snap-align: start;
            }
            .hero-categories-showcase {
                padding: 12px 0 10px;
            }
            .hero-categories-inner {
                padding: 0 10px;
            }
            .hero-cat-scroll-btn {
                display: none;
            }
            .hero-categories-track,
            .subcat-circles-strip {
                flex-wrap: nowrap;
                justify-content: flex-start;
                overflow-x: auto;
                padding: 2px 6px 6px;
                gap: 12px;
                -webkit-overflow-scrolling: touch;
            }
            .hero-cat-circle-item,
            .subcat-circle-item {
                width: 74px;
                flex-shrink: 0;
                gap: 6px;
            }
            .hero-cat-circle-ring {
                width: 68px;
                height: 68px;
                padding: 2.5px;
            }
            .subcat-circle-item img {
                width: 66px;
                height: 66px;
            }
            .hero-cat-circle-name,
            .subcat-circle-item span {
                font-size: 11px;
                max-width: 74px;
                line-height: 1.2;
            }
            .pdp-container {
                padding: 12px 14px 36px;
            }
            .pdp-grid,
            .collection-main-layout,
            #checkoutForm {
                grid-template-columns: 1fr !important;
                gap: 18px !important;
            }
            .pdp-gallery-wrap {
                grid-template-columns: 1fr;
                position: static;
            }
            .pdp-thumbs-rail {
                flex-direction: row;
                order: 2;
                overflow-x: auto;
                max-height: none;
                padding-bottom: 4px;
            }
            .pdp-thumb {
                width: 60px;
                height: 76px;
                flex-shrink: 0;
            }
            #pdpReviewsList,
            .delivery-methods-grid,
            .static-page-grid {
                grid-template-columns: 1fr !important;
                gap: 14px !important;
            }
            .static-page-grid {
                padding: 18px !important;
            }
            .order-tracking-timeline {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 14px;
            }
            .order-tracking-step {
                flex-direction: row;
                text-align: left;
                align-items: flex-start;
                gap: 12px;
            }
            .app-quick-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .app-cat-cards-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            /* Prevent iOS/Android WebView auto-zoom on form inputs */
            input, select, textarea {
                font-size: 16px !important;
            }
            .gokwik-cart-drawer {
                width: 100%;
                max-width: 100vw;
            }
            .modal-overlay {
                align-items: flex-end;
                padding: 0;
            }
            .modal-card {
                max-width: 100%;
                border-radius: 18px 18px 0 0;
                padding: 20px 16px calc(24px + env(safe-area-inset-bottom, 0px));
                max-height: 88vh;
            }
        }

        @media (max-width: 640px) {
            .checkout-address-grid,
            .review-form-grid,
            .footer-grid {
                grid-template-columns: 1fr !important;
            }
            .app-cat-cards-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 10px !important;
            }
            .app-cat-card-media {
                height: 168px;
            }
            .app-cat-card-body {
                padding: 9px 10px;
            }
            .app-cat-card-title {
                font-size: 13px;
            }
            .app-cat-card-meta {
                font-size: 10.5px;
            }
            .checkout-span-2 {
                grid-column: span 1 !important;
            }
            .app-hub-container {
                padding: 16px 12px 44px;
            }
            .pdp-specs-grid {
                grid-template-columns: repeat(2, 1fr);
                padding: 12px;
                gap: 10px 14px;
            }
        }
    </style>
</head>
<body>

    <!-- Top Announcement Bar (Controllable from Admin Dashboard) -->
    @if(($settings['announcement_enabled'] ?? '0') === '1')
        <div class="announcement-bar">
            {{ $settings['announcement_text'] ?? 'TYOHAR SALE LIVE · UPTO 80% OFF + EXTRA 5% OFF ON PREPAID ORDERS (CODE: PRE5)' }}
        </div>
    @endif

    <!-- Sticky Centered Header (.header-layout--center) -->
    <header class="site-header">
        <div class="header-top-row">
            <!-- Left: Mobile Back Button + Slide Menu Trigger + SearchTap Search Box -->
            <div class="header-left">
                <button type="button" id="mobileAppBackBtn" class="mobile-app-back-btn" onclick="handleMobileBack()" title="Go Back">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>
                <button type="button" class="slide-menu-trigger" onclick="toggleSlideMenu(true)" title="Open Full Website Slide Menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                    <span>Menu</span>
                </button>

                <div class="search-box-wrap">
                    <input
                        type="text"
                        id="stDesktopSearchBox"
                        class="st-search-input"
                        placeholder="Search Boys, Women's, Girls, Kids or products..."
                        autocomplete="off"
                        oninput="handleLiveSearch(this.value)"
                        onfocus="handleLiveSearch(this.value)"
                        onkeydown="if(event.key==='Enter'){ event.preventDefault(); submitDesktopSearchQuery(); }"
                    >
                    <button type="button" id="desktopSearchClearBtn" class="st-search-clear-btn" onclick="clearDesktopSearchQuery()" title="Clear Search">&times;</button>
                    <button type="button" class="st-search-icon" onclick="submitDesktopSearchQuery()" title="Search Products & Categories" aria-label="Search">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <div id="liveSearchDropdown" class="search-dropdown"></div>
                </div>
            </div>

            <!-- Center: Official Aachho Logo -->
            <div class="header-logo">
                <h1>
                    <a href="/" onclick="return navigateSPA(event, 'home')">
                        <img src="{{ $settings['logo_url'] ?? '/images/logo.png' }}" alt="MDK Fashion">
                    </a>
                </h1>
            </div>

            <!-- Right: Wishlist (Desktop), Cart Drawer Trigger & Profile/Support Dropdown -->
            <div class="header-right">
                <button type="button" class="header-icon-btn desktop-wishlist-btn" onclick="navigateView('collection', {collectionSlug: 'wishlist'})" title="Wishlist">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                    <span id="wishlistBadge" class="badge-dot" style="display:none;">0</span>
                </button>

                <a href="/cart" class="header-icon-btn js-drawer-open-cart" onclick="event.preventDefault(); toggleCartDrawer(true);" title="Cart">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="9" cy="21" r="1.2"></circle>
                        <circle cx="20" cy="21" r="1.2"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span id="cartCountDot" class="badge-dot">0</span>
                </a>

                <div class="profile-dropdown-wrap bottom-profile-dropdown">
                    <button type="button" class="header-icon-btn" onclick="navigateView('account')" title="Account & Support">
                        <img src="{{ $settings['profile_icon_url'] ?? 'https://cdn.shopify.com/s/files/1/2542/7564/files/people_26a8ed6b-823d-4d87-a43f-50891af4b705.png?v=1764652441' }}" alt="Profile" style="width:23px;height:23px;">
                        <span id="headerAccountOnlineDot" class="badge-dot" style="display:none;background:#1b873f;min-width:9px;height:9px;padding:0;top:2px;right:1px;"></span>
                    </button>
                    <div class="profile-dropdown-menu">
                        <a href="/account" onclick="return navigateSPA(event, 'account')" style="background:#fff5e8;font-weight:600;"><span id="profileMenuUserLabel">My Account &amp; Login</span> <span>👤</span></a>
                        <a href="/orders" onclick="return navigateSPA(event, 'orders')">My Orders <span>→</span></a>
                        <a href="/track-order" onclick="return navigateSPA(event, 'orders')">Track Orders <span>→</span></a>
                        <a href="/delivery" onclick="return navigateSPA(event, 'delivery')">Delivery &amp; Shipping <span>⚡</span></a>
                        <a href="/orders" onclick="event.preventDefault(); openExchangeModal(); return false;">Exchange Request <span>↺</span></a>
                        <a href="/pages/contact-us" onclick="return navigateSPA(event, 'page', {pageSlug: 'contact-us'})">Tickets &amp; Support <span>?</span></a>
                        <a href="{{ route('admin.dashboard') }}" style="background:#fff5e8;font-weight:600;color:#d97676;">Admin Dashboard <span>⚙</span></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Full-Width One-Row Search Input Section (Directly Below Top Header Line) -->
        <div id="mobileSearchBarDrawer" class="mobile-search-bar-drawer">
            <div class="mobile-full-search-pill">
                <span class="mobile-search-lead-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input
                    type="text"
                    id="stMobileSearchBox"
                    class="mobile-full-search-input"
                    placeholder="Search Boys, Women's, Girls, Kids, saree, shirt..."
                    autocomplete="off"
                    oninput="handleMobileLiveSearch(this.value)"
                    onfocus="handleMobileLiveSearch(this.value)"
                    onkeydown="if(event.key==='Enter'){ event.preventDefault(); submitMobileSearchQuery(); }"
                >
                <button type="button" id="mobileSearchClearBtn" class="mobile-search-clear-btn" onclick="clearMobileSearchQuery()" title="Clear">&times;</button>
                <button type="button" class="mobile-search-submit-pill" onclick="submitMobileSearchQuery()">Search</button>
            </div>
            <div id="mobileLiveSearchDropdown" class="search-dropdown" style="width:calc(100% - 24px);left:12px;"></div>
        </div>

        <!-- 12 Top-Level Navigation Items with Mega-Menu & Dropdowns -->
        <nav class="header-nav-row" aria-label="Main Navigation">
            @foreach($topNavCategories as $navCat)
                <div class="nav-item">
                    <a
                        href="/collections/{{ $navCat->slug }}"
                        class="nav-link"
                        data-nav-slug="{{ $navCat->slug }}"
                        onclick="return navigateSPA(event, 'collection', {collectionSlug: '{{ $navCat->slug }}'})"
                    >
                        <span>{{ $navCat->name }}</span>
                        @if($navCat->badge_text)
                            <span class="nav-badge">{{ $navCat->badge_text }}</span>
                        @endif
                        @if($navCat->children->count() > 0)
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        @endif
                    </a>

                    @if($navCat->slug === 'womens-wear')
                        <!-- 5-Column Mega Menu for Womenswear -->
                        <div class="mega-menu">
                            @php
                                $groupedChildren = $navCat->children->groupBy(fn($c) => $c->menu_group ?: 'Ethnic Wear');
                                $megaGroups = ['Ethnic Wear', 'Western Wear', 'Bottom Wear', 'Loungewear', 'Winterwear'];
                            @endphp
                            @foreach($megaGroups as $gName)
                                <div class="mega-col">
                                    <h4>{{ $gName }}</h4>
                                    @foreach(($groupedChildren[$gName] ?? collect()) as $child)
                                        <a href="/collections/{{ $child->slug }}" onclick="return navigateSPA(event, 'collection', {collectionSlug: '{{ $child->slug }}'})">
                                            {{ $child->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @elseif($navCat->children->count() > 0)
                        <div class="nav-dropdown">
                            @foreach($navCat->children as $child)
                                <a href="/collections/{{ $child->slug }}" onclick="return navigateSPA(event, 'collection', {collectionSlug: '{{ $child->slug }}'})">
                                    {{ $child->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </nav>
    </header>

    <!-- Slide-Out All-in-One Website Menu Drawer -->
    <div id="slideMenuBackdrop" class="drawer-backdrop" onclick="toggleSlideMenu(false)"></div>
    <aside id="slideMenuDrawer" class="slide-menu-drawer" aria-label="Website Slide Menu">
        <div class="slide-menu-header">
            <img src="{{ $settings['logo_url'] ?? '/images/logo.png' }}" alt="MDK Fashion" style="height:36px;">
            <button type="button" onclick="toggleSlideMenu(false)" style="background:none;border:none;font-size:22px;color:#404040;">&times;</button>
        </div>

        <div class="slide-menu-body">
            <!-- Mobile App Account Greeting Banner in Slide Drawer -->
            <div style="margin:0 14px 10px;padding:12px 14px;background:var(--colorCream);border:1px solid #efd9c1;border-radius:8px;cursor:pointer;" onclick="toggleSlideMenu(false); navigateView('account')">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div>
                        <strong id="slideDrawerAccountTitle" style="font-size:14px;color:var(--colorTextBody);display:block;">👤 Login / My App Account</strong>
                        <span id="slideDrawerAccountSub" style="font-size:12px;color:var(--colorBtnPrimary);">Tap to login &amp; unlock Extra 5% Off</span>
                    </div>
                    <span style="font-size:16px;color:var(--colorBtnPrimary);">→</span>
                </div>
            </div>

            <div class="slide-nav-group">
                <div class="slide-nav-main" onclick="toggleSlideMenu(false); navigateView('home')">
                    <strong>🏠 Home Page</strong>
                    <span>→</span>
                </div>
            </div>
            <div class="slide-nav-group">
                <div class="slide-nav-main" onclick="toggleSlideMenu(false); navigateView('categories')">
                    <strong>🗂 All Categories Explorer (App View)</strong>
                    <span>→</span>
                </div>
            </div>

            @foreach($topNavCategories as $topCat)
                <div class="slide-nav-group">
                    <div class="slide-nav-main">
                        <span onclick="toggleSlideMenu(false); navigateView('collection', {collectionSlug: '{{ $topCat->slug }}'})" style="flex:1;">
                            {{ $topCat->name }}
                            @if($topCat->badge_text)
                                <small style="background:#d97676;color:#fff;padding:1px 6px;border-radius:2px;font-size:10px;margin-left:6px;">{{ $topCat->badge_text }}</small>
                            @endif
                        </span>
                        @if($topCat->children->count() > 0)
                            <button type="button" onclick="this.parentElement.nextElementSibling.classList.toggle('open')" style="background:none;border:none;font-size:16px;padding:0 8px;">+</button>
                        @endif
                    </div>
                    @if($topCat->children->count() > 0)
                        <div class="slide-nav-children">
                            @foreach($topCat->children as $subCat)
                                <a href="/collections/{{ $subCat->slug }}" onclick="toggleSlideMenu(false); return navigateSPA(event, 'collection', {collectionSlug: '{{ $subCat->slug }}'})">
                                    {{ $subCat->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="slide-nav-group">
                <div class="slide-nav-main" onclick="toggleSlideMenu(false); navigateView('orders')">
                    <span>📦 My Orders &amp; Live Tracking</span>
                    <span>→</span>
                </div>
            </div>
            <div class="slide-nav-group">
                <div class="slide-nav-main" onclick="toggleSlideMenu(false); navigateView('delivery')">
                    <span>🚚 Delivery, Pincode &amp; Logistics</span>
                    <span>⚡</span>
                </div>
            </div>
            <div class="slide-nav-group">
                <div class="slide-nav-main" onclick="toggleSlideMenu(false); navigateView('checkout')">
                    <span>💳 Express Checkout</span>
                    <span>→</span>
                </div>
            </div>
            <div class="slide-nav-group">
                <div class="slide-nav-main" onclick="toggleSlideMenu(false); navigateView('page', {pageSlug: 'celeb-closet'})">
                    <span>✨ Celebrities Spotted (Celeb Closet)</span>
                    <span>→</span>
                </div>
            </div>
            <div class="slide-nav-group">
                <div class="slide-nav-main" onclick="toggleSlideMenu(false); navigateView('page', {pageSlug: 'contact-us'})">
                    <span>📞 Help, Support &amp; Jaipur Store Info</span>
                    <span>→</span>
                </div>
            </div>
        </div>

        <div class="slide-menu-footer">
            <a href="{{ route('admin.dashboard') }}" class="admin-quick-btn">
                <span>⚙ Open Admin Dashboard (A–Z CMS &amp; KPI)</span>
            </a>
        </div>
    </aside>

    <!-- MAIN SPA VIEWPORT (Switches seamlessly between Home, Collection, Product PDP, Checkout, Orders, Delivery, Pages) -->
    <main id="storefrontMainViewport">

        <!-- 1. HOMEPAGE VIEW (Circular All-Categories Showcase at Top + All Aachho Sections) -->
        <section id="view-home" class="spa-view" style="display:none;">
            <!-- One-Row Circular Categories Showcase (Replaces Top Black Friday Banner on Desktop & Mobile App) -->
            <div id="homepageCategoryCirclesSection" class="hero-categories-showcase" aria-label="Shop By Category">
                <div class="hero-categories-inner">
                    <button type="button" class="hero-cat-scroll-btn prev" onclick="scrollCategoryCircles(-1)" title="Scroll Categories Left">‹</button>
                    <div id="homepageCategoryCirclesTrack" class="hero-categories-track">
                        @foreach($categories as $circleCat)
                            <a
                                href="/collections/{{ $circleCat->slug }}"
                                class="hero-cat-circle-item"
                                data-circle-slug="{{ $circleCat->slug }}"
                                onclick="return navigateSPA(event, 'collection', {collectionSlug: '{{ $circleCat->slug }}'})"
                            >
                                <span class="hero-cat-circle-ring">
                                    <img
                                        src="{{ $circleCat->image_url ?: 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080' }}"
                                        alt="{{ $circleCat->name }}"
                                        loading="eager"
                                        onerror="this.onerror=null;this.src='https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';"
                                    >
                                    @if($circleCat->badge_text)
                                        <span class="hero-cat-badge">{{ $circleCat->badge_text }}</span>
                                    @endif
                                </span>
                                <span class="hero-cat-circle-name">{{ $circleCat->name }}</span>
                            </a>
                        @endforeach
                    </div>
                    <button type="button" class="hero-cat-scroll-btn next" onclick="scrollCategoryCircles(1)" title="Scroll Categories Right">›</button>
                </div>
            </div>

            <!-- Full-Width Auto-Sliding & Touch-Scrollable Hero Banner Carousel Section (Directly Below Categories) -->
            @php
                $heroSlides = $sections->where('section_type', 'hero_slide')->values();
            @endphp
            @if($heroSlides->count() > 0)
                <section id="heroBannerCarouselSection" class="hero-banner-carousel-section" aria-label="Featured Brand Sliding Banners">
                    <div class="hero-banner-carousel-container">
                        <div
                            id="heroBannerCarouselFrame"
                            class="hero-banner-carousel-frame"
                            onmouseenter="pauseHeroBannerAutoSlide(true)"
                            onmouseleave="pauseHeroBannerAutoSlide(false)"
                            ontouchstart="pauseHeroBannerAutoSlide(true)"
                            ontouchend="pauseHeroBannerAutoSlide(false)"
                        >
                            <!-- Left Navigation Button (Works on Desktop & Mobile) -->
                            <button
                                type="button"
                                class="hero-slider-nav-btn prev"
                                onclick="stepHeroBannerSlide(-1)"
                                aria-label="Previous Banner Slide"
                                title="Previous Banner"
                            >‹</button>

                            <!-- Touch-Scrollable & Smooth Auto-Sliding Track -->
                            <div id="heroBannerSliderTrack" class="hero-banner-slider-track">
                                @foreach($heroSlides as $slideIdx => $slide)
                                    @php
                                        $slideMeta = is_array($slide->items_json) ? $slide->items_json : [];
                                        $slideBadge = $slideMeta['badge'] ?? 'NEW ARRIVALS';
                                        $slideSubtitle = $slideMeta['subtitle'] ?? '';
                                        $slideCta = $slideMeta['cta_text'] ?? 'Shop Collection →';
                                        $slideLink = $slide->target_link ?: '/collections/new-arrivals';
                                        $slideImage = $slide->banner_image_url ?: 'https://www.aachho.com/cdn/shop/files/Diwali_Banner_12A.jpg?v=1792837385';
                                    @endphp
                                    <a
                                        href="{{ $slideLink }}"
                                        class="hero-banner-slide"
                                        data-slide-index="{{ $slideIdx }}"
                                        data-section-key="{{ $slide->section_key }}"
                                        onclick="return handleBannerLink(event, '{{ $slideLink }}')"
                                    >
                                        <img
                                            src="{{ $slideImage }}"
                                            alt="{{ $slide->title }}"
                                            loading="{{ $slideIdx === 0 ? 'eager' : 'lazy' }}"
                                        >
                                        <div class="hero-banner-overlay">
                                            @if($slideBadge)
                                                <span class="hero-banner-badge">✦ {{ $slideBadge }}</span>
                                            @endif
                                            @if($slide->title)
                                                <h2 class="hero-banner-title">{{ $slide->title }}</h2>
                                            @endif
                                            @if($slideSubtitle)
                                                <p class="hero-banner-subtitle">{{ $slideSubtitle }}</p>
                                            @endif
                                            @if($slideCta)
                                                <span class="hero-banner-cta">{{ $slideCta }}</span>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>

                            <!-- Right Navigation Button (Works on Desktop & Mobile) -->
                            <button
                                type="button"
                                class="hero-slider-nav-btn next"
                                onclick="stepHeroBannerSlide(1)"
                                aria-label="Next Banner Slide"
                                title="Next Banner"
                            >›</button>

                            <!-- Slide Indicator Icons / Dots -->
                            <div id="heroBannerSliderDots" class="hero-slider-dots" role="tablist" aria-label="Banner Slides">
                                @foreach($heroSlides as $slideIdx => $slide)
                                    <button
                                        type="button"
                                        class="hero-slider-dot {{ $slideIdx === 0 ? 'active' : '' }}"
                                        data-dot-index="{{ $slideIdx }}"
                                        onclick="goToHeroBannerSlide({{ $slideIdx }})"
                                        aria-label="Go to Banner {{ $slideIdx + 1 }}"
                                    ></button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            @foreach($sections as $sec)
                @if(in_array($sec->section_key, ['single_banner_6xGNez', 'single_banner_EjAeiD'], true) || $sec->section_type === 'hero_slide')
                    @continue
                @endif
                <div class="hp-section" data-section-key="{{ $sec->section_key }}" style="background-color: {{ $sec->bg_color ?: '#ffffff' }};">
                    @if($sec->header_image_url && !str_contains($sec->header_image_url, 'new-arrival_68b918dd-efcb-4e3e-993b-2d08278645e9.png'))
                        <div class="hp-header-graphic">
                            <img src="{{ $sec->header_image_url }}" alt="{{ $sec->title }}" loading="lazy">
                        </div>
                    @elseif($sec->section_type === 'featured_collection' && $sec->title)
                        <div class="hp-section-heading-clean">
                            <h2>{{ trim(str_ireplace('Featured Collection', '', $sec->title)) ?: $sec->title }}</h2>
                            <a
                                href="{{ $sec->target_link ?: '/collections/' . $sec->collection_slug }}"
                                onclick="return navigateSPA(event, 'collection', {collectionSlug: '{{ $sec->collection_slug ?: 'new-arrivals' }}'})"
                                style="font-size:12.5px;font-weight:600;color:var(--colorBtnPrimary);letter-spacing:0.08em;text-transform:uppercase;"
                            >Explore All →</a>
                        </div>
                    @endif

                    @if($sec->section_type === 'single_banner' && $sec->banner_image_url)
                        <div class="hp-single-banner">
                            <a href="{{ $sec->target_link ?: '/collections/new-arrivals' }}" onclick="return handleBannerLink(event, '{{ $sec->target_link ?: '/collections/new-arrivals' }}')">
                                <img src="{{ $sec->banner_image_url }}" alt="{{ $sec->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            </a>
                        </div>
                    @elseif($sec->section_type === 'multi_banner_grid' && is_array($sec->items_json))
                        <div class="hp-multi-grid cols-{{ $sec->grid_columns ?: 3 }}">
                            @foreach($sec->items_json as $tile)
                                <a
                                    href="{{ $tile['link'] ?? '/collections/suit-sets' }}"
                                    class="hp-grid-tile"
                                    onclick="return handleBannerLink(event, '{{ $tile['link'] ?? '/collections/suit-sets' }}')"
                                >
                                    <img src="{{ $tile['image_url'] ?? '' }}" alt="{{ $tile['title'] ?? '' }}" loading="lazy">
                                </a>
                            @endforeach
                        </div>
                    @elseif($sec->section_type === 'featured_collection')
                        <div class="collection-container">
                            <div
                                class="product-grid-4 js-homepage-collection-grid"
                                data-collection-slug="{{ $sec->collection_slug }}"
                                data-limit="{{ $sec->items_json['limit'] ?? 4 }}"
                            ></div>
                            <div class="view-all-wrap">
                                <a
                                    href="{{ $sec->target_link ?: '/collections/' . $sec->collection_slug }}"
                                    class="btn-aachho-primary"
                                    onclick="return navigateSPA(event, 'collection', {collectionSlug: '{{ $sec->collection_slug ?: 'new-arrivals' }}'})"
                                >
                                    View all
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach

            <!-- Shoppable Video Reels Carousel Widget -->
            <div class="video-reels-section">
                <div style="text-align:center;margin-bottom:14px;">
                    <h2 class="tenor-heading" style="font-size:22px;text-transform:uppercase;letter-spacing:0.18em;">Watch &amp; Shop Handcrafted Silks</h2>
                    <p style="font-size:14px;color:#777;">Click any look to explore sizes XS–5XL with 24-Hour Ready to Ship dispatch</p>
                </div>
                <div id="videoReelsContainer" class="video-reels-grid"></div>
            </div>

            <!-- Section 23: Bottom SEO Editorial Block -->
            <div class="seo-editorial-wrap">
                {!! $settings['seo_editorial_html'] ?? '' !!}
            </div>
        </section>

        <!-- 2. COLLECTION PAGE VIEW (/collections/{slug}) -->
        <section id="view-collection" class="spa-view" style="display:none;">
            <!-- Top One-Row Circular Categories Bar (Stays Consistent Across Home & Category Pages) -->
            <div class="hero-categories-showcase" aria-label="Category Switcher">
                <div class="hero-categories-inner">
                    <button type="button" class="hero-cat-scroll-btn prev" onclick="document.getElementById('subcatCirclesStrip')?.scrollBy({left:-360,behavior:'smooth'})" title="Scroll Categories Left">‹</button>
                    <div class="hero-categories-track" id="subcatCirclesStrip"></div>
                    <button type="button" class="hero-cat-scroll-btn next" onclick="document.getElementById('subcatCirclesStrip')?.scrollBy({left:360,behavior:'smooth'})" title="Scroll Categories Right">›</button>
                </div>
            </div>

            <div style="padding:0 12px;">
                <div class="collection-header-box">
                    <div style="font-size:12.5px;color:#888;margin-bottom:4px;">
                        <a href="/" onclick="return navigateSPA(event, 'home')">Home</a> / <span id="colBreadcrumbName">Suit Sets</span>
                    </div>
                    <h1 id="colTitleH1" class="collection-title-h1">Suit Sets</h1>
                    <p id="colDescriptionText" style="font-size:13.5px;color:#666;max-width:780px;margin:0 auto 10px;"></p>
                    <div style="display:inline-flex;align-items:center;gap:8px;background:#ffffff;padding:5px 14px;border-radius:20px;border:1px solid #eedbc2;">
                        <span id="colHeaderBadgeCount" style="font-size:12.5px;font-weight:600;color:var(--colorBtnPrimary);">All Products Loaded</span>
                        <span style="color:#ccc;">|</span>
                        <span style="font-size:12px;font-weight:500;color:#555;">★ 4.77 / 5 Verified Quality</span>
                    </div>
                </div>
            </div>

            <!-- Sidebar Filters + 4-Column Product Grid -->
            <div class="collection-main-layout">
                <div id="mobileFilterBackdrop" class="drawer-backdrop" onclick="toggleMobileFilterDrawer(false)"></div>
                <aside id="collectionFilterSidebar" class="filter-sidebar">
                    <div class="mobile-filter-sheet-header">
                        <strong style="font-size:15px;text-transform:uppercase;letter-spacing:0.1em;">⚙ Filter Handcrafted Styles</strong>
                        <button type="button" onclick="toggleMobileFilterDrawer(false)" style="background:none;border:none;font-size:24px;line-height:1;">&times;</button>
                    </div>
                    <div style="margin-bottom:14px;">
                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.1em;color:#888;margin-bottom:6px;">Active Filters</div>
                        <span style="display:inline-flex;align-items:center;gap:6px;background:var(--colorBtnPrimary);color:#fff;font-size:11.5px;font-weight:500;padding:4px 10px;border-radius:2px;">
                            IN STOCK &times;
                        </span>
                    </div>

                    <div class="filter-group">
                        <div class="filter-group-title">Ready to Ship ⚡</div>
                        <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer;">
                            <input type="checkbox" id="filterRtsOnly" onchange="renderCollectionProducts()">
                            <span>Dispatches in 24 Hours (⚡)</span>
                        </label>
                    </div>

                    <div class="filter-group">
                        <div class="filter-group-title">Size</div>
                        <div style="display:flex;flex-wrap:wrap;gap:6px;" id="filterSizeButtons">
                            @foreach(['XS','S','M','L','XL','2XL','28','30','32','34','2-3Y','4-5Y','6-7Y','8-9Y','10-11Y','Free Size'] as $sz)
                                <button type="button" class="card-size-chip" onclick="toggleSizeFilter('{{ $sz }}', this)">{{ $sz }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-group">
                        <div class="filter-group-title">Max Price (₹)</div>
                        <input type="range" id="filterMaxPrice" min="500" max="15000" step="250" value="15000" style="width:100%;accent-color:#d97676;" oninput="document.getElementById('filterPriceLabel').textContent='Up to ₹' + Number(this.value).toLocaleString('en-IN'); renderCollectionProducts();">
                        <div id="filterPriceLabel" style="font-size:13px;color:#666;margin-top:4px;">Up to ₹15,000</div>
                    </div>

                    <div class="filter-group">
                        <div class="filter-group-title">Fabric</div>
                        <div style="display:grid;gap:6px;font-size:13.5px;">
                            @foreach(['Cotton', 'Denim', 'Fleece', 'Chanderi', 'Silk', 'Georgette', 'Chiffon', 'Wool'] as $fab)
                                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                    <input type="radio" name="fabric_filter" value="{{ $fab }}" onchange="renderCollectionProducts()">
                                    <span>{{ $fab }}</span>
                                </label>
                            @endforeach
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:#d97676;">
                                <input type="radio" name="fabric_filter" value="" checked onchange="renderCollectionProducts()">
                                <span>All Fabrics</span>
                            </label>
                        </div>
                    </div>

                    <div class="mobile-filter-sheet-footer">
                        <button type="button" onclick="resetCollectionFilters()" style="padding:11px;border:1px solid var(--colorBorder);background:#fff;border-radius:6px;font-weight:600;font-size:13px;">Reset All</button>
                        <button type="button" class="btn-aachho-primary" style="padding:11px;border-radius:6px;font-size:13px;" onclick="toggleMobileFilterDrawer(false)">Apply Filters</button>
                    </div>
                </aside>

                <div>
                    <!-- Mobile App Sticky Filter & RTS Quick Bar -->
                    <div class="mobile-filter-bar">
                        <button type="button" class="mobile-filter-btn" onclick="toggleMobileFilterDrawer(true)">
                            <span>⚙ Filter &amp; Size</span>
                        </button>
                        <button type="button" id="mobileRtsQuickToggleBtn" class="mobile-filter-btn" onclick="toggleMobileRtsQuickFilter()">
                            <span>⚡ Ready to Ship (24H)</span>
                        </button>
                    </div>

                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid var(--colorBorder);">
                        <div id="colProductsCount" style="font-size:14px;color:#666;">Showing products</div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <label for="colSortSelect" style="font-size:13px;color:#666;">Sort by:</label>
                            <select id="colSortSelect" onchange="renderCollectionProducts()" style="padding:7px 12px;border:1px solid var(--colorBorder);border-radius:3px;font-family:var(--fontBody);font-size:13.5px;">
                                <option value="featured">Featured</option>
                                <option value="bestselling">Best selling</option>
                                <option value="az">Alphabetically, A-Z</option>
                                <option value="za">Alphabetically, Z-A</option>
                                <option value="price_asc">Price, low to high</option>
                                <option value="price_desc">Price, high to low</option>
                                <option value="discount_desc">Discount, high to low</option>
                            </select>
                        </div>
                    </div>

                    <div id="collectionProductGrid" class="product-grid-4"></div>
                </div>
            </div>
        </section>

        <!-- 3. PRODUCT DETAIL PAGE (PDP) VIEW (/products/{slug}) -->
        <section id="view-product" class="spa-view" style="display:none;">
            <div class="pdp-container">
                <div style="font-size:13px;color:#888;margin-bottom:16px;">
                    <a href="/" onclick="return navigateSPA(event, 'home')">Home</a> &gt;
                    <a href="/collections/all" id="pdpBreadcrumbCat" onclick="return navigateSPA(event, 'collection', {collectionSlug: currentPdpCategorySlug})">All</a> &gt;
                    <span id="pdpBreadcrumbTitle">Product</span>
                </div>

                <div class="pdp-grid">
                    <!-- Left: Vertical Thumbnail Rail + 1800x1800 Main Image Viewer -->
                    <div class="pdp-gallery-wrap">
                        <div id="pdpThumbsRail" class="pdp-thumbs-rail"></div>
                        <div class="pdp-main-viewer">
                            <img id="pdpMainImage" src="" alt="Product Image">
                        </div>
                    </div>

                    <!-- Right: Details, Size Selector, Ready-to-Ship Timer, Specs, Accordions -->
                    <div>
                        <div id="pdpVendorLink" style="font-size:13px;text-transform:uppercase;letter-spacing:0.14em;color:#888;">Aachho</div>
                        <h1 id="pdpTitleH1" class="pdp-title-h1"></h1>

                        <!-- Judge.me Star Rating -->
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:14px;">
                            <span style="color:#f5a623;font-size:16px;letter-spacing:2px;">★★★★★</span>
                            <span id="pdpRatingText" style="font-size:13.5px;color:#555;">4.77 / 5 · 92 reviews</span>
                        </div>

                        <!-- Sale Price + Strikethrough MRP + #d97676 Discount Badge -->
                        <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:4px;">
                            <span id="pdpSalePrice" style="font-size:24px;font-weight:600;color:var(--colorPrice);">₹ 3,425</span>
                            <span id="pdpComparePrice" style="font-size:16px;color:#999;text-decoration:line-through;">₹ 13,700</span>
                            <span id="pdpDiscountBadge" class="price-discount-pill" style="font-size:12.5px;padding:3px 9px;">75% off</span>
                        </div>
                        <div style="font-size:12.5px;color:#777;margin-bottom:18px;">Inclusive of all taxes · Free Shipping across India</div>

                        <!-- Size Selector & Size Chart Trigger -->
                        <div style="display:flex;align-items:center;justify-content:space-between;">
                            <span style="font-size:13.5px;font-weight:500;text-transform:uppercase;letter-spacing:0.08em;">Size: <strong id="pdpSelectedSizeLabel">M</strong></span>
                            <button type="button" onclick="toggleSizeChartModal(true)" style="background:none;border:none;color:var(--colorBtnPrimary);font-size:13.5px;font-weight:500;text-decoration:underline;">
                                Size chart →
                            </button>
                        </div>
                        <div id="pdpSizePills" class="pdp-size-pills"></div>

                        <!-- Ready to Ship Live Countdown Box -->
                        <div id="pdpRtsBox" class="pdp-rts-box">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                                <strong style="color:#b85d19;display:inline-flex;align-items:center;gap:6px;">
                                    <span>⚡ Ready to Ship</span>
                                    <span style="font-size:12px;background:#fff;padding:1px 7px;border-radius:10px;border:1px solid #eccfa8;">Dispatches within 24 hours</span>
                                </strong>
                            </div>
                            <div style="font-size:13px;color:#555;">
                                Order within <strong id="rtsCountdownTimer" style="color:var(--colorBtnPrimary);">1h 59m 20s</strong> to get express dispatch from Jaipur HQ
                            </div>
                        </div>

                        <!-- Sibling Color Swatches -->
                        <div style="margin:14px 0;">
                            <div style="font-size:12.5px;text-transform:uppercase;letter-spacing:0.08em;color:#777;margin-bottom:8px;">More Colors &amp; Silhouettes</div>
                            <div id="pdpColorSwatches" style="display:flex;gap:10px;overflow-x:auto;padding-bottom:4px;"></div>
                        </div>

                        <!-- Trust Line & Full-Width #d97676 ADD TO CART CTA -->
                        <div style="font-size:13px;font-weight:500;color:#555;text-align:center;background:#fafafa;padding:8px;border-radius:3px;margin:14px 0 10px;">
                            {{ $settings['trust_headline'] ?? '900K+ Trusted Customers | 1.1M+ Happy Followers' }}
                        </div>

                        <div style="display:grid;grid-template-columns:52px 1fr 1fr;gap:10px;margin-bottom:16px;">
                            <button type="button" id="pdpWishlistBtn" onclick="togglePdpWishlist()" style="height:48px;border:1px solid var(--colorBorder);background:#fff;border-radius:var(--buttonRadius);display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--colorBtnPrimary);">
                                ♡
                            </button>
                            <button type="button" class="btn-aachho-primary" style="height:48px;font-size:14px;width:100%;padding:0 14px;" onclick="addCurrentPdpToCart()">
                                ADD TO CART
                            </button>
                            <button type="button" onclick="buyNowCurrentPdp()" style="height:48px;font-size:14px;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;background:#1a1a1a;color:#fff;border:none;border-radius:var(--buttonRadius);width:100%;padding:0 14px;">
                                ⚡ BUY NOW
                            </button>
                        </div>

                        <!-- Trust Badges Strip -->
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;text-align:center;padding:12px;border:1px solid var(--colorBorder);border-radius:4px;font-size:12.5px;background:#fff;">
                            <div>🚚 <strong>Free Shipping</strong><br><span style="color:#777;">On Prepaid &amp; COD*</span></div>
                            <div>🌍 <strong>Worldwide</strong><br><span style="color:#777;">220+ Destinations</span></div>
                            <div>🎁 <strong>Extra 5% Off</strong><br><span style="color:#777;">Prepaid Code: PRE5</span></div>
                        </div>

                        <!-- 2-Column Specifications List -->
                        <div style="margin-top:20px;">
                            <h3 class="tenor-heading" style="font-size:15px;text-transform:uppercase;letter-spacing:0.14em;margin-bottom:8px;">Specifications</h3>
                            <div id="pdpSpecsGrid" class="pdp-specs-grid"></div>
                        </div>

                        <!-- Collapsible Description & Shipping Information -->
                        <div style="border-top:1px solid var(--colorBorder);margin-top:16px;">
                            <details open style="border-bottom:1px solid var(--colorBorder);padding:13px 0;">
                                <summary style="font-family:var(--fontHeading);font-size:14px;text-transform:uppercase;letter-spacing:0.14em;cursor:pointer;">Description &amp; Care</summary>
                                <div id="pdpDescriptionHtml" style="padding-top:10px;font-size:14px;color:#555;line-height:1.65;"></div>
                            </details>
                            <details style="border-bottom:1px solid var(--colorBorder);padding:13px 0;">
                                <summary style="font-family:var(--fontHeading);font-size:14px;text-transform:uppercase;letter-spacing:0.14em;cursor:pointer;">Shipping, Delivery &amp; Returns Information</summary>
                                <div id="pdpShippingHtml" style="padding-top:10px;font-size:14px;color:#555;line-height:1.65;"></div>
                            </details>
                        </div>
                    </div>
                </div>

                <!-- Judge.me Customer Reviews Section -->
                <div style="margin-top:52px;padding-top:36px;border-top:1px solid var(--colorBorder);">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
                        <div>
                            <h2 class="tenor-heading" style="font-size:21px;text-transform:uppercase;letter-spacing:0.14em;">Customer Reviews</h2>
                            <div style="font-size:14px;color:#666;margin-top:4px;">Verified Judge.me Reviews from Aachho Customers</div>
                        </div>
                        <button type="button" class="btn-aachho-primary" onclick="document.getElementById('writeReviewFormWrap').style.display = document.getElementById('writeReviewFormWrap').style.display === 'none' ? 'block' : 'none'">
                            Write a review
                        </button>
                    </div>

                    <div id="writeReviewFormWrap" style="display:none;background:var(--colorCream);padding:20px;border-radius:4px;margin-bottom:24px;">
                        <h4 class="tenor-heading" style="margin-bottom:12px;">Share Your Experience</h4>
                        <form onsubmit="return submitProductReview(event)" class="review-form-grid">
                            <input type="text" id="revName" placeholder="Your Name *" required style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                            <input type="text" id="revCity" placeholder="Your City (e.g. Jaipur, Delhi)" style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                            <select id="revRating" style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                                <option value="5">★★★★★ (5 Stars - Love it!)</option>
                                <option value="4">★★★★☆ (4 Stars - Very Good)</option>
                                <option value="3">★★★☆☆ (3 Stars)</option>
                            </select>
                            <input type="text" id="revSize" placeholder="Size Purchased (e.g. M, L)" value="M" style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                            <input type="text" id="revTitle" class="checkout-span-2" placeholder="Review Headline *" required style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                            <textarea id="revComment" class="checkout-span-2" rows="3" placeholder="Tell us about the fabric, fit, and delivery..." required style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;"></textarea>
                            <div class="checkout-span-2">
                                <button type="submit" class="btn-aachho-primary">Submit Verified Review</button>
                            </div>
                        </form>
                    </div>

                    <div id="pdpReviewsList" style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;"></div>
                </div>

                <!-- You May Also Like Carousel -->
                <div style="margin-top:48px;padding-top:32px;border-top:1px solid var(--colorBorder);">
                    <h2 class="tenor-heading" style="text-align:center;font-size:21px;text-transform:uppercase;letter-spacing:0.16em;margin-bottom:24px;">You May Also Like</h2>
                    <div id="pdpRelatedGrid" class="product-grid-4"></div>
                </div>
            </div>
        </section>

        <!-- 4. CHECKOUT PAGE VIEW (/checkout) -->
        <section id="view-checkout" class="spa-view" style="display:none;">
            <div style="max-width:1220px;margin:0 auto;padding:36px 24px 64px;">
                <div style="text-align:center;margin-bottom:28px;">
                    <span style="font-size:12px;text-transform:uppercase;letter-spacing:0.16em;color:var(--colorBtnPrimary);font-weight:600;">GoKwik × Aachho Express Checkout</span>
                    <h1 class="tenor-heading" style="font-size:26px;text-transform:uppercase;letter-spacing:0.12em;margin-top:4px;">Secure Shipping &amp; Payment</h1>
                </div>

                <form id="checkoutForm" onsubmit="return handleCheckoutSubmit(event)" style="display:grid;grid-template-columns:1.35fr 1fr;gap:36px;align-items:start;">
                    <!-- Left: Customer Address, Delivery Method & Payment Method -->
                    <div style="display:grid;gap:24px;">
                        <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:4px;padding:22px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                                <h3 class="tenor-heading" style="font-size:16px;text-transform:uppercase;letter-spacing:0.12em;">1. Contact &amp; Shipping Address</h3>
                                <button type="button" onclick="navigateView('account')" style="background:#fff5e8;border:1px solid #efd9c1;color:var(--colorBtnPrimary);padding:4px 10px;border-radius:14px;font-size:12px;font-weight:600;">
                                    👤 Use Saved Profile
                                </button>
                            </div>
                            <div class="checkout-address-grid">
                                <div>
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">Full Name *</label>
                                    <input type="text" id="chkName" required value="Ananya Sharma" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                                <div>
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">Mobile Number (WhatsApp Updates) *</label>
                                    <input type="text" id="chkPhone" required value="+91 9811223344" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                                <div class="checkout-span-2">
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">Email Address *</label>
                                    <input type="email" id="chkEmail" required value="ananya.sharma@example.com" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                                <div class="checkout-span-2">
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">Complete House / Flat / Landmark Address *</label>
                                    <input type="text" id="chkAddress" required value="B-42, Greater Kailash Part II" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                                <div>
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">Pincode *</label>
                                    <input type="text" id="chkPincode" required value="110048" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                                <div>
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">City *</label>
                                    <input type="text" id="chkCity" required value="New Delhi" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                                <div>
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">State *</label>
                                    <input type="text" id="chkState" required value="Delhi" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                                <div>
                                    <label style="font-size:12.5px;color:#666;display:block;margin-bottom:4px;">Country</label>
                                    <input type="text" id="chkCountry" value="India" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:3px;">
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Method Selection (From SQLite delivery_methods) -->
                        <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:4px;padding:22px;">
                            <h3 class="tenor-heading" style="font-size:16px;text-transform:uppercase;letter-spacing:0.12em;margin-bottom:14px;">2. Delivery &amp; Courier Method</h3>
                            <div style="display:grid;gap:10px;">
                                @foreach($deliveryMethods as $dm)
                                    <label style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border:1px solid var(--colorBorder);border-radius:4px;cursor:pointer;background:{{ $loop->first ? '#fff5e8' : '#fff' }};">
                                        <span style="display:flex;align-items:center;gap:10px;">
                                            <input type="radio" name="chk_delivery_method" value="{{ $dm->id }}" data-charge="{{ $dm->charge }}" {{ $loop->first ? 'checked' : '' }} onchange="recalculateCheckoutTotals()">
                                            <span>
                                                <strong style="font-size:14.5px;display:block;">{{ $dm->name }}</strong>
                                                <small style="color:#666;">{{ $dm->courier_partner }} · {{ $dm->estimated_days }}</small>
                                            </span>
                                        </span>
                                        <strong style="color:var(--colorBtnPrimary);font-size:14px;">
                                            {{ $dm->charge > 0 ? '₹' . number_format($dm->charge) : 'FREE' }}
                                        </strong>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Payment Method Selection (From SQLite payment_methods) -->
                        <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:4px;padding:22px;">
                            <h3 class="tenor-heading" style="font-size:16px;text-transform:uppercase;letter-spacing:0.12em;margin-bottom:14px;">3. Payment Method</h3>
                            <div style="display:grid;gap:10px;">
                                @foreach($paymentMethods as $pm)
                                    <label style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border:1px solid var(--colorBorder);border-radius:4px;cursor:pointer;">
                                        <span style="display:flex;align-items:center;gap:10px;">
                                            <input
                                                type="radio"
                                                name="chk_payment_method"
                                                value="{{ $pm->code }}"
                                                data-extra-disc="{{ $pm->extra_discount_percent }}"
                                                {{ $loop->first ? 'checked' : '' }}
                                                onchange="recalculateCheckoutTotals()"
                                            >
                                            <span>
                                                <strong style="font-size:14.5px;display:block;">{{ $pm->name }}</strong>
                                                <small style="color:#666;">{{ $pm->description }}</small>
                                            </span>
                                        </span>
                                        @if($pm->badge_text)
                                            <span class="price-discount-pill">{{ $pm->badge_text }}</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Right: Order Summary & Coupons -->
                    <div style="background:var(--colorCream);border:1px solid #eedbc2;border-radius:4px;padding:24px;position:sticky;top:130px;">
                        <h3 class="tenor-heading" style="font-size:17px;text-transform:uppercase;letter-spacing:0.12em;margin-bottom:16px;">Order Summary</h3>
                        <div id="checkoutItemsList" style="display:grid;gap:12px;max-height:300px;overflow-y:auto;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--colorBorder);"></div>

                        <!-- Coupon Selector -->
                        <div style="margin-bottom:16px;">
                            <label style="font-size:12.5px;font-weight:500;display:block;margin-bottom:6px;">Apply Coupon Code</label>
                            <div style="display:flex;gap:8px;">
                                <input type="text" id="chkCouponInput" placeholder="PRE5 / TYOHAR10 / AACHHO15" value="PRE5" style="flex:1;padding:9px 12px;border:1px solid var(--colorBorder);border-radius:3px;text-transform:uppercase;">
                                <button type="button" class="btn-aachho-primary" style="padding:9px 16px;" onclick="applyCouponCode(document.getElementById('chkCouponInput').value)">Apply</button>
                            </div>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;">
                                @foreach($coupons as $cp)
                                    <button type="button" onclick="applyCouponCode('{{ $cp->code }}')" style="font-size:11.5px;background:#fff;border:1px dashed var(--colorBtnPrimary);color:var(--colorBtnPrimary);padding:3px 8px;border-radius:3px;">
                                        {{ $cp->code }} ({{ $cp->discount_type === 'percentage' ? $cp->discount_value . '% OFF' : '₹' . $cp->discount_value . ' OFF' }})
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div style="display:grid;gap:8px;font-size:14.5px;border-top:1px solid var(--colorBorder);padding-top:14px;">
                            <div style="display:flex;justify-content:space-between;">
                                <span>Subtotal</span>
                                <strong id="chkSummarySubtotal">₹0</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;color:var(--colorTextSavings);">
                                <span>Prepaid Discount (5% Off)</span>
                                <strong id="chkSummaryPrepaidDisc">-₹0</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;color:var(--colorTextSavings);">
                                <span>Coupon Savings</span>
                                <strong id="chkSummaryCouponDisc">-₹0</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span>Shipping</span>
                                <strong id="chkSummaryShipping" style="color:#1b873f;">FREE</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-size:18px;font-weight:600;border-top:1px solid var(--colorBorder);padding-top:12px;margin-top:4px;">
                                <span>Total Payable</span>
                                <span id="chkSummaryTotal">₹0</span>
                            </div>
                        </div>

                        <button type="submit" id="placeOrderSubmitBtn" class="gokwik-checkout-btn" style="margin-top:18px;">
                            <span>PLACE ORDER NOW</span>
                            <span>→</span>
                        </button>
                        <div style="text-align:center;font-size:12px;color:#777;margin-top:10px;">
                            100% Authentic Jaipur Handcrafted Guarantee · Powered by GoKwik
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- 5. ORDERS & LIVE TRACKING PAGE VIEW (/orders & /track-order) -->
        <section id="view-orders" class="spa-view" style="display:none;">
            <div style="max-width:1180px;margin:0 auto;padding:36px 24px 64px;">
                <div style="text-align:center;margin-bottom:28px;">
                    <span style="font-size:12px;text-transform:uppercase;letter-spacing:0.16em;color:var(--colorBtnPrimary);font-weight:600;">support.aachho.com Portal</span>
                    <h1 class="tenor-heading" style="font-size:26px;text-transform:uppercase;letter-spacing:0.14em;margin-top:4px;">My Orders, Live AWB Tracking &amp; Exchange</h1>
                </div>

                <!-- Order Lookup Bar -->
                <div style="max-width:660px;margin:0 auto 32px;display:flex;gap:10px;">
                    <input
                        type="text"
                        id="orderTrackSearchInput"
                        placeholder="Enter Order # (e.g. AAC-2026-90101), AWB #, Phone or Email..."
                        style="flex:1;padding:12px 16px;border:1px solid var(--colorBorder);border-radius:3px;font-size:14.5px;"
                    >
                    <button type="button" class="btn-aachho-primary" onclick="searchOrderTracking()">Track Order</button>
                </div>

                <div id="ordersTrackingResults" style="display:grid;gap:24px;"></div>
            </div>
        </section>

        <!-- 6. DELIVERY & LOGISTICS PAGE VIEW (/delivery) -->
        <section id="view-delivery" class="spa-view" style="display:none;">
            <div style="max-width:1180px;margin:0 auto;padding:36px 24px 64px;">
                <div style="text-align:center;margin-bottom:32px;">
                    <span style="font-size:12px;text-transform:uppercase;letter-spacing:0.16em;color:var(--colorBtnPrimary);font-weight:600;">Jaipur Fulfillment &amp; Global Logistics</span>
                    <h1 class="tenor-heading" style="font-size:26px;text-transform:uppercase;letter-spacing:0.14em;margin-top:4px;">Delivery Timeline, Pincode Checker &amp; Shipping Methods</h1>
                </div>

                <!-- Live Pincode Checker Card -->
                <div style="background:var(--colorCream);border:1px solid #eedbc2;border-radius:6px;padding:24px;max-width:720px;margin:0 auto 36px;text-align:center;">
                    <h3 class="tenor-heading" style="font-size:17px;margin-bottom:8px;">Check Express 24-Hour Ready-to-Ship Serviceability</h3>
                    <p style="font-size:14px;color:#666;margin-bottom:14px;">Enter your 6-digit Indian Pincode or International Country to verify delivery dates &amp; COD availability</p>
                    <div style="display:flex;gap:10px;max-width:460px;margin:0 auto;">
                        <input type="text" id="pincodeCheckInput" value="302022" placeholder="Enter Pincode (e.g. 110048, 400053, 302022)" style="flex:1;padding:11px 14px;border:1px solid var(--colorBorder);border-radius:3px;">
                        <button type="button" class="btn-aachho-primary" onclick="verifyPincodeServiceability()">Check Now</button>
                    </div>
                    <div id="pincodeCheckResult" style="margin-top:14px;font-size:14px;font-weight:500;color:#1b873f;">
                        ✓ Serviceable via BlueDart Priority Air &amp; Delhivery Express · Ready-to-Ship (⚡) dispatches in 24 Hours · Free Shipping &amp; COD Available!
                    </div>
                </div>

                <!-- All Active Delivery Methods Table -->
                <div class="delivery-methods-grid">
                    @foreach($deliveryMethods as $dm)
                        <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:4px;padding:22px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                                <strong style="font-size:16px;">{{ $dm->name }}</strong>
                                <span class="price-discount-pill">{{ $dm->charge > 0 ? '₹' . number_format($dm->charge) : 'FREE SHIPPING' }}</span>
                            </div>
                            <div style="font-size:14px;color:#555;margin-bottom:6px;"><strong>Courier Partner:</strong> {{ $dm->courier_partner }}</div>
                            <div style="font-size:14px;color:#555;margin-bottom:6px;"><strong>Timeline:</strong> {{ $dm->estimated_days }}</div>
                            <div style="font-size:13.5px;color:#777;"><strong>Coverage:</strong> {{ $dm->zones_covered }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 7. STATIC & POLICY PAGES VIEW (/pages/{slug} & /policies/{slug}) -->
        <section id="view-page" class="spa-view" style="display:none;">
            <div style="max-width:1080px;margin:0 auto;padding:40px 24px 64px;" id="dynamicPageContainer"></div>
        </section>

        <!-- 8. MOBILE APP VISUAL CATEGORIES EXPLORER VIEW (/categories) -->
        <section id="view-categories" class="spa-view" style="display:none;">
            <div class="app-hub-container">
                <div style="margin-bottom:14px;">
                    <h1 class="tenor-heading" style="font-size:21px;text-transform:uppercase;letter-spacing:0.12em;">Explore All Categories</h1>
                </div>

                <div id="appCategoriesExplorerGrid" class="app-cat-cards-grid"></div>
            </div>
        </section>

        <!-- 9. CUSTOMER LOGIN, REGISTER & MOBILE APP ACCOUNT HUB VIEW (/account & /login) -->
        <section id="view-account" class="spa-view" style="display:none;">
            <div class="app-hub-container" id="appAccountHubContainer"></div>
        </section>

    </main>

    <!-- GoKwik Slide-Out Cart Drawer -->
    <div id="cartDrawerBackdrop" class="drawer-backdrop" onclick="toggleCartDrawer(false)"></div>
    <aside id="gokwikCartDrawer" class="gokwik-cart-drawer" aria-label="Shopping Cart Drawer">
        <div class="gokwik-top-login">
            <span id="gokwikTopLoginText" onclick="toggleCartDrawer(false); navigateView('account');" style="cursor:pointer;">Login to unlock exclusive offers &gt;</span>
            <button type="button" onclick="toggleCartDrawer(false)" style="background:none;border:none;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div class="gokwik-promo-strip">
            {{ $settings['cart_promo_banner'] ?? 'FLAT 50% OFF: Last Few Mins Left' }}
        </div>

        <div class="gokwik-cart-body">
            <div id="cartDrawerItemsList"></div>

            <!-- GoKwik Coupons & Offers Box -->
            <div class="gokwik-coupon-box">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div>
                        <strong style="font-size:13.5px;color:var(--colorBtnPrimary);">Code: PRE5</strong>
                        <div id="cartPre5SavingsText" style="font-size:12px;color:#555;">Save 5% automatically on Prepaid checkout</div>
                    </div>
                    <button type="button" onclick="applyCouponCode('PRE5')" style="background:var(--colorBtnPrimary);color:#fff;border:none;padding:6px 12px;border-radius:3px;font-size:12px;font-weight:600;">
                        Apply
                    </button>
                </div>
            </div>

            <!-- Cart Upsell Quick-Add -->
            <div style="margin-top:18px;">
                <div style="font-size:12.5px;font-weight:600;text-transform:uppercase;letter-spacing:0.08em;color:#777;margin-bottom:10px;">Pair It With Handcrafted Accessories</div>
                <div id="cartUpsellList" style="display:grid;gap:10px;"></div>
            </div>
        </div>

        <div class="gokwik-footer">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <span style="font-size:14px;font-weight:500;">Estimated Total ⌄</span>
                <strong id="cartDrawerSubtotal" style="font-size:18px;">₹0.00</strong>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;font-size:12px;color:#1b873f;margin-bottom:6px;">
                <span>✓ FREE shipping included</span>
                <span id="cartPrepaidBadgeText" style="color:var(--colorTextSavings);font-weight:500;">Save 5% on Prepaid</span>
            </div>
            <button type="button" class="gokwik-checkout-btn" onclick="toggleCartDrawer(false); navigateView('checkout');">
                <span>CHECKOUT</span>
                <span style="font-size:11px;background:rgba(255,255,255,0.18);padding:2px 8px;border-radius:12px;">UPI · GPay · PhonePe · COD</span>
            </button>
            <div style="text-align:center;font-size:11px;color:#999;margin-top:8px;">
                100% Secure Payments · Powered by GoKwik
            </div>
        </div>
    </aside>

    <!-- Size Guide Modal (IN / CM Tabs matching Aachho PDP) -->
    <div id="sizeChartModal" class="modal-overlay" onclick="if(event.target===this) toggleSizeChartModal(false)">
        <div class="modal-card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                <h3 class="tenor-heading" style="font-size:18px;text-transform:uppercase;letter-spacing:0.14em;">Aachho Women Size Chart (XS – 5XL)</h3>
                <button type="button" onclick="toggleSizeChartModal(false)" style="background:none;border:none;font-size:24px;">&times;</button>
            </div>
            <p style="font-size:13.5px;color:#666;">All measurements are body measurements in Inches (IN). For a relaxed comfort fit, choose one size up.</p>
            <table class="size-table">
                <thead>
                    <tr>
                        <th>Size</th>
                        <th>Bust (IN)</th>
                        <th>Waist (IN)</th>
                        <th>Hip (IN)</th>
                        <th>Shoulder (IN)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><strong>XS</strong></td><td>34</td><td>28</td><td>36</td><td>13.5</td></tr>
                    <tr><td><strong>S</strong></td><td>36</td><td>30</td><td>38</td><td>14.0</td></tr>
                    <tr><td><strong>M</strong></td><td>38</td><td>32</td><td>40</td><td>14.5</td></tr>
                    <tr><td><strong>L</strong></td><td>40</td><td>34</td><td>42</td><td>15.0</td></tr>
                    <tr><td><strong>XL</strong></td><td>42</td><td>36</td><td>44</td><td>15.5</td></tr>
                    <tr><td><strong>2XL</strong></td><td>44</td><td>38</td><td>46</td><td>16.0</td></tr>
                    <tr><td><strong>3XL</strong></td><td>46</td><td>40</td><td>48</td><td>16.5</td></tr>
                    <tr><td><strong>4XL</strong></td><td>48</td><td>42</td><td>50</td><td>17.0</td></tr>
                    <tr><td><strong>5XL</strong></td><td>50</td><td>44</td><td>52</td><td>17.5</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Order Exchange & Return Request Bottom-Sheet / Modal -->
    <div id="exchangeModal" class="modal-overlay" onclick="if(event.target===this) closeExchangeModal()">
        <div class="modal-card" style="max-width:520px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <h3 class="tenor-heading" style="font-size:18px;text-transform:uppercase;letter-spacing:0.12em;">↺ Easy Size Exchange &amp; Return</h3>
                <button type="button" onclick="closeExchangeModal()" style="background:none;border:none;font-size:24px;">&times;</button>
            </div>
            <p style="font-size:13px;color:#666;margin-bottom:14px;">Schedule a doorstep reverse pickup from your address within 7 days of delivery.</p>
            <form onsubmit="return submitExchangeRequest(event)" style="display:grid;gap:12px;">
                <div>
                    <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:4px;">Order Number *</label>
                    <input type="text" id="exchOrderNumber" required placeholder="e.g. AAC-2026-90101" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:4px;">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:4px;">Request Type</label>
                        <select id="exchResolution" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:4px;">
                            <option value="Size Exchange">Size Exchange</option>
                            <option value="Style Exchange">Style Exchange</option>
                            <option value="Return & Credit">Return &amp; Store Credit</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:4px;">Preferred New Size</label>
                        <select id="exchPreferredSize" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:4px;">
                            @foreach(['XS','S','M','L','XL','2XL','3XL','4XL','5XL','Free Size'] as $sz)
                                <option value="{{ $sz }}" {{ $sz === 'L' ? 'selected' : '' }}>Size {{ $sz }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:4px;">Reason for Exchange / Return *</label>
                    <input type="text" id="exchReason" required value="Need one size larger for comfort fit" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:4px;">
                </div>
                <button type="submit" class="btn-aachho-primary" style="width:100%;padding:12px;">Confirm Reverse Pickup Request</button>
            </form>
        </div>
    </div>

    <!-- Mobile App Sticky PDP Action Bar (Visible on Mobile Product Detail Page) -->
    <div id="mobilePdpStickyBar" class="mobile-pdp-sticky-bar">
        <button type="button" onclick="togglePdpWishlist()" style="height:42px;border:1px solid var(--colorBorder);background:#fff;border-radius:6px;font-size:18px;color:var(--colorBtnPrimary);display:flex;align-items:center;justify-content:center;">
            ♡
        </button>
        <button type="button" class="btn-aachho-primary" style="height:42px;padding:0 10px;border-radius:6px;font-size:12.5px;font-weight:600;" onclick="addCurrentPdpToCart()">
            ADD TO BAG (<span id="mobilePdpStickySize">M</span>)
        </button>
        <button type="button" onclick="buyNowCurrentPdp()" style="height:42px;padding:0 10px;border-radius:6px;font-size:12.5px;font-weight:600;background:#1a1a1a;color:#fff;border:none;letter-spacing:0.06em;">
            ⚡ BUY NOW
        </button>
    </div>

    <!-- Native Mobile App Floating Toast Banner -->
    <div id="appToastBanner" class="app-toast-banner" role="status" aria-live="polite">
        <span id="appToastMessage">✓ Added to your Aachho Bag</span>
    </div>

    <!-- Instant Brief Category Reload Overlay -->
    <div id="appCategoryReloadOverlay" class="category-reload-overlay" aria-hidden="true">
        <div class="category-reload-pill">
            <span class="category-reload-spinner"></span>
            <span id="appCategoryReloadText">Loading category products...</span>
        </div>
    </div>

    <!-- Exact 5-Column #fdeee7 Footer -->
    <footer class="site-footer">
        <div class="footer-grid">
            <!-- Col 1: Top Categories -->
            <div class="footer-col">
                <h4>Top Categories</h4>
                <ul>
                    @foreach($topNavCategories as $footCat)
                        <li>
                            <a href="/collections/{{ $footCat->slug }}" onclick="return navigateSPA(event, 'collection', {collectionSlug: '{{ $footCat->slug }}'})">
                                {{ $footCat->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Col 2: Discover -->
            <div class="footer-col">
                <h4>Discover</h4>
                <ul>
                    <li><a href="/pages/about-us" onclick="return navigateSPA(event, 'page', {pageSlug: 'about-us'})">About Us</a></li>
                    <li><a href="/pages/store-locator" onclick="return navigateSPA(event, 'page', {pageSlug: 'store-locator'})">Stores (Jaipur Flagship)</a></li>
                    <li><a href="/pages/join-us" onclick="return navigateSPA(event, 'page', {pageSlug: 'join-us'})">Careers</a></li>
                    <li><a href="/pages/reviews" onclick="return navigateSPA(event, 'page', {pageSlug: 'reviews'})">Customer Reviews</a></li>
                    <li><a href="/pages/media" onclick="return navigateSPA(event, 'page', {pageSlug: 'media'})">Media</a></li>
                    <li><a href="/pages/business-query" onclick="return navigateSPA(event, 'page', {pageSlug: 'business-query'})">Business Query</a></li>
                    <li><a href="/pages/celeb-closet" onclick="return navigateSPA(event, 'page', {pageSlug: 'celeb-closet'})">Celeb Closet</a></li>
                </ul>
            </div>

            <!-- Col 3: Support -->
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="/pages/fraud-alert-customer-awareness" onclick="return navigateSPA(event, 'page', {pageSlug: 'fraud-alert-customer-awareness'})">Fraud Alert</a></li>
                    <li><a href="/track-order" onclick="return navigateSPA(event, 'orders')">Track Order</a></li>
                    <li><a href="/orders" onclick="event.preventDefault(); openExchangeModal(); return false;">Exchange Request</a></li>
                    <li><a href="/delivery" onclick="return navigateSPA(event, 'delivery')">Delivery &amp; Logistics</a></li>
                    <li><a href="/pages/contact-us" onclick="return navigateSPA(event, 'page', {pageSlug: 'contact-us'})">Contact Us</a></li>
                    <li><a href="/account" onclick="return navigateSPA(event, 'account')">My Account &amp; App Login</a></li>
                    <li><a href="{{ route('admin.dashboard') }}" style="color:var(--colorBtnPrimary);font-weight:600;">Admin Dashboard (CMS)</a></li>
                </ul>
            </div>

            <!-- Col 4: Policies -->
            <div class="footer-col">
                <h4>Policies</h4>
                <ul>
                    <li><a href="/policies/shipping-policy" onclick="return navigateSPA(event, 'page', {pageSlug: 'shipping-policy'})">Shipping Policy</a></li>
                    <li><a href="/policies/privacy-policy" onclick="return navigateSPA(event, 'page', {pageSlug: 'privacy-policy'})">Privacy Policy</a></li>
                    <li><a href="/policies/refund-policy" onclick="return navigateSPA(event, 'page', {pageSlug: 'refund-policy'})">Cancellation, Return &amp; Exchange Policy</a></li>
                    <li><a href="/policies/terms-of-service" onclick="return navigateSPA(event, 'page', {pageSlug: 'terms-of-service'})">Terms of Services</a></li>
                </ul>
            </div>

            <!-- Col 5: Sign up and save -->
            <div class="footer-col">
                <h4>Sign up and save</h4>
                <p style="font-size:14px;line-height:1.5;">Subscribe to get special offers, free giveaways, and once-in-a-lifetime deals.</p>
                <form class="footer-newsletter-input" onsubmit="event.preventDefault(); showAppToast('✓ Subscribed to Aachho Jaipur VIP alerts!'); this.reset();">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit" style="background:none;border:none;font-size:18px;color:var(--colorTextBody);">✉</button>
                </form>
                <div class="social-links-row">
                    <a href="https://www.instagram.com/aachho/" target="_blank" rel="noopener" title="Instagram">IG</a>
                    <a href="https://www.facebook.com/aachho/" target="_blank" rel="noopener" title="Facebook">FB</a>
                    <a href="https://www.youtube.com/c/aachho" target="_blank" rel="noopener" title="YouTube">YT</a>
                    <a href="https://in.pinterest.com/aachhojaipur" target="_blank" rel="noopener" title="Pinterest">PT</a>
                    <a href="https://www.linkedin.com/company/aachho" target="_blank" rel="noopener" title="LinkedIn">IN</a>
                </div>
                <div style="margin-top:16px;font-size:12.5px;color:#666;">
                    <strong>{{ $settings['company_name'] ?? 'Aachho Jaipur Pvt. Ltd.' }}</strong><br>
                    {{ $settings['company_address'] ?? 'SP-711, RIICO Industrial Area, Sitapura, Jaipur, Rajasthan – 302022' }}<br>
                    Phone: {{ $settings['contact_phone'] ?? '+91 7971442893' }} · Email: {{ $settings['contact_email'] ?? 'support@aachho.com' }}
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            {{ $settings['copyright_text'] ?? '© 2026 Aachho Jaipur Pvt. Ltd. All Rights Reserved.' }}
        </div>
    </footer>

    <!-- Floating Round Coral Chat Button (Matches Mobile Screenshots) -->
    <button type="button" class="support-float-btn" onclick="navigateView('page', {pageSlug: 'contact-us'})" title="Chat with Support@Aachho">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="#ffffff">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-3 11H7v-2h10v2zm0-3H7V8h10v2z"/>
        </svg>
    </button>

    <!-- Fixed 5-Tab Mobile App Bottom Navigation Dock (HOME, CATEGORY, SALE, WISHLIST, ACCOUNT) -->
    <nav class="mobile-bottom-nav" aria-label="Mobile Bottom Navigation">
        <button type="button" class="mobile-bottom-nav-item active" data-mob-nav="home" onclick="navigateView('home')">
            <span style="width:23px;height:23px;border-radius:50%;background:#e48e8e;display:inline-flex;align-items:center;justify-content:center;">
                <img src="{{ $settings['favicon_url'] ?? '/images/favicon.png' }}" alt="Home" style="width:17px;height:17px;border-radius:50%;filter:brightness(1.15);">
            </span>
            <span>HOME</span>
        </button>

        <button type="button" class="mobile-bottom-nav-item" data-mob-nav="categories" onclick="navigateView('categories')">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                <rect x="14.5" y="2.5" width="6.5" height="6.5" rx="1" transform="rotate(45 17.75 5.75)"></rect>
                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                <rect x="14" y="14" width="7" height="7" rx="1"></rect>
            </svg>
            <span>CATEGORY</span>
        </button>

        <button type="button" class="mobile-bottom-nav-item" data-mob-nav="sale" onclick="navigateView('collection', {collectionSlug: 'sos-sale'})">
            <span class="mobile-sale-tag-icon">SALE</span>
            <span>SALE</span>
        </button>

        <button type="button" class="mobile-bottom-nav-item" data-mob-nav="wishlist" onclick="navigateView('collection', {collectionSlug: 'wishlist'})">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
            <span id="mobileWishlistBadge" class="mobile-nav-badge">0</span>
            <span>WISHLIST</span>
        </button>

        <button type="button" class="mobile-bottom-nav-item" data-mob-nav="account" onclick="navigateView('account')">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span id="mobileAccountDot" class="mobile-nav-badge" style="background:#1b873f;min-width:9px;height:9px;padding:0;top:7px;"></span>
            <span id="mobileAccountNavLabel">ACCOUNT</span>
        </button>
    </nav>

    <!-- Official Razorpay Checkout JS SDK (Automatically uses API Key set in Admin Dashboard) -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <!-- Storefront Data & Interactive Single-Page Application Engine -->
    <script>
        const AACHHO_DATA = {
            settings: @json($settings),
            categories: @json($categories),
            products: @json($products),
            coupons: @json($coupons),
            paymentMethods: @json($paymentMethods),
            deliveryMethods: @json($deliveryMethods),
            orders: @json($orders),
            currentUser: @json($currentUser ?? null),
            rtsIconUrl: @json($settings['rts_icon_url'] ?? 'https://cdn.shopify.com/s/files/1/2542/7564/files/readytoship-icon-1.png?v=1775803194')
        };

        let currentView = @json($initialView);
        let currentCollectionSlug = @json($initialCollectionSlug);
        let currentSearchQuery = @json($initialSearchQuery ?? '');
        let currentProductSlug = @json($initialProductSlug);
        let currentPdpCategorySlug = 'all';
        let currentSelectedSize = 'M';
        let currentPageSlug = @json($initialPageSlug);
        let activeSizeFilter = null;
        let appliedCoupon = 'PRE5';
        let activeAuthTab = 'otp';
        let viewHistoryStack = ['home'];

        // Customer Auth State (Synced between Laravel Session & localStorage for WebView persistence)
        let currentUser = AACHHO_DATA.currentUser || null;
        try {
            if (!currentUser) {
                const savedUser = localStorage.getItem('aachho_user');
                if (savedUser) currentUser = JSON.parse(savedUser);
            } else {
                localStorage.setItem('aachho_user', JSON.stringify(currentUser));
            }
        } catch (e) {
            currentUser = AACHHO_DATA.currentUser || null;
        }

        // Cart & Wishlist State persisted in localStorage
        let cart = [];
        let wishlist = [];
        try {
            cart = JSON.parse(localStorage.getItem('aachho_cart') || '[]');
            wishlist = JSON.parse(localStorage.getItem('aachho_wishlist') || '[]');
        } catch (e) {
            cart = [];
            wishlist = [];
        }

        let toastTimer = null;
        function showAppToast(message) {
            const banner = document.getElementById('appToastBanner');
            const msgEl = document.getElementById('appToastMessage');
            if (!banner || !msgEl) return;
            msgEl.textContent = message;
            banner.classList.add('active');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                banner.classList.remove('active');
            }, 2600);
        }

        function syncUserUI() {
            const onlineDot = document.getElementById('headerAccountOnlineDot');
            const mobDot = document.getElementById('mobileAccountDot');
            const mobLabel = document.getElementById('mobileAccountNavLabel');
            const menuLabel = document.getElementById('profileMenuUserLabel');
            const slideTitle = document.getElementById('slideDrawerAccountTitle');
            const slideSub = document.getElementById('slideDrawerAccountSub');
            const gokwikText = document.getElementById('gokwikTopLoginText');

            if (currentUser && currentUser.name) {
                const firstName = currentUser.name.split(' ')[0];
                if (onlineDot) onlineDot.style.display = 'inline-flex';
                if (mobDot) mobDot.style.display = 'inline-flex';
                if (mobLabel) mobLabel.textContent = firstName.toUpperCase().slice(0, 8);
                if (menuLabel) menuLabel.textContent = `Hi, ${firstName}`;
                if (slideTitle) slideTitle.textContent = `👑 ${currentUser.name}`;
                if (slideSub) slideSub.textContent = `${currentUser.phone || currentUser.email} · Royal Pass Active`;
                if (gokwikText) gokwikText.innerHTML = `✓ Logged in as <strong>${firstName}</strong> · Extra 5% Unlocked &gt;`;
            } else {
                if (onlineDot) onlineDot.style.display = 'none';
                if (mobDot) mobDot.style.display = 'none';
                if (mobLabel) mobLabel.textContent = 'ACCOUNT';
                if (menuLabel) menuLabel.textContent = 'My Account & Login';
                if (slideTitle) slideTitle.textContent = '👤 Login / My App Account';
                if (slideSub) slideSub.textContent = 'Tap to login & unlock Extra 5% Off';
                if (gokwikText) gokwikText.textContent = 'Login to unlock exclusive offers >';
            }
        }

        // Seed 1 default item in cart if user visits /cart or ?openCart=true with empty cart
        const openCartOnLoad = @json($openCartOnLoad);
        if (openCartOnLoad && cart.length === 0 && AACHHO_DATA.products.length > 0) {
            const maroon = AACHHO_DATA.products.find(p => p.slug === 'maroon-blush-embroidered-georgette-suit-set') || AACHHO_DATA.products[0];
            cart.push({
                product_id: maroon.id,
                slug: maroon.slug,
                title: maroon.title,
                price: maroon.price,
                compare_at_price: maroon.compare_at_price,
                image: maroon.primary_image,
                size: 'M',
                quantity: 1
            });
            saveCart();
        }

        function formatINR(num) {
            return '₹ ' + Number(num || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 });
        }

        function saveCart() {
            localStorage.setItem('aachho_cart', JSON.stringify(cart));
            renderCartUI();
        }

        function toggleWishlistItem(productId, event) {
            if (event) event.stopPropagation();
            const idx = wishlist.indexOf(productId);
            if (idx > -1) {
                wishlist.splice(idx, 1);
                showAppToast('Removed from your Wishlist');
            } else {
                wishlist.push(productId);
                showAppToast('♥ Saved to your Wishlist');
            }
            localStorage.setItem('aachho_wishlist', JSON.stringify(wishlist));
            updateWishlistBadge();
            renderHomepageCollections();
            if (currentView === 'collection') renderCollectionProducts();
            if (currentView === 'account') renderAccountHubView();
        }

        function updateWishlistBadge() {
            const badge = document.getElementById('wishlistBadge');
            const mobBadge = document.getElementById('mobileWishlistBadge');
            if (badge) {
                if (wishlist.length > 0) {
                    badge.style.display = 'inline-flex';
                    badge.textContent = wishlist.length;
                } else {
                    badge.style.display = 'none';
                }
            }
            if (mobBadge) {
                if (wishlist.length > 0) {
                    mobBadge.style.display = 'inline-flex';
                    mobBadge.textContent = wishlist.length;
                } else {
                    mobBadge.style.display = 'none';
                }
            }
        }

        // Build Clean Product Card HTML (Sizes are intentionally hidden on listing cards and shown only inside Product Detail Page)
        function buildProductCardHtml(product) {
            const isWished = wishlist.includes(product.id);
            const catSlug = product.category ? product.category.slug : 'all';
            const productUrl = `/collections/${catSlug}/products/${product.slug}`;

            const heartSvg = isWished
                ? `<svg width="21" height="21" viewBox="0 0 24 24" fill="#d97676" stroke="#d97676" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>`
                : `<svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>`;

            const badgeLabel = product.badge ? String(product.badge).trim().toUpperCase() : '';

            return `
                <article class="product-card">
                    <div class="product-card-media" onclick="navigateView('product', {productSlug: '${product.slug}', collectionSlug: '${catSlug}'})">
                        ${badgeLabel ? `<span class="card-badge-top-left">${badgeLabel}</span>` : ''}
                        <button type="button" class="card-wishlist-btn ${isWished ? 'active' : ''}" onclick="toggleWishlistItem(${product.id}, event)" title="Add to Wishlist">
                            ${heartSvg}
                        </button>
                        <img class="primary-img" src="${product.primary_image}" alt="${product.title}" loading="lazy">
                    </div>
                    <div class="product-card-info">
                        <a href="${productUrl}" class="product-card-title" onclick="return navigateSPA(event, 'product', {productSlug: '${product.slug}', collectionSlug: '${catSlug}'})">
                            ${product.title}
                        </a>
                        <div class="product-card-vendor">${product.vendor || (product.category ? product.category.name : 'Aachho')}</div>
                        <div class="product-card-price-row">
                            <span class="price-sale">${formatINR(product.price)}</span>
                            ${product.compare_at_price > product.price ? `<span class="price-compare">${formatINR(product.compare_at_price)}</span>` : ''}
                            ${product.discount_percent > 0 ? `<span class="price-discount-pill">${product.discount_percent}% off</span>` : ''}
                        </div>
                        ${product.is_ready_to_ship ? `
                            <div class="rts-card-badge">
                                <img src="${AACHHO_DATA.rtsIconUrl}" alt="READY TO SHIP">
                            </div>
                        ` : ''}
                        <button type="button" class="card-mobile-add-btn" onclick="event.stopPropagation(); navigateView('product', {productSlug: '${product.slug}', collectionSlug: '${catSlug}'})">
                            <span>View Product</span>
                        </button>
                    </div>
                </article>
            `;
        }

        function normalizeSearchText(str) {
            return String(str || '')
                .toLowerCase()
                .replace(/['’`]/g, '')
                .replace(/[^a-z0-9\s-]/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function getSearchTokenVariants(token) {
            const t = normalizeSearchText(token);
            if (!t) return [];
            const variants = new Set([t]);
            const aliasMap = {
                boy: ['boys', 'boy'],
                boys: ['boys', 'boy'],
                women: ['womens', 'women', 'woman'],
                womens: ['womens', 'women', 'woman'],
                woman: ['womens', 'women', 'woman'],
                ladies: ['womens', 'women'],
                lady: ['womens', 'women'],
                girl: ['girls', 'girl'],
                girls: ['girls', 'girl'],
                kid: ['kids', 'kid', 'child', 'children'],
                kids: ['kids', 'kid', 'child', 'children'],
                child: ['kids', 'kid'],
                children: ['kids', 'kid'],
                sari: ['saree', 'sarees', 'sari'],
                saree: ['saree', 'sarees', 'sari'],
                sarees: ['saree', 'sarees', 'sari'],
                pant: ['pant', 'pants', 'jeans', 'chino', 'jogger', 'trouser'],
                pants: ['pant', 'pants', 'jeans', 'chino', 'jogger', 'trouser'],
                tshirt: ['t-shirt', 'tshirt', 'tee', 'shirt'],
                tshirts: ['t-shirt', 'tshirt', 'tee', 'shirt'],
                blouse: ['blouse', 'blouses'],
                blouses: ['blouse', 'blouses'],
                shirt: ['shirt', 'shirts'],
                shirts: ['shirt', 'shirts'],
                jacket: ['jacket', 'jackets', 'coat', 'overcoat'],
                jackets: ['jacket', 'jackets', 'coat', 'overcoat'],
                frock: ['frock', 'frocks', 'dress', 'dresses'],
                frocks: ['frock', 'frocks', 'dress', 'dresses'],
                dress: ['dress', 'dresses', 'frock'],
                dresses: ['dress', 'dresses', 'frock'],
                sweater: ['sweater', 'sweaters', 'cardigan', 'knit'],
                sweaters: ['sweater', 'sweaters', 'cardigan', 'knit'],
                hoodie: ['hoodie', 'hoodies', 'sweatshirt'],
                hoodies: ['hoodie', 'hoodies', 'sweatshirt'],
            };
            if (aliasMap[t]) {
                aliasMap[t].forEach(v => variants.add(v));
            }
            if (t.endsWith('es') && t.length > 3) variants.add(t.slice(0, -2));
            if (t.endsWith('s') && t.length > 2) variants.add(t.slice(0, -1));
            else if (t.length > 2) variants.add(t + 's');
            return Array.from(variants);
        }

        function findCategoryBySearchQuery(rawQuery) {
            const q = normalizeSearchText(rawQuery);
            if (!q) return null;

            const queryVariants = new Set([q, ...getSearchTokenVariants(q)]);

            // 1. Exact category name/slug/alias match
            for (const cat of AACHHO_DATA.categories) {
                const catName = normalizeSearchText(cat.name);
                const catSlug = normalizeSearchText(cat.slug);
                const catVariants = new Set([
                    catName,
                    catSlug,
                    ...getSearchTokenVariants(catName),
                    ...getSearchTokenVariants(catSlug),
                ]);
                for (const qv of queryVariants) {
                    if (catVariants.has(qv)) {
                        return cat;
                    }
                }
            }

            // 2. Partial match when query is a single word matching category prefix (e.g. "wom", "gir")
            if (!q.includes(' ') && q.length >= 3) {
                const prefixMatch = AACHHO_DATA.categories.find(cat =>
                    normalizeSearchText(cat.name).startsWith(q) || normalizeSearchText(cat.slug).startsWith(q)
                );
                if (prefixMatch) {
                    return prefixMatch;
                }
            }

            return null;
        }

        function performUnifiedSearch(rawQuery) {
            const trimmed = String(rawQuery || '').trim();
            const qNorm = normalizeSearchText(trimmed);
            if (!qNorm) {
                return { query: trimmed, matchedCategory: null, products: [] };
            }

            const matchedCategory = findCategoryBySearchQuery(trimmed);
            if (matchedCategory) {
                const catProducts = filterProductsByCollectionSlug(matchedCategory.slug);
                return {
                    query: trimmed,
                    matchedCategory: matchedCategory,
                    products: catProducts,
                };
            }

            const tokens = qNorm.split(' ').filter(Boolean);
            const scored = [];

            for (const p of AACHHO_DATA.products) {
                const titleNorm = normalizeSearchText(p.title);
                const catNameNorm = normalizeSearchText(p.category ? p.category.name : '');
                const catSlugNorm = normalizeSearchText(p.category ? p.category.slug : '');
                const searchable = [
                    titleNorm,
                    catNameNorm,
                    catSlugNorm,
                    normalizeSearchText(p.pattern),
                    normalizeSearchText(p.fabric),
                    normalizeSearchText(p.color),
                    normalizeSearchText(p.occasion),
                    normalizeSearchText(p.technique),
                    normalizeSearchText(p.vendor),
                    normalizeSearchText(p.sku),
                    normalizeSearchText(p.badge),
                ].join(' ');

                const allTokensMatch = tokens.every(tok => {
                    const variants = getSearchTokenVariants(tok);
                    return variants.some(v => searchable.includes(v));
                });

                if (!allTokensMatch) continue;

                let score = 10;
                if (titleNorm === qNorm) score += 100;
                else if (titleNorm.startsWith(qNorm)) score += 60;
                else if (titleNorm.includes(qNorm)) score += 40;
                if (tokens.every(tok => getSearchTokenVariants(tok).some(v => titleNorm.includes(v)))) {
                    score += 30;
                }
                if (tokens.some(tok => getSearchTokenVariants(tok).some(v => catNameNorm.includes(v) || catSlugNorm.includes(v)))) {
                    score += 15;
                }

                scored.push({ product: p, score });
            }

            scored.sort((a, b) => b.score - a.score || a.product.id - b.product.id);

            return {
                query: trimmed,
                matchedCategory: null,
                products: scored.map(s => s.product),
            };
        }

        function filterProductsByCollectionSlug(slug) {
            if (!slug || slug === 'all') {
                return AACHHO_DATA.products;
            }
            if (slug === 'search') {
                return performUnifiedSearch(currentSearchQuery).products;
            }
            if (slug === 'wishlist') {
                return AACHHO_DATA.products.filter(p => wishlist.includes(p.id));
            }

            // 1. Collect all products directly assigned to this category or its child sub-categories
            const cat = AACHHO_DATA.categories.find(c => c.slug === slug);
            let directMatches = [];
            if (cat) {
                const childIds = AACHHO_DATA.categories
                    .filter(c => Number(c.parent_id) === Number(cat.id))
                    .map(c => Number(c.id));
                const validIds = [Number(cat.id), ...childIds];
                directMatches = AACHHO_DATA.products.filter(p =>
                    validIds.includes(Number(p.category_id)) ||
                    (p.category && validIds.includes(Number(p.category.id)))
                );
                return directMatches;
            }

            directMatches = AACHHO_DATA.products.filter(p => p.category && p.category.slug === slug);
            if (directMatches.length > 0) {
                return directMatches;
            }

            if (slug === 'sos-sale') {
                return AACHHO_DATA.products.filter(p => p.is_on_sale || p.discount_percent > 0);
            }
            if (slug === 'new-arrivals') {
                return AACHHO_DATA.products.filter(p => p.is_new_arrival);
            }
            if (slug === 'ready-to-ship') {
                return AACHHO_DATA.products.filter(p => p.is_ready_to_ship);
            }
            if (slug === 'bestseller-100-days') {
                return AACHHO_DATA.products.filter(p => p.is_bestseller);
            }

            return [];
        }

        const FALLBACK_CATEGORY_IMAGE = 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';

        const BROKEN_CATEGORY_IMAGE_PATTERNS = [
            '1_828f9863-0650-4051-b9e4-3701083d8276',
            '1_14231f47-c203-4902-a910-633245050257',
            '1_05593932-1197-4120-90b7-4e97c1e6e873'
        ];

        function resolveCategoryImage(cat) {
            if (!cat) return FALLBACK_CATEGORY_IMAGE;
            const rawImg = (cat.image_url || '').trim();
            const isBrokenUrl = !rawImg || BROKEN_CATEGORY_IMAGE_PATTERNS.some(pat => rawImg.includes(pat));
            if (!isBrokenUrl) {
                return rawImg;
            }
            const matchedProd = AACHHO_DATA.products.find(p => Number(p.category_id) === Number(cat.id));
            if (matchedProd && matchedProd.primary_image) {
                return matchedProd.primary_image;
            }
            return FALLBACK_CATEGORY_IMAGE;
        }

        function getAllCircleCategories() {
            const allCats = Array.isArray(AACHHO_DATA.categories) ? [...AACHHO_DATA.categories] : [];
            allCats.sort((a, b) => {
                const orderA = Number(a.sort_order ?? 999);
                const orderB = Number(b.sort_order ?? 999);
                if (orderA !== orderB) {
                    return orderA - orderB;
                }
                return Number(a.id || 0) - Number(b.id || 0);
            });

            return allCats.map(cat => ({
                id: cat.id,
                name: cat.name,
                slug: cat.slug,
                img: resolveCategoryImage(cat),
                badge: cat.badge_text || null
            }));
        }

        function scrollCategoryCircles(direction) {
            const track = document.getElementById('homepageCategoryCirclesTrack');
            if (!track) return;
            track.scrollBy({ left: direction * 360, behavior: 'smooth' });
        }

        // Full-Width Auto-Sliding & Touch-Scrollable Hero Banner Carousel Logic
        let currentHeroSlideIndex = 0;
        let heroSliderAutoTimer = null;
        let heroSliderIsPaused = false;

        function updateHeroBannerDots(activeIdx) {
            currentHeroSlideIndex = activeIdx;
            document.querySelectorAll('#heroBannerSliderDots .hero-slider-dot').forEach((dot, idx) => {
                dot.classList.toggle('active', idx === activeIdx);
            });
        }

        function goToHeroBannerSlide(targetIndex) {
            const track = document.getElementById('heroBannerSliderTrack');
            if (!track) return;
            const slides = track.querySelectorAll('.hero-banner-slide');
            const total = slides.length;
            if (!total) return;

            const normalizedIndex = ((targetIndex % total) + total) % total;
            const slideWidth = track.clientWidth || slides[0].offsetWidth || 1;
            track.scrollTo({
                left: normalizedIndex * slideWidth,
                behavior: 'smooth'
            });
            updateHeroBannerDots(normalizedIndex);
        }

        function stepHeroBannerSlide(delta) {
            const track = document.getElementById('heroBannerSliderTrack');
            if (!track) return;
            const slides = track.querySelectorAll('.hero-banner-slide');
            if (!slides.length) return;
            goToHeroBannerSlide(currentHeroSlideIndex + delta);
            restartHeroBannerAutoTimer();
        }

        function pauseHeroBannerAutoSlide(paused) {
            heroSliderIsPaused = Boolean(paused);
        }

        function restartHeroBannerAutoTimer() {
            if (heroSliderAutoTimer) {
                clearInterval(heroSliderAutoTimer);
            }
            // Slow, smooth automatic sliding every 4.8 seconds
            heroSliderAutoTimer = setInterval(() => {
                if (heroSliderIsPaused || currentView !== 'home') return;
                const track = document.getElementById('heroBannerSliderTrack');
                if (!track) return;
                const slides = track.querySelectorAll('.hero-banner-slide');
                if (slides.length <= 1) return;
                goToHeroBannerSlide(currentHeroSlideIndex + 1);
            }, 4800);
        }

        function initHeroBannerCarousel() {
            const track = document.getElementById('heroBannerSliderTrack');
            if (!track) return;

            // Sync active indicator dot when user scrolls/swipes sideways by hand on mobile
            let scrollDebounce = null;
            track.addEventListener('scroll', () => {
                if (scrollDebounce) clearTimeout(scrollDebounce);
                scrollDebounce = setTimeout(() => {
                    const slideWidth = track.clientWidth || 1;
                    const newIdx = Math.round(track.scrollLeft / slideWidth);
                    const slides = track.querySelectorAll('.hero-banner-slide');
                    if (newIdx >= 0 && newIdx < slides.length && newIdx !== currentHeroSlideIndex) {
                        updateHeroBannerDots(newIdx);
                    }
                }, 60);
            }, { passive: true });

            restartHeroBannerAutoTimer();
        }

        function renderHomepageCategoryCircles() {
            const track = document.getElementById('homepageCategoryCirclesTrack');
            if (!track) return;
            const circles = getAllCircleCategories();
            track.innerHTML = circles.map(c => `
                <a
                    href="/collections/${c.slug}"
                    class="hero-cat-circle-item ${currentView === 'collection' && c.slug === currentCollectionSlug ? 'active' : ''}"
                    data-circle-slug="${c.slug}"
                    onclick="return navigateSPA(event, 'collection', {collectionSlug: '${c.slug}'})"
                >
                    <span class="hero-cat-circle-ring">
                        <img src="${c.img}" alt="${c.name}" loading="lazy" onerror="this.onerror=null;this.src='${FALLBACK_CATEGORY_IMAGE}';">
                        ${c.badge ? `<span class="hero-cat-badge">${c.badge}</span>` : ''}
                    </span>
                    <span class="hero-cat-circle-name">${c.name}</span>
                </a>
            `).join('');
        }

        function renderHomepageCollections() {
            renderHomepageCategoryCircles();
            document.querySelectorAll('.js-homepage-collection-grid').forEach(grid => {
                const slug = grid.getAttribute('data-collection-slug');
                const limit = parseInt(grid.getAttribute('data-limit') || '4', 10);
                const items = filterProductsByCollectionSlug(slug).slice(0, limit);
                grid.innerHTML = items.map(buildProductCardHtml).join('');
            });

            // Video Reels
            const reelsBox = document.getElementById('videoReelsContainer');
            if (reelsBox) {
                const reelProducts = AACHHO_DATA.products.slice(0, 5);
                reelsBox.innerHTML = reelProducts.map(p => `
                    <div class="video-reel-card" onclick="navigateView('product', {productSlug: '${p.slug}'})">
                        <img src="${p.primary_image}" alt="${p.title}" loading="lazy">
                        <div class="video-reel-overlay">
                            <span style="font-size:11px;background:#d97676;color:#fff;padding:2px 7px;border-radius:10px;width:fit-content;margin-bottom:6px;">▶ Watch &amp; Shop</span>
                            <div style="font-size:13px;font-weight:500;line-height:1.25;margin-bottom:4px;">${p.title}</div>
                            <div style="font-size:14px;font-weight:600;">${formatINR(p.price)}</div>
                            <button type="button" onclick="event.stopPropagation(); navigateView('product', {productSlug: '${p.slug}'})" style="margin-top:8px;width:100%;padding:7px;background:#fff;color:#1a1a1a;border:none;border-radius:3px;font-size:11.5px;font-weight:600;text-transform:uppercase;">
                                View Product &amp; Sizes
                            </button>
                        </div>
                    </div>
                `).join('');
            }
        }

        function renderCollectionView(slug, searchQuery = null) {
            currentCollectionSlug = slug || 'all';
            if (currentCollectionSlug === 'search') {
                if (searchQuery !== null) {
                    currentSearchQuery = String(searchQuery).trim();
                }
            } else {
                currentSearchQuery = '';
            }

            const cat = AACHHO_DATA.categories.find(c => c.slug === currentCollectionSlug);
            let title = 'All Products';
            let description = `Showing all available products. Fast dispatch and 100% quality guaranteed.`;

            if (currentCollectionSlug === 'search') {
                title = currentSearchQuery ? `Search: "${currentSearchQuery}"` : 'Search Products';
                description = currentSearchQuery
                    ? `Showing available products matching "${currentSearchQuery}" across all categories.`
                    : 'Search any category (All, Boys, Women\'s, Girls, Kids) or product name.';
            } else if (currentCollectionSlug === 'wishlist') {
                title = 'My Wishlist';
                description = 'Your saved favourite products.';
            } else if (cat) {
                title = cat.name;
                description = cat.description || `Showing all products in ${cat.name}. Fast dispatch and 100% quality guaranteed.`;
            } else {
                title = currentCollectionSlug.replace(/-/g, ' ');
                description = `Showing all products in ${title}. Fast dispatch and 100% quality guaranteed.`;
            }

            document.getElementById('colBreadcrumbName').textContent = title;
            document.getElementById('colTitleH1').textContent = title;
            document.getElementById('colDescriptionText').textContent = description;

            // Reset restrictive filters on category switch so ALL products of the clicked category show up immediately
            activeSizeFilter = null;
            document.querySelectorAll('#filterSizeButtons button').forEach(b => b.style.borderColor = 'var(--colorBorder)');
            const rts = document.getElementById('filterRtsOnly');
            if (rts) rts.checked = false;
            const btn = document.getElementById('mobileRtsQuickToggleBtn');
            if (btn) {
                btn.style.background = '#ffffff';
                btn.style.color = 'var(--colorTextBody)';
                btn.style.borderColor = 'var(--colorBorder)';
            }
            const highestCatalogPrice = Math.max(75000, ...AACHHO_DATA.products.map(p => Number(p.price) || 0));
            const price = document.getElementById('filterMaxPrice');
            if (price) {
                price.max = String(highestCatalogPrice);
                price.value = String(highestCatalogPrice);
                const lbl = document.getElementById('filterPriceLabel');
                if (lbl) lbl.textContent = 'Up to ₹' + Number(highestCatalogPrice).toLocaleString('en-IN');
            }
            const allFab = document.querySelector('input[name="fabric_filter"][value=""]');
            if (allFab) allFab.checked = true;

            // Dynamic One-Row Scrollable Circular Categories Strip (with active highlight)
            const circles = getAllCircleCategories();
            const stripEl = document.getElementById('subcatCirclesStrip');
            if (stripEl) {
                stripEl.innerHTML = circles.map(c => `
                    <a
                        href="/collections/${c.slug}"
                        class="hero-cat-circle-item ${c.slug === currentCollectionSlug ? 'active' : ''}"
                        data-circle-slug="${c.slug}"
                        onclick="return navigateSPA(event, 'collection', {collectionSlug: '${c.slug}'})"
                    >
                        <span class="hero-cat-circle-ring">
                            <img src="${c.img}" alt="${c.name}" loading="lazy">
                            ${c.badge ? `<span class="hero-cat-badge">${c.badge}</span>` : ''}
                        </span>
                        <span class="hero-cat-circle-name">${c.name}</span>
                    </a>
                `).join('');

                const activeEl = stripEl.querySelector('.hero-cat-circle-item.active');
                if (activeEl && typeof activeEl.scrollIntoView === 'function') {
                    activeEl.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                }
            }

            renderCollectionProducts();
        }

        function toggleSizeFilter(size, btn) {
            if (activeSizeFilter === size) {
                activeSizeFilter = null;
                document.querySelectorAll('#filterSizeButtons button').forEach(b => b.style.borderColor = 'var(--colorBorder)');
            } else {
                activeSizeFilter = size;
                document.querySelectorAll('#filterSizeButtons button').forEach(b => b.style.borderColor = 'var(--colorBorder)');
                btn.style.borderColor = '#d97676';
            }
            renderCollectionProducts();
        }

        function toggleMobileFilterDrawer(open) {
            document.getElementById('mobileFilterBackdrop')?.classList.toggle('active', open);
            document.getElementById('collectionFilterSidebar')?.classList.toggle('mobile-open', open);
        }

        function toggleMobileRtsQuickFilter() {
            const chk = document.getElementById('filterRtsOnly');
            const btn = document.getElementById('mobileRtsQuickToggleBtn');
            if (!chk) return;
            chk.checked = !chk.checked;
            if (btn) {
                btn.style.background = chk.checked ? 'var(--colorBtnPrimary)' : '#ffffff';
                btn.style.color = chk.checked ? '#ffffff' : 'var(--colorTextBody)';
                btn.style.borderColor = chk.checked ? 'var(--colorBtnPrimary)' : 'var(--colorBorder)';
            }
            renderCollectionProducts();
            showAppToast(chk.checked ? '⚡ Filtering 24-Hour Ready to Ship styles' : 'Showing all handcrafted styles');
        }

        function resetCollectionFilters() {
            activeSizeFilter = null;
            document.querySelectorAll('#filterSizeButtons button').forEach(b => b.style.borderColor = 'var(--colorBorder)');
            const rts = document.getElementById('filterRtsOnly');
            if (rts) rts.checked = false;
            const btn = document.getElementById('mobileRtsQuickToggleBtn');
            if (btn) {
                btn.style.background = '#ffffff';
                btn.style.color = 'var(--colorTextBody)';
                btn.style.borderColor = 'var(--colorBorder)';
            }
            const highestCatalogPrice = Math.max(15000, ...AACHHO_DATA.products.map(p => Number(p.price) || 0));
            const price = document.getElementById('filterMaxPrice');
            if (price) {
                price.max = String(highestCatalogPrice);
                price.value = String(highestCatalogPrice);
                const lbl = document.getElementById('filterPriceLabel');
                if (lbl) lbl.textContent = 'Up to ₹' + Number(highestCatalogPrice).toLocaleString('en-IN');
            }
            const allFab = document.querySelector('input[name="fabric_filter"][value=""]');
            if (allFab) allFab.checked = true;
            renderCollectionProducts();
            showAppToast('Filters reset');
        }

        function renderCollectionProducts() {
            let list = [...filterProductsByCollectionSlug(currentCollectionSlug)];
            const rtsOnly = document.getElementById('filterRtsOnly')?.checked;
            const maxPrice = parseFloat(document.getElementById('filterMaxPrice')?.value || '75000');
            const selectedFabric = document.querySelector('input[name="fabric_filter"]:checked')?.value || '';
            const sortBy = document.getElementById('colSortSelect')?.value || 'featured';

            if (rtsOnly) list = list.filter(p => p.is_ready_to_ship);
            list = list.filter(p => p.price <= maxPrice);
            if (selectedFabric) {
                list = list.filter(p => (p.fabric || '').toLowerCase().includes(selectedFabric.toLowerCase()));
            }
            if (activeSizeFilter) {
                list = list.filter(p => Array.isArray(p.sizes) && p.sizes.includes(activeSizeFilter));
            }

            if (sortBy === 'price_asc') list.sort((a, b) => a.price - b.price);
            else if (sortBy === 'price_desc') list.sort((a, b) => b.price - a.price);
            else if (sortBy === 'az') list.sort((a, b) => a.title.localeCompare(b.title));
            else if (sortBy === 'za') list.sort((a, b) => b.title.localeCompare(a.title));
            else if (sortBy === 'discount_desc') list.sort((a, b) => b.discount_percent - a.discount_percent);

            document.getElementById('colProductsCount').textContent = `Showing all ${list.length} product(s)`;
            const badgeCountEl = document.getElementById('colHeaderBadgeCount');
            if (badgeCountEl) {
                badgeCountEl.textContent = `${list.length} Product${list.length === 1 ? '' : 's'} Available`;
            }
            document.getElementById('collectionProductGrid').innerHTML = list.length
                ? list.map(buildProductCardHtml).join('')
                : (currentCollectionSlug === 'search'
                    ? `<div style="grid-column:span 4;text-align:center;padding:48px 16px;color:#777;background:#faf8f5;border:1px dashed var(--colorBorder);border-radius:10px;">
                        <div style="font-size:16px;font-weight:500;color:var(--colorTextBody);margin-bottom:6px;">No products found for "${escapeHtml(currentSearchQuery)}"</div>
                        <div style="font-size:13.5px;margin-bottom:14px;">Try searching for Boys, Women's, Girls, Kids, Saree, Blouse, Shirt, Pant, Jacket, or Frock.</div>
                        <button type="button" onclick="navigateView('collection', {collectionSlug: 'all'})" class="btn-aachho-primary" style="padding:9px 18px;font-size:12.5px;">Browse All Products</button>
                    </div>`
                    : `<div style="grid-column:span 4;text-align:center;padding:48px 16px;color:#777;background:#faf8f5;border:1px dashed var(--colorBorder);border-radius:10px;">
                        <div style="font-size:16px;font-weight:500;color:var(--colorTextBody);margin-bottom:6px;">No products uploaded in this category yet</div>
                        <div style="font-size:13.5px;margin-bottom:14px;">Add products to this category from the Admin Dashboard to display them here immediately.</div>
                        <a href="{{ route('admin.dashboard', ['tab' => 'products']) }}" class="btn-aachho-primary" style="padding:9px 18px;font-size:12.5px;">➕ Upload Products in Admin</a>
                    </div>`);
        }

        function renderProductDetailView(slug) {
            const product = AACHHO_DATA.products.find(p => p.slug === slug) || AACHHO_DATA.products[0];
            if (!product) return;
            currentProductSlug = product.slug;
            currentPdpCategorySlug = product.category ? product.category.slug : 'all';

            document.getElementById('pdpBreadcrumbCat').textContent = product.category ? product.category.name : 'All';
            document.getElementById('pdpBreadcrumbTitle').textContent = product.title;
            document.getElementById('pdpVendorLink').textContent = product.vendor || 'Aachho';
            document.getElementById('pdpTitleH1').textContent = product.title;
            document.getElementById('pdpRatingText').textContent = `${product.rating || 4.77} / 5 · ${product.reviews_count || 92} reviews`;
            document.getElementById('pdpSalePrice').textContent = formatINR(product.price);
            document.getElementById('pdpComparePrice').textContent = product.compare_at_price > product.price ? formatINR(product.compare_at_price) : '';
            document.getElementById('pdpDiscountBadge').textContent = `${product.discount_percent || 60}% off`;

            const gallery = Array.isArray(product.gallery_images) && product.gallery_images.length
                ? product.gallery_images
                : [product.primary_image];
            document.getElementById('pdpMainImage').src = gallery[0];
            document.getElementById('pdpThumbsRail').innerHTML = gallery.map((imgUrl, i) => `
                <img src="${imgUrl}" class="pdp-thumb ${i === 0 ? 'active' : ''}" alt="Thumbnail ${i+1}" onclick="selectPdpGalleryImage('${imgUrl}', this)">
            `).join('');

            const sizes = Array.isArray(product.sizes) && product.sizes.length ? product.sizes : ['XS','S','M','L','XL','2XL'];
            const rtsSizes = Array.isArray(product.rts_sizes) ? product.rts_sizes : [];
            currentSelectedSize = sizes.includes('M') ? 'M' : sizes[0];
            document.getElementById('pdpSelectedSizeLabel').textContent = currentSelectedSize;

            document.getElementById('pdpSizePills').innerHTML = sizes.map(sz => {
                const isRts = rtsSizes.includes(sz);
                return `
                    <button type="button" class="pdp-size-pill ${sz === currentSelectedSize ? 'active' : ''}" onclick="selectPdpSize('${sz}', this)">
                        <span>${sz}</span>
                        ${isRts ? '<span style="color:#e6a100;font-size:12px;">⚡</span>' : ''}
                    </button>
                `;
            }).join('');

            // Color swatches (sibling products from same category first)
            const sameCatSiblings = AACHHO_DATA.products.filter(p => p.id !== product.id && Number(p.category_id) === Number(product.category_id));
            const siblings = (sameCatSiblings.length ? sameCatSiblings : AACHHO_DATA.products.filter(p => p.id !== product.id)).slice(0, 6);
            document.getElementById('pdpColorSwatches').innerHTML = siblings.map(s => `
                <img src="${s.primary_image}" title="${s.title} (${s.color || ''})" onclick="navigateView('product', {productSlug: '${s.slug}'})" style="width:52px;height:66px;object-fit:cover;border-radius:3px;cursor:pointer;border:1px solid var(--colorBorder);">
            `).join('');

            // 2-Column Specifications
            const specs = product.specifications || {
                Fabric: product.fabric || 'Georgette',
                Neckline: product.neckline || 'Round Neckline',
                Sleeve: product.sleeve || 'Churidaar Sleeve',
                Pattern: product.pattern || 'Umbrella',
                Color: product.color || 'Maroon',
                Occasion: product.occasion || 'Wedding',
                Technique: product.technique || 'Embroidered',
                Discount: (product.discount_percent || 75) + '% Off'
            };
            document.getElementById('pdpSpecsGrid').innerHTML = Object.entries(specs).map(([k, v]) => `
                <div class="pdp-spec-item">
                    <div class="pdp-spec-label">${k}</div>
                    <div class="pdp-spec-val">${v}</div>
                </div>
            `).join('');

            document.getElementById('pdpDescriptionHtml').innerHTML = product.description || '';
            document.getElementById('pdpShippingHtml').innerHTML = product.shipping_info || '';

            // Reviews
            const reviews = Array.isArray(product.reviews) ? product.reviews : [];
            document.getElementById('pdpReviewsList').innerHTML = reviews.map(r => `
                <div style="background:#fafafa;border:1px solid var(--colorBorder);border-radius:4px;padding:16px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="color:#f5a623;letter-spacing:2px;">${'★'.repeat(r.rating || 5)}</span>
                        <span style="font-size:12px;color:#1b873f;font-weight:500;">✓ Verified Buyer · Size ${r.size_purchased || 'M'}</span>
                    </div>
                    <strong style="font-size:15px;display:block;margin-bottom:4px;">${r.title || 'Beautiful Handcrafted Fit'}</strong>
                    <p style="font-size:13.5px;color:#555;margin-bottom:8px;">${r.comment}</p>
                    <div style="font-size:12px;color:#888;">${r.customer_name} ${r.city ? '· ' + r.city : ''}</div>
                </div>
            `).join('');

            // Related products (same category first)
            const relatedSameCat = AACHHO_DATA.products.filter(p => p.id !== product.id && Number(p.category_id) === Number(product.category_id));
            const related = (relatedSameCat.length >= 4 ? relatedSameCat : AACHHO_DATA.products.filter(p => p.id !== product.id)).slice(0, 4);
            document.getElementById('pdpRelatedGrid').innerHTML = related.map(buildProductCardHtml).join('');
        }

        function selectPdpGalleryImage(url, thumbEl) {
            document.getElementById('pdpMainImage').src = url;
            document.querySelectorAll('#pdpThumbsRail .pdp-thumb').forEach(t => t.classList.remove('active'));
            if (thumbEl) thumbEl.classList.add('active');
        }

        function selectPdpSize(size, btnEl) {
            currentSelectedSize = size;
            document.getElementById('pdpSelectedSizeLabel').textContent = size;
            const mobSizeEl = document.getElementById('mobilePdpStickySize');
            if (mobSizeEl) mobSizeEl.textContent = size;
            document.querySelectorAll('#pdpSizePills .pdp-size-pill').forEach(b => b.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');
        }

        function togglePdpWishlist() {
            const product = AACHHO_DATA.products.find(p => p.slug === currentProductSlug);
            if (product) toggleWishlistItem(product.id);
        }

        function quickAddToCart(productId, size) {
            const product = AACHHO_DATA.products.find(p => p.id === productId);
            if (!product) return;
            const existing = cart.find(item => item.product_id === product.id && item.size === size);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({
                    product_id: product.id,
                    slug: product.slug,
                    title: product.title,
                    price: product.price,
                    compare_at_price: product.compare_at_price,
                    image: product.primary_image,
                    size: size || 'M',
                    quantity: 1
                });
            }
            saveCart();
            showAppToast(`✓ Added ${product.title.slice(0, 26)}... (${size || 'M'}) to Bag`);
            toggleCartDrawer(true);
        }

        function addCurrentPdpToCart() {
            const product = AACHHO_DATA.products.find(p => p.slug === currentProductSlug);
            if (!product) return;
            const mobSizeEl = document.getElementById('mobilePdpStickySize');
            if (mobSizeEl) mobSizeEl.textContent = currentSelectedSize;
            quickAddToCart(product.id, currentSelectedSize);
        }

        function buyNowCurrentPdp() {
            const product = AACHHO_DATA.products.find(p => p.slug === currentProductSlug);
            if (!product) return;
            const existing = cart.find(item => item.product_id === product.id && item.size === currentSelectedSize);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({
                    product_id: product.id,
                    slug: product.slug,
                    title: product.title,
                    price: product.price,
                    compare_at_price: product.compare_at_price,
                    image: product.primary_image,
                    size: currentSelectedSize || 'M',
                    quantity: 1
                });
            }
            saveCart();
            showAppToast('⚡ Proceeding to Express Checkout');
            navigateView('checkout');
        }

        function updateCartQty(index, delta) {
            if (!cart[index]) return;
            cart[index].quantity += delta;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            saveCart();
            if (currentView === 'checkout') renderCheckoutView();
        }

        function removeCartItem(index) {
            cart.splice(index, 1);
            saveCart();
            if (currentView === 'checkout') renderCheckoutView();
        }

        function renderCartUI() {
            const totalQty = cart.reduce((sum, i) => sum + i.quantity, 0);
            const subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
            const pre5Save = Math.round(subtotal * 0.05);

            const dot = document.getElementById('cartCountDot');
            if (dot) dot.textContent = totalQty;

            const listEl = document.getElementById('cartDrawerItemsList');
            if (listEl) {
                if (cart.length === 0) {
                    listEl.innerHTML = `<div style="text-align:center;padding:36px 12px;color:#777;">Your Aachho bag is empty. Explore our Ready-to-Ship festive collection!</div>`;
                } else {
                    listEl.innerHTML = cart.map((item, idx) => `
                        <div class="gokwik-item">
                            <img src="${item.image}" alt="${item.title}">
                            <div>
                                <div style="font-size:13.5px;font-weight:500;line-height:1.3;">${item.title}</div>
                                <div style="font-size:12px;color:#777;margin-top:3px;">Size: <strong>${item.size}</strong> · <span style="color:#b85d19;">⚡ RTS</span></div>
                                <div style="font-size:14px;font-weight:600;margin-top:4px;">${formatINR(item.price * item.quantity)}</div>
                                <div class="qty-stepper">
                                    <button type="button" onclick="updateCartQty(${idx}, -1)">-</button>
                                    <span>${item.quantity}</span>
                                    <button type="button" onclick="updateCartQty(${idx}, 1)">+</button>
                                </div>
                            </div>
                            <button type="button" onclick="removeCartItem(${idx})" style="background:none;border:none;color:#999;font-size:16px;align-self:start;" title="Remove">🗑</button>
                        </div>
                    `).join('');
                }
            }

            const subEl = document.getElementById('cartDrawerSubtotal');
            if (subEl) subEl.textContent = formatINR(subtotal);

            const pre5El = document.getElementById('cartPre5SavingsText');
            if (pre5El) pre5El.textContent = `You save ₹${pre5Save.toLocaleString('en-IN')} on Prepaid orders`;

            const badgeEl = document.getElementById('cartPrepaidBadgeText');
            if (badgeEl) badgeEl.textContent = `Save up to ₹${pre5Save.toLocaleString('en-IN')} on Prepaid`;

            // Upsell items (Footwear, Bags, Jewellery)
            const upsellEl = document.getElementById('cartUpsellList');
            if (upsellEl) {
                const upsells = AACHHO_DATA.products.slice(26, 30);
                upsellEl.innerHTML = upsells.map(u => `
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px;border:1px solid var(--colorBorder);border-radius:4px;">
                        <img src="${u.primary_image}" alt="${u.title}" style="width:44px;height:54px;object-fit:cover;border-radius:2px;">
                        <div style="flex:1;">
                            <div style="font-size:12.5px;font-weight:500;line-height:1.2;">${u.title}</div>
                            <div style="font-size:12.5px;font-weight:600;color:var(--colorBtnPrimary);">${formatINR(u.price)}</div>
                        </div>
                        <button type="button" onclick="quickAddToCart(${u.id}, '${(u.sizes && u.sizes[0]) || 'Onesize'}')" style="background:#1a1a1a;color:#fff;border:none;padding:6px 10px;border-radius:3px;font-size:11.5px;">+ Add</button>
                    </div>
                `).join('');
            }
        }

        function applyCouponCode(code) {
            appliedCoupon = (code || 'PRE5').toUpperCase().trim();
            const inp = document.getElementById('chkCouponInput');
            if (inp) inp.value = appliedCoupon;
            recalculateCheckoutTotals();
            showAppToast(`🎟 Coupon ${appliedCoupon} applied!`);
        }

        function renderCheckoutView() {
            if (currentUser) {
                const nameEl = document.getElementById('chkName');
                const phoneEl = document.getElementById('chkPhone');
                const emailEl = document.getElementById('chkEmail');
                const addrEl = document.getElementById('chkAddress');
                const pinEl = document.getElementById('chkPincode');
                const cityEl = document.getElementById('chkCity');
                const stateEl = document.getElementById('chkState');
                if (nameEl && currentUser.name) nameEl.value = currentUser.name;
                if (phoneEl && currentUser.phone) phoneEl.value = currentUser.phone;
                if (emailEl && currentUser.email) emailEl.value = currentUser.email;
                if (addrEl && currentUser.shipping_address) addrEl.value = currentUser.shipping_address;
                if (pinEl && currentUser.pincode) pinEl.value = currentUser.pincode;
                if (cityEl && currentUser.city) cityEl.value = currentUser.city;
                if (stateEl && currentUser.state) stateEl.value = currentUser.state;
            }

            if (cart.length === 0 && AACHHO_DATA.products.length > 0) {
                const p = AACHHO_DATA.products[8] || AACHHO_DATA.products[0];
                cart.push({
                    product_id: p.id,
                    slug: p.slug,
                    title: p.title,
                    price: p.price,
                    compare_at_price: p.compare_at_price,
                    image: p.primary_image,
                    size: 'M',
                    quantity: 1
                });
                saveCart();
            }

            const listEl = document.getElementById('checkoutItemsList');
            if (listEl) {
                listEl.innerHTML = cart.map(item => `
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                        <img src="${item.image}" alt="${item.title}" style="width:50px;height:62px;object-fit:cover;border-radius:3px;">
                        <div style="flex:1;">
                            <div style="font-size:13.5px;font-weight:500;">${item.title}</div>
                            <div style="font-size:12px;color:#666;">Size: ${item.size} × ${item.quantity}</div>
                        </div>
                        <strong style="font-size:14px;">${formatINR(item.price * item.quantity)}</strong>
                    </div>
                `).join('');
            }
            recalculateCheckoutTotals();
        }

        function recalculateCheckoutTotals() {
            const subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
            const pmRadio = document.querySelector('input[name="chk_payment_method"]:checked');
            const dmRadio = document.querySelector('input[name="chk_delivery_method"]:checked');

            const extraDiscPercent = pmRadio ? parseFloat(pmRadio.getAttribute('data-extra-disc') || '0') : 5;
            const shippingCharge = dmRadio ? parseFloat(dmRadio.getAttribute('data-charge') || '0') : 0;

            const prepaidDisc = Math.round(subtotal * (extraDiscPercent / 100));
            let couponDisc = 0;

            if (appliedCoupon && appliedCoupon !== 'PRE5') {
                const found = AACHHO_DATA.coupons.find(c => c.code === appliedCoupon);
                if (found && subtotal >= found.min_order_amount) {
                    if (found.discount_type === 'percentage') {
                        couponDisc = Math.round(subtotal * (found.discount_value / 100));
                    } else {
                        couponDisc = found.discount_value;
                    }
                    if (found.max_discount_amount && couponDisc > found.max_discount_amount) {
                        couponDisc = found.max_discount_amount;
                    }
                }
            }

            const total = Math.max(0, subtotal - prepaidDisc - couponDisc + shippingCharge);

            document.getElementById('chkSummarySubtotal').textContent = formatINR(subtotal);
            document.getElementById('chkSummaryPrepaidDisc').textContent = '-' + formatINR(prepaidDisc);
            document.getElementById('chkSummaryCouponDisc').textContent = '-' + formatINR(couponDisc);
            document.getElementById('chkSummaryShipping').textContent = shippingCharge > 0 ? formatINR(shippingCharge) : 'FREE';
            document.getElementById('chkSummaryTotal').textContent = formatINR(total);
        }

        async function finalizeOrderPlacement(payload) {
            const btn = document.getElementById('placeOrderSubmitBtn');
            try {
                const res = await fetch('/api/checkout/place-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (data.success && data.order) {
                    AACHHO_DATA.orders.unshift(data.order);
                    cart = [];
                    saveCart();
                    navigateView('orders', { orderNumber: data.order.order_number });
                } else {
                    alert(data.message || 'Could not place order.');
                }
            } catch (err) {
                alert('Order placement error. Please try again.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<span>PLACE ORDER NOW →</span>';
                }
            }
        }

        async function handleCheckoutSubmit(event) {
            event.preventDefault();
            const btn = document.getElementById('placeOrderSubmitBtn');
            btn.disabled = true;
            btn.innerHTML = '<span>CONNECTING TO RAZORPAY &amp; JAIPUR HQ...</span>';

            const pmRadio = document.querySelector('input[name="chk_payment_method"]:checked');
            const dmRadio = document.querySelector('input[name="chk_delivery_method"]:checked');
            const selectedMethod = pmRadio ? pmRadio.value : 'upi';

            const payload = {
                customer_name: document.getElementById('chkName').value,
                customer_phone: document.getElementById('chkPhone').value,
                customer_email: document.getElementById('chkEmail').value,
                shipping_address: document.getElementById('chkAddress').value,
                pincode: document.getElementById('chkPincode').value,
                city: document.getElementById('chkCity').value,
                state: document.getElementById('chkState').value,
                country: document.getElementById('chkCountry').value,
                payment_method: selectedMethod,
                delivery_method_id: dmRadio ? parseInt(dmRadio.value, 10) : null,
                coupon_code: appliedCoupon,
                items: cart.map(i => ({
                    product_id: i.product_id,
                    size: i.size,
                    quantity: i.quantity
                }))
            };

            // If online payment selected and Razorpay API Key is configured in Admin Dashboard, initialize Razorpay Order
            if (selectedMethod !== 'cod') {
                try {
                    const totalText = (document.getElementById('chkSummaryTotal')?.textContent || '0').replace(/[^0-9.]/g, '');
                    const payableAmount = parseFloat(totalText) || 1000;
                    const rzpRes = await fetch('/api/checkout/razorpay-order', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            amount: payableAmount,
                            payment_method: selectedMethod
                        })
                    });
                    const rzpData = await rzpRes.json();

                    if (rzpData.is_razorpay_configured && rzpData.key_id && rzpData.key_id.startsWith('rzp_') && typeof window.Razorpay === 'function') {
                        const rzpOptions = {
                            key: rzpData.key_id,
                            amount: rzpData.amount_paise,
                            currency: 'INR',
                            name: AACHHO_DATA.settings.site_name || 'Aachho Jaipur',
                            description: 'Handcrafted Ethnic Wear Order',
                            image: AACHHO_DATA.settings.logo_url,
                            prefill: {
                                name: payload.customer_name,
                                email: payload.customer_email,
                                contact: payload.customer_phone
                            },
                            theme: { color: '#d97676' },
                            handler: function (response) {
                                payload.razorpay_order_id = response.razorpay_order_id || rzpData.razorpay_order_id;
                                payload.razorpay_payment_id = response.razorpay_payment_id || 'pay_rzp_live';
                                payload.razorpay_signature = response.razorpay_signature || '';
                                finalizeOrderPlacement(payload);
                            },
                            modal: {
                                ondismiss: function () {
                                    btn.disabled = false;
                                    btn.innerHTML = '<span>PLACE ORDER NOW →</span>';
                                }
                            }
                        };
                        if (rzpData.live_api_created && rzpData.razorpay_order_id) {
                            rzpOptions.order_id = rzpData.razorpay_order_id;
                        }
                        const rzpInstance = new window.Razorpay(rzpOptions);
                        rzpInstance.open();
                        return false;
                    } else if (rzpData.razorpay_order_id) {
                        payload.razorpay_order_id = rzpData.razorpay_order_id;
                    }
                } catch (e) {
                    // Fallback to direct order placement
                }
            }

            await finalizeOrderPlacement(payload);
            return false;
        }

        function renderOrdersView(highlightOrderNumber) {
            const container = document.getElementById('ordersTrackingResults');
            if (!container) return;

            const list = AACHHO_DATA.orders || [];
            if (list.length === 0) {
                container.innerHTML = `<div style="text-align:center;padding:40px;color:#777;">No orders found. Place an order to track live AWB status!</div>`;
                return;
            }

            container.innerHTML = list.map(ord => {
                const isHighlighted = highlightOrderNumber && ord.order_number === highlightOrderNumber;
                const steps = Array.isArray(ord.tracking_history) ? ord.tracking_history : [];
                const items = Array.isArray(ord.items) ? ord.items : [];

                return `
                    <div style="background:#fff;border:2px solid ${isHighlighted ? '#d97676' : 'var(--colorBorder)'};border-radius:8px;padding:20px;box-shadow:0 4px 16px rgba(0,0,0,0.03);">
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding-bottom:14px;border-bottom:1px solid var(--colorBorder);">
                            <div>
                                <span style="font-size:12px;text-transform:uppercase;letter-spacing:0.1em;color:#888;">Order Number</span>
                                <h3 class="tenor-heading" style="font-size:19px;color:var(--colorBtnPrimary);">${ord.order_number}</h3>
                                <div style="font-size:13px;color:#555;">Customer: <strong>${ord.customer_name}</strong> · ${ord.city}, ${ord.state} (${ord.pincode})</div>
                            </div>
                            <div style="text-align:right;">
                                <span class="price-discount-pill" style="font-size:12px;padding:4px 10px;text-transform:uppercase;">${(ord.order_status || 'confirmed').replace(/_/g, ' ')}</span>
                                <div style="font-size:13px;color:#555;margin-top:6px;">Courier: <strong>${ord.courier_name || 'BlueDart Priority'}</strong> · AWB: <strong>${ord.awb_number || 'BD782941023IN'}</strong></div>
                            </div>
                        </div>

                        <!-- Responsive 5-Step Delivery Progress Timeline (Horizontal on Desktop, Vertical App Timeline on Mobile) -->
                        <div class="order-tracking-timeline">
                            ${steps.map(st => `
                                <div class="order-tracking-step">
                                    <div style="width:28px;height:28px;border-radius:50%;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;flex-shrink:0;background:${st.done ? '#1b873f' : '#e0e0e0'};color:${st.done ? '#fff' : '#777'};">
                                        ${st.done ? '✓' : '•'}
                                    </div>
                                    <div>
                                        <div style="font-size:12.5px;font-weight:600;color:#333;">${st.status}</div>
                                        <div style="font-size:11px;color:#777;">${st.location}</div>
                                        <div style="font-size:11px;color:#999;">${st.time}</div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>

                        <!-- Order Items, Total & Mobile App Actions -->
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                            <div style="display:flex;flex-wrap:wrap;gap:14px;">
                                ${items.map(it => `
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <img src="${it.product_image}" alt="${it.product_title}" style="width:46px;height:58px;object-fit:cover;border-radius:3px;">
                                        <div>
                                            <div style="font-size:13.5px;font-weight:500;">${it.product_title}</div>
                                            <div style="font-size:12px;color:#777;">Size: ${it.size} × ${it.quantity} · ${formatINR(it.line_total)}</div>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;margin-left:auto;">
                                <div style="text-align:right;">
                                    <div style="font-size:12.5px;color:#777;">Payment: <strong>${(ord.payment_method || 'UPI').toUpperCase()} (${ord.payment_status})</strong></div>
                                    <div style="font-size:18px;font-weight:600;color:var(--colorTextBody);">Total: ${formatINR(ord.total_amount)}</div>
                                </div>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                    <button type="button" onclick="openExchangeModal('${ord.order_number}')" style="padding:6px 12px;border:1px solid var(--colorBorder);background:#fff5e8;border-radius:4px;font-size:12px;font-weight:600;color:var(--colorTextBody);">
                                        ↺ Size Exchange / Return
                                    </button>
                                    <button type="button" onclick="navigateView('page', {pageSlug: 'contact-us'})" style="padding:6px 12px;border:1px solid var(--colorBorder);background:#fff;border-radius:4px;font-size:12px;color:#555;">
                                        💬 Support
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function openExchangeModal(orderNumber) {
            const modal = document.getElementById('exchangeModal');
            const inp = document.getElementById('exchOrderNumber');
            if (inp) {
                inp.value = orderNumber || (AACHHO_DATA.orders[0]?.order_number || 'AAC-2026-90101');
            }
            if (modal) modal.classList.add('active');
        }

        function closeExchangeModal() {
            document.getElementById('exchangeModal')?.classList.remove('active');
        }

        async function submitExchangeRequest(event) {
            event.preventDefault();
            const orderNumber = document.getElementById('exchOrderNumber')?.value.trim();
            const resolution = document.getElementById('exchResolution')?.value || 'Size Exchange';
            const preferredSize = document.getElementById('exchPreferredSize')?.value || 'L';
            const reason = document.getElementById('exchReason')?.value.trim() || 'Size Exchange';

            try {
                const res = await fetch('/api/orders/exchange', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        order_number: orderNumber,
                        resolution: resolution,
                        preferred_size: preferredSize,
                        reason: reason
                    })
                });
                const data = await res.json();
                if (data.success && data.order) {
                    const idx = AACHHO_DATA.orders.findIndex(o => o.order_number === data.order.order_number);
                    if (idx > -1) AACHHO_DATA.orders[idx] = data.order;
                    closeExchangeModal();
                    showAppToast(`✓ ${resolution} registered for ${data.order.order_number}`);
                    navigateView('orders', { orderNumber: data.order.order_number });
                } else {
                    showAppToast(data.message || 'Order number not found.');
                }
            } catch (e) {
                showAppToast('Could not submit exchange request.');
            }
            return false;
        }

        async function searchOrderTracking() {
            const q = document.getElementById('orderTrackSearchInput')?.value || '';
            const res = await fetch(`/api/orders/track?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (data.orders) {
                AACHHO_DATA.orders = data.orders;
                renderOrdersView();
                showAppToast(`Found ${data.orders.length} matching order(s)`);
            }
        }

        async function submitProductReview(event) {
            event.preventDefault();
            const product = AACHHO_DATA.products.find(p => p.slug === currentProductSlug);
            if (!product) return false;

            const payload = {
                product_id: product.id,
                customer_name: document.getElementById('revName').value,
                city: document.getElementById('revCity').value,
                rating: parseInt(document.getElementById('revRating').value, 10),
                size_purchased: document.getElementById('revSize').value,
                title: document.getElementById('revTitle').value,
                comment: document.getElementById('revComment').value
            };

            const res = await fetch('/api/reviews', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.success && data.review) {
                product.reviews = product.reviews || [];
                product.reviews.unshift(data.review);
                product.reviews_count = (product.reviews_count || 0) + 1;
                document.getElementById('writeReviewFormWrap').style.display = 'none';
                renderProductDetailView(product.slug);
                showAppToast('★ Thank you! Your verified review is live.');
            }
            return false;
        }

        function verifyPincodeServiceability() {
            const pin = document.getElementById('pincodeCheckInput').value.trim();
            const el = document.getElementById('pincodeCheckResult');
            if (!pin) return;
            el.innerHTML = `✓ Pincode <strong>${pin}</strong> is 100% serviceable via <strong>BlueDart Priority Air &amp; Delhivery Express</strong> · Ready-to-Ship (⚡) dispatches within 24 Hours · Estimated Delivery by <strong>${new Date(Date.now() + 3*86400000).toDateString()}</strong>!`;
            showAppToast(`✓ Pincode ${pin} verified for 24H Express Delivery`);
        }

        // 8. RENDER MOBILE APP VISUAL CATEGORIES EXPLORER (2 Categories Per Row)
        function renderCategoriesExplorerView() {
            const grid = document.getElementById('appCategoriesExplorerGrid');
            if (!grid) return;

            const allCats = getAllCircleCategories();
            grid.innerHTML = allCats.map(cat => {
                const count = filterProductsByCollectionSlug(cat.slug).length;

                return `
                    <div class="app-cat-card" onclick="navigateView('collection', {collectionSlug: '${cat.slug}'}, true, true)">
                        <div class="app-cat-card-media">
                            <img src="${cat.img}" alt="${cat.name}" loading="lazy" onerror="this.onerror=null;this.src='${FALLBACK_CATEGORY_IMAGE}';">
                            ${cat.badge ? `<span style="position:absolute;top:8px;left:8px;background:var(--colorBtnPrimary);color:#fff;font-size:10px;font-weight:700;padding:2.5px 8px;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.18);">${cat.badge}</span>` : ''}
                        </div>
                        <div class="app-cat-card-body">
                            <strong class="app-cat-card-title">${cat.name}</strong>
                            <span class="app-cat-card-meta">${count} Items →</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // 9. RENDER CUSTOMER LOGIN, REGISTRATION & MOBILE APP ACCOUNT HUB
        function switchAuthTab(tabName) {
            activeAuthTab = tabName;
            renderAccountHubView();
        }

        function sendDemoOtpCode() {
            const otpInp = document.getElementById('appLoginOtpCode');
            if (otpInp) otpInp.value = '1234';
            showAppToast('📱 Aachho Verification OTP Sent: 1234 (Auto-Filled)');
        }

        async function handleAppOtpLoginSubmit(event) {
            event.preventDefault();
            const identifier = document.getElementById('appOtpIdentifier')?.value.trim();
            const otp = document.getElementById('appLoginOtpCode')?.value.trim() || '1234';
            const name = document.getElementById('appOtpName')?.value.trim() || '';

            try {
                const res = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        login_type: 'otp',
                        identifier: identifier,
                        otp: otp,
                        name: name
                    })
                });
                const data = await res.json();
                if (data.success && data.user) {
                    currentUser = data.user;
                    localStorage.setItem('aachho_user', JSON.stringify(currentUser));
                    syncUserUI();
                    renderAccountHubView();
                    showAppToast(`✓ ${data.message}`);
                } else {
                    showAppToast(data.message || 'Could not verify OTP.');
                }
            } catch (e) {
                showAppToast('Login error. Please try again.');
            }
            return false;
        }

        async function handleAppPasswordLoginSubmit(event) {
            event.preventDefault();
            const identifier = document.getElementById('appPwdIdentifier')?.value.trim();
            const password = document.getElementById('appPwdSecret')?.value;

            try {
                const res = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        login_type: 'password',
                        identifier: identifier,
                        password: password
                    })
                });
                const data = await res.json();
                if (data.success && data.user) {
                    currentUser = data.user;
                    localStorage.setItem('aachho_user', JSON.stringify(currentUser));
                    syncUserUI();
                    renderAccountHubView();
                    showAppToast(`✓ ${data.message}`);
                } else {
                    showAppToast(data.message || 'Invalid credentials.');
                }
            } catch (e) {
                showAppToast('Login error. Please try again.');
            }
            return false;
        }

        async function handleAppRegisterSubmit(event) {
            event.preventDefault();
            const payload = {
                name: document.getElementById('regFullName')?.value.trim(),
                email: document.getElementById('regEmail')?.value.trim(),
                phone: document.getElementById('regPhone')?.value.trim(),
                password: document.getElementById('regPassword')?.value,
                shipping_address: document.getElementById('regAddress')?.value.trim(),
                city: document.getElementById('regCity')?.value.trim(),
                state: document.getElementById('regState')?.value.trim(),
                pincode: document.getElementById('regPincode')?.value.trim()
            };

            try {
                const res = await fetch('/api/auth/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (data.success && data.user) {
                    currentUser = data.user;
                    localStorage.setItem('aachho_user', JSON.stringify(currentUser));
                    syncUserUI();
                    renderAccountHubView();
                    showAppToast(`✓ Welcome to Aachho, ${currentUser.name}!`);
                } else {
                    showAppToast(data.message || 'Could not register account.');
                }
            } catch (e) {
                showAppToast('Registration failed. Please check inputs.');
            }
            return false;
        }

        async function quickDemoLogin(email) {
            try {
                const res = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        login_type: 'password',
                        identifier: email,
                        password: 'password123'
                    })
                });
                const data = await res.json();
                if (data.success && data.user) {
                    currentUser = data.user;
                    localStorage.setItem('aachho_user', JSON.stringify(currentUser));
                    syncUserUI();
                    renderAccountHubView();
                    showAppToast(`✓ Logged in as ${currentUser.name}`);
                }
            } catch (e) {
                showAppToast('Quick login failed.');
            }
        }

        async function handleAppLogout() {
            try {
                await fetch('/api/auth/logout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
            } catch (e) {}
            currentUser = null;
            localStorage.removeItem('aachho_user');
            syncUserUI();
            renderAccountHubView();
            showAppToast('You have been logged out.');
        }

        async function handleAppProfileSave(event) {
            event.preventDefault();
            if (!currentUser) return false;

            const payload = {
                user_id: currentUser.id,
                name: document.getElementById('profName')?.value.trim(),
                email: document.getElementById('profEmail')?.value.trim(),
                phone: document.getElementById('profPhone')?.value.trim(),
                shipping_address: document.getElementById('profAddress')?.value.trim(),
                city: document.getElementById('profCity')?.value.trim(),
                state: document.getElementById('profState')?.value.trim(),
                pincode: document.getElementById('profPincode')?.value.trim(),
                country: 'India'
            };

            try {
                const res = await fetch('/api/auth/profile', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (data.success && data.user) {
                    currentUser = data.user;
                    localStorage.setItem('aachho_user', JSON.stringify(currentUser));
                    syncUserUI();
                    renderAccountHubView();
                    showAppToast('✓ Saved profile & default delivery address!');
                } else {
                    showAppToast(data.message || 'Could not update profile.');
                }
            } catch (e) {
                showAppToast('Error saving profile.');
            }
            return false;
        }

        function renderAccountHubView() {
            const box = document.getElementById('appAccountHubContainer');
            if (!box) return;

            if (!currentUser) {
                box.innerHTML = `
                    <div style="max-width:520px;margin:0 auto;">
                        <div style="text-align:center;margin-bottom:20px;">
                            <span style="font-size:11.5px;text-transform:uppercase;letter-spacing:0.16em;color:var(--colorBtnPrimary);font-weight:600;">Aachho Jaipur Mobile App &amp; Web Account</span>
                            <h1 class="tenor-heading" style="font-size:24px;text-transform:uppercase;letter-spacing:0.1em;margin-top:4px;">Sign In or Join Royal Club</h1>
                            <p style="font-size:13.5px;color:#666;margin-top:4px;">Unlock Extra 5% Prepaid Discount, 1-Tap Order Tracking &amp; Instant Checkout</p>
                        </div>

                        <!-- 1-Tap Instant Demo Login Bar -->
                        <div style="background:var(--colorCream);border:1px solid #efd9c1;border-radius:10px;padding:14px;margin-bottom:16px;">
                            <div style="font-size:12px;font-weight:600;color:#7a4b2a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.06em;">⚡ 1-Tap Instant App Login (Demo Accounts)</div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                                <button type="button" onclick="quickDemoLogin('ananya.sharma@example.com')" style="padding:10px;background:var(--colorBtnPrimary);color:#fff;border:none;border-radius:6px;font-size:12.5px;font-weight:600;">
                                    👗 Login as Customer (Ananya)
                                </button>
                                <button type="button" onclick="quickDemoLogin('admin@aachho.com')" style="padding:10px;background:#1a1a1a;color:#fff;border:none;border-radius:6px;font-size:12.5px;font-weight:600;">
                                    ⚙ Login as Super Admin
                                </button>
                            </div>
                        </div>

                        <!-- Auth Mode Tabs -->
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);background:#f4f1ed;padding:4px;border-radius:8px;margin-bottom:16px;">
                            <button type="button" onclick="switchAuthTab('otp')" style="padding:9px;border:none;border-radius:6px;font-size:12.5px;font-weight:600;background:${activeAuthTab === 'otp' ? '#fff' : 'transparent'};color:${activeAuthTab === 'otp' ? 'var(--colorBtnPrimary)' : '#666'};">
                                📱 Mobile OTP
                            </button>
                            <button type="button" onclick="switchAuthTab('password')" style="padding:9px;border:none;border-radius:6px;font-size:12.5px;font-weight:600;background:${activeAuthTab === 'password' ? '#fff' : 'transparent'};color:${activeAuthTab === 'password' ? 'var(--colorBtnPrimary)' : '#666'};">
                                🔑 Password
                            </button>
                            <button type="button" onclick="switchAuthTab('register')" style="padding:9px;border:none;border-radius:6px;font-size:12.5px;font-weight:600;background:${activeAuthTab === 'register' ? '#fff' : 'transparent'};color:${activeAuthTab === 'register' ? 'var(--colorBtnPrimary)' : '#666'};">
                                ✨ Register
                            </button>
                        </div>

                        <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:12px;padding:22px;box-shadow:0 6px 20px rgba(0,0,0,0.04);">
                            ${activeAuthTab === 'otp' ? `
                                <form onsubmit="return handleAppOtpLoginSubmit(event)" style="display:grid;gap:14px;">
                                    <div>
                                        <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Mobile Number or Email *</label>
                                        <input type="text" id="appOtpIdentifier" required value="+91 9811223344" placeholder="+91 9811223344 or email" style="width:100%;padding:11px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <div>
                                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                                            <label style="font-size:12.5px;font-weight:500;color:#555;">4-Digit Verification OTP *</label>
                                            <button type="button" onclick="sendDemoOtpCode()" style="background:none;border:none;color:var(--colorBtnPrimary);font-size:12px;font-weight:600;text-decoration:underline;">Send / Auto-Fill OTP</button>
                                        </div>
                                        <input type="text" id="appLoginOtpCode" required value="1234" maxlength="6" placeholder="Enter 1234" style="width:100%;padding:11px 12px;border:1px solid var(--colorBorder);border-radius:6px;letter-spacing:0.25em;font-weight:600;">
                                    </div>
                                    <div>
                                        <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Your Name (For New Mobile Numbers)</label>
                                        <input type="text" id="appOtpName" value="Ananya Sharma" placeholder="Your Full Name" style="width:100%;padding:11px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <button type="submit" class="btn-aachho-primary" style="width:100%;padding:13px;border-radius:6px;">Verify OTP &amp; Login to App →</button>
                                </form>
                            ` : activeAuthTab === 'password' ? `
                                <form onsubmit="return handleAppPasswordLoginSubmit(event)" style="display:grid;gap:14px;">
                                    <div>
                                        <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Email or Mobile Number *</label>
                                        <input type="text" id="appPwdIdentifier" required value="ananya.sharma@example.com" style="width:100%;padding:11px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <div>
                                        <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Password *</label>
                                        <input type="password" id="appPwdSecret" required value="password123" style="width:100%;padding:11px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <button type="submit" class="btn-aachho-primary" style="width:100%;padding:13px;border-radius:6px;">Sign In with Password →</button>
                                </form>
                            ` : `
                                <form onsubmit="return handleAppRegisterSubmit(event)" style="display:grid;gap:12px;">
                                    <div>
                                        <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Full Name *</label>
                                        <input type="text" id="regFullName" required placeholder="e.g. Meera Rajput" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                        <div>
                                            <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Email Address *</label>
                                            <input type="email" id="regEmail" required placeholder="meera@example.com" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                        </div>
                                        <div>
                                            <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Mobile Number *</label>
                                            <input type="text" id="regPhone" required placeholder="+91 9876543210" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                        </div>
                                    </div>
                                    <div>
                                        <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Create Password *</label>
                                        <input type="password" id="regPassword" required value="password123" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <div>
                                        <label style="font-size:12.5px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Default Delivery Address</label>
                                        <input type="text" id="regAddress" value="C-Scheme, Ashok Nagar" style="width:100%;padding:10px 12px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                                        <input type="text" id="regCity" value="Jaipur" placeholder="City" style="width:100%;padding:10px;border:1px solid var(--colorBorder);border-radius:6px;">
                                        <input type="text" id="regState" value="Rajasthan" placeholder="State" style="width:100%;padding:10px;border:1px solid var(--colorBorder);border-radius:6px;">
                                        <input type="text" id="regPincode" value="302001" placeholder="Pincode" style="width:100%;padding:10px;border:1px solid var(--colorBorder);border-radius:6px;">
                                    </div>
                                    <button type="submit" class="btn-aachho-primary" style="width:100%;padding:13px;border-radius:6px;">Create Account &amp; Login →</button>
                                </form>
                            `}
                        </div>
                    </div>
                `;
                return;
            }

            const initials = currentUser.name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
            const totalBagQty = cart.reduce((sum, i) => sum + i.quantity, 0);
            const myOrders = AACHHO_DATA.orders.filter(o =>
                (currentUser.email && o.customer_email === currentUser.email) ||
                (currentUser.phone && o.customer_phone === currentUser.phone)
            );
            const ordersToShow = myOrders.length ? myOrders : AACHHO_DATA.orders.slice(0, 2);

            box.innerHTML = `
                <!-- Profile Hero Header -->
                <div class="app-profile-hero">
                    <div style="display:flex;align-items:center;gap:14px;">
                        <div class="app-avatar-circle">${initials}</div>
                        <div>
                            <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;background:#d97676;color:#fff;padding:2px 8px;border-radius:12px;">👑 Aachho Royal Member</span>
                            <h2 class="tenor-heading" style="font-size:21px;margin-top:4px;">${currentUser.name}</h2>
                            <div style="font-size:13px;color:#555;">${currentUser.phone || '+91 9811223344'} · ${currentUser.email}</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        ${currentUser.role === 'admin' ? `<a href="{{ route('admin.dashboard') }}" class="btn-aachho-primary" style="padding:8px 14px;font-size:12px;border-radius:6px;">⚙ Admin CMS</a>` : ''}
                        <button type="button" onclick="handleAppLogout()" style="padding:8px 14px;border:1px solid #d97676;background:#fff;color:#d97676;border-radius:6px;font-size:12.5px;font-weight:600;">
                            Log Out
                        </button>
                    </div>
                </div>

                <!-- 4 Native App Quick Stats Tiles -->
                <div class="app-quick-stats-grid">
                    <div class="app-quick-stat-tile" onclick="navigateView('orders')">
                        <span style="font-size:24px;">📦</span>
                        <div>
                            <strong style="font-size:15px;display:block;">${ordersToShow.length} Orders</strong>
                            <small style="color:#777;font-size:12px;">Track Live AWB</small>
                        </div>
                    </div>
                    <div class="app-quick-stat-tile" onclick="navigateView('collection', {collectionSlug: 'wishlist'})">
                        <span style="font-size:24px;">❤️</span>
                        <div>
                            <strong style="font-size:15px;display:block;">${wishlist.length} Saved</strong>
                            <small style="color:#777;font-size:12px;">My Wishlist</small>
                        </div>
                    </div>
                    <div class="app-quick-stat-tile" onclick="toggleCartDrawer(true)">
                        <span style="font-size:24px;">🛍️</span>
                        <div>
                            <strong style="font-size:15px;display:block;">${totalBagQty} Items</strong>
                            <small style="color:#777;font-size:12px;">In Shopping Bag</small>
                        </div>
                    </div>
                    <div class="app-quick-stat-tile" onclick="openExchangeModal()">
                        <span style="font-size:24px;">↺</span>
                        <div>
                            <strong style="font-size:15px;display:block;">Exchange</strong>
                            <small style="color:#777;font-size:12px;">7-Day Easy Pickup</small>
                        </div>
                    </div>
                </div>

                <div class="checkout-address-grid" style="align-items:start;margin-bottom:24px;">
                    <!-- Left Column: Recent Orders & App Coupons -->
                    <div style="display:grid;gap:18px;">
                        <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:12px;padding:18px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                                <h3 class="tenor-heading" style="font-size:15.5px;text-transform:uppercase;letter-spacing:0.1em;">📦 My Recent Orders</h3>
                                <button type="button" onclick="navigateView('orders')" style="background:none;border:none;color:var(--colorBtnPrimary);font-size:12.5px;font-weight:600;">View All →</button>
                            </div>
                            <div style="display:grid;gap:12px;">
                                ${ordersToShow.slice(0, 3).map(ord => `
                                    <div style="padding:12px;border:1px solid #f0ece6;border-radius:8px;background:#faf8f5;">
                                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                            <strong style="color:var(--colorBtnPrimary);font-size:14px;">${ord.order_number}</strong>
                                            <span class="price-discount-pill" style="font-size:10.5px;text-transform:uppercase;">${(ord.order_status || 'confirmed').replace(/_/g, ' ')}</span>
                                        </div>
                                        <div style="font-size:12.5px;color:#555;margin-bottom:8px;">
                                            AWB: <strong>${ord.awb_number || 'BD782941023IN'}</strong> · Total: <strong>${formatINR(ord.total_amount)}</strong>
                                        </div>
                                        <div style="display:flex;gap:8px;">
                                            <button type="button" onclick="navigateView('orders', {orderNumber: '${ord.order_number}'})" style="padding:5px 10px;background:var(--colorBtnPrimary);color:#fff;border:none;border-radius:4px;font-size:11.5px;font-weight:600;">Track Live</button>
                                            <button type="button" onclick="openExchangeModal('${ord.order_number}')" style="padding:5px 10px;background:#fff;border:1px solid var(--colorBorder);border-radius:4px;font-size:11.5px;">↺ Exchange Size</button>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>

                        <!-- App Coupons Wallet -->
                        <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:12px;padding:18px;">
                            <h3 class="tenor-heading" style="font-size:15.5px;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:12px;">🎟 Exclusive App Vouchers</h3>
                            <div style="display:grid;gap:10px;">
                                ${AACHHO_DATA.coupons.map(cp => `
                                    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border:1px dashed var(--colorBtnPrimary);border-radius:8px;background:#fffafa;">
                                        <div>
                                            <strong style="color:var(--colorBtnPrimary);font-size:13.5px;">${cp.code}</strong>
                                            <div style="font-size:12px;color:#666;">${cp.description || 'Valid on Handcrafted Festive Styles'}</div>
                                        </div>
                                        <button type="button" onclick="applyCouponCode('${cp.code}')" style="padding:6px 12px;background:var(--colorBtnPrimary);color:#fff;border:none;border-radius:4px;font-size:11.5px;font-weight:600;">
                                            ${appliedCoupon === cp.code ? '✓ Applied' : 'Apply'}
                                        </button>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Editable Profile & Default Shipping Address -->
                    <div style="background:#fff;border:1px solid var(--colorBorder);border-radius:12px;padding:18px;">
                        <h3 class="tenor-heading" style="font-size:15.5px;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:12px;">📍 Saved Profile &amp; Shipping Address</h3>
                        <form onsubmit="return handleAppProfileSave(event)" style="display:grid;gap:11px;">
                            <div>
                                <label style="font-size:12px;color:#666;display:block;margin-bottom:3px;">Full Name *</label>
                                <input type="text" id="profName" required value="${currentUser.name || ''}" style="width:100%;padding:9px 11px;border:1px solid var(--colorBorder);border-radius:6px;">
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div>
                                    <label style="font-size:12px;color:#666;display:block;margin-bottom:3px;">Mobile Number *</label>
                                    <input type="text" id="profPhone" required value="${currentUser.phone || '+91 9811223344'}" style="width:100%;padding:9px 11px;border:1px solid var(--colorBorder);border-radius:6px;">
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#666;display:block;margin-bottom:3px;">Email Address *</label>
                                    <input type="email" id="profEmail" required value="${currentUser.email || ''}" style="width:100%;padding:9px 11px;border:1px solid var(--colorBorder);border-radius:6px;">
                                </div>
                            </div>
                            <div>
                                <label style="font-size:12px;color:#666;display:block;margin-bottom:3px;">Complete Street / House Address *</label>
                                <input type="text" id="profAddress" required value="${currentUser.shipping_address || 'B-42, Greater Kailash Part II'}" style="width:100%;padding:9px 11px;border:1px solid var(--colorBorder);border-radius:6px;">
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                                <div>
                                    <label style="font-size:12px;color:#666;display:block;margin-bottom:3px;">City *</label>
                                    <input type="text" id="profCity" required value="${currentUser.city || 'New Delhi'}" style="width:100%;padding:9px 11px;border:1px solid var(--colorBorder);border-radius:6px;">
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#666;display:block;margin-bottom:3px;">State *</label>
                                    <input type="text" id="profState" required value="${currentUser.state || 'Delhi'}" style="width:100%;padding:9px 11px;border:1px solid var(--colorBorder);border-radius:6px;">
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#666;display:block;margin-bottom:3px;">Pincode *</label>
                                    <input type="text" id="profPincode" required value="${currentUser.pincode || '110048'}" style="width:100%;padding:9px 11px;border:1px solid var(--colorBorder);border-radius:6px;">
                                </div>
                            </div>
                            <button type="submit" class="btn-aachho-primary" style="width:100%;padding:11px;border-radius:6px;margin-top:4px;">Save Profile &amp; Default Address</button>
                        </form>
                    </div>
                </div>

                <!-- Native Mobile App Settings & Concierge Menu List -->
                <div class="app-menu-list">
                    <div class="app-menu-row" onclick="navigateView('collection', {collectionSlug: 'ready-to-ship'})">
                        <span>⚡ <strong>24-Hour Ready to Ship Store</strong> (Express Jaipur Dispatch)</span>
                        <span>›</span>
                    </div>
                    <div class="app-menu-row" onclick="navigateView('categories')">
                        <span>🗂 <strong>Browse All Categories &amp; Silhouettes</strong></span>
                        <span>›</span>
                    </div>
                    <div class="app-menu-row" onclick="navigateView('delivery')">
                        <span>🚚 <strong>Pincode Serviceability &amp; Global Delivery</strong></span>
                        <span>›</span>
                    </div>
                    <div class="app-menu-row" onclick="navigateView('page', {pageSlug: 'celeb-closet'})">
                        <span>✨ <strong>Celebrities Spotted in Aachho (Celeb Closet)</strong></span>
                        <span>›</span>
                    </div>
                    <div class="app-menu-row" onclick="navigateView('page', {pageSlug: 'contact-us'})">
                        <span>📞 <strong>24×7 Jaipur Customer Support &amp; Helpdesk</strong></span>
                        <span>›</span>
                    </div>
                    <div class="app-menu-row" onclick="window.location.href='{{ route('admin.dashboard') }}'" style="background:#fff5e8;color:var(--colorBtnPrimary);font-weight:600;">
                        <span>⚙ <strong>Open Admin Dashboard (A–Z Storefront CMS &amp; KPI)</strong></span>
                        <span>↗</span>
                    </div>
                </div>
            `;
        }

        function renderStaticPageView(pageSlug) {
            currentPageSlug = pageSlug || 'contact-us';
            const box = document.getElementById('dynamicPageContainer');
            if (!box) return;

            if (currentPageSlug === 'celeb-closet') {
                box.innerHTML = `
                    <div style="text-align:center;margin-bottom:28px;">
                        <img src="https://www.aachho.com/cdn/shop/files/Celebrities-Spotted_b679a2c8-0a1d-42f1-815c-a87bf2e662e5.png?v=1792836999" alt="Celebrities Spotted" style="max-height:70px;margin:0 auto 12px;">
                        <img src="https://www.aachho.com/cdn/shop/files/Diwali_Banner_8_851c1333-c6ae-4ab3-b882-a2da6931ae18.jpg?v=1792836993" alt="Celeb Closet Banner" style="width:100%;border-radius:4px;margin-bottom:28px;">
                        <h1 class="tenor-heading" style="font-size:24px;text-transform:uppercase;letter-spacing:0.16em;">Shop Celebrity Spotted Looks</h1>
                    </div>
                    <div class="product-grid-4">
                        ${AACHHO_DATA.products.slice(0, 8).map(buildProductCardHtml).join('')}
                    </div>
                `;
                return;
            }

            const pageDescriptions = {
                'about-us': 'Founded in the Pink City of Jaipur, Aachho celebrates generations of Rajasthani textile artistry—bringing Handblock Printing, Handpainting, Gotapatti, and pure Chanderi & Organza couture to 900,000+ customers across 220+ global destinations.',
                'store-locator': 'Visit our flagship Jaipur Atelier & Experience Center at SP-711, RIICO Industrial Area, Sitapura, Jaipur, Rajasthan – 302022. Open Monday to Saturday, 9:30 AM – 6:30 PM.',
                'shipping-policy': 'Ready-to-Ship (⚡) styles dispatch within 24 hours from our Jaipur Fulfillment Center via BlueDart Priority Air and Delhivery Express. Free shipping across India on all Prepaid & COD orders.',
                'refund-policy': 'Easy 7-Day Size Exchange & Return pickup from your doorstep. Use the 1-Tap Exchange Request button on your Orders page or Account hub for instant reverse pickup scheduling.',
                'privacy-policy': 'Your personal data, mobile number, and payment credentials are protected with 256-bit SSL encryption and GoKwik × Razorpay PCI-DSS compliant security.',
                'terms-of-service': 'All Aachho silhouettes are genuinely handcrafted in Jaipur. Slight variations in handblock motifs and handpainting are a hallmark of authentic artisanal luxury.'
            };
            const customIntro = pageDescriptions[currentPageSlug] || 'Connect directly with our Jaipur headquarters for order assistance, styling queries, bulk bridal orders, or international shipping.';

            box.innerHTML = `
                <div style="text-align:center;margin-bottom:28px;">
                    <span style="font-size:12px;text-transform:uppercase;letter-spacing:0.16em;color:var(--colorBtnPrimary);font-weight:600;">Aachho Jaipur Pvt. Ltd.</span>
                    <h1 class="tenor-heading" style="font-size:26px;text-transform:uppercase;letter-spacing:0.14em;margin-top:6px;">${currentPageSlug.replace(/-/g, ' ')}</h1>
                    <p style="font-size:14.5px;color:#555;max-width:740px;margin:8px auto 0;line-height:1.6;">${customIntro}</p>
                </div>
                <div class="static-page-grid">
                    <div>
                        <h3 class="tenor-heading" style="font-size:18px;margin-bottom:12px;">Registered Headquarters &amp; Atelier</h3>
                        <p style="margin-bottom:10px;"><strong>Company:</strong> ${AACHHO_DATA.settings.company_name || 'Aachho Jaipur Pvt. Ltd.'}</p>
                        <p style="margin-bottom:10px;"><strong>Address:</strong> ${AACHHO_DATA.settings.company_address || 'SP-711, RIICO Industrial Area, Sitapura, Jaipur, Rajasthan – 302022'}</p>
                        <p style="margin-bottom:10px;"><strong>Customer Care Phone:</strong> ${AACHHO_DATA.settings.contact_phone || '+91 7971442893'} (${AACHHO_DATA.settings.contact_hours || 'Mon–Sat 9:30 AM – 6:30 PM'})</p>
                        <p style="margin-bottom:10px;"><strong>Support Email:</strong> ${AACHHO_DATA.settings.contact_email || 'support@aachho.com'}</p>
                        <p style="margin-bottom:10px;"><strong>Grievance Officer:</strong> ${AACHHO_DATA.settings.grievance_officer || 'Ravi Shankar (grievance@aachho.com)'}</p>
                    </div>
                    <div>
                        <h3 class="tenor-heading" style="font-size:18px;margin-bottom:12px;">Raise a Support Ticket / Query</h3>
                        <form onsubmit="event.preventDefault(); showAppToast('✓ Support ticket registered with Jaipur Customer Care!'); this.reset();" style="display:grid;gap:10px;">
                            <input type="text" placeholder="Your Full Name *" required value="${currentUser ? currentUser.name : ''}" style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                            <input type="email" placeholder="Your Email Address *" required value="${currentUser ? currentUser.email : ''}" style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                            <input type="text" placeholder="Order Number (Optional)" style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;">
                            <textarea rows="3" placeholder="How can our Jaipur team help you?" required style="padding:10px;border:1px solid var(--colorBorder);border-radius:3px;"></textarea>
                            <button type="submit" class="btn-aachho-primary">Submit Support Ticket</button>
                        </form>
                    </div>
                </div>
            `;
        }

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function syncSearchInputs(value) {
            const deskInp = document.getElementById('stDesktopSearchBox');
            const mobInp = document.getElementById('stMobileSearchBox');
            const deskClr = document.getElementById('desktopSearchClearBtn');
            const mobClr = document.getElementById('mobileSearchClearBtn');
            if (deskInp && deskInp.value !== value) deskInp.value = value;
            if (mobInp && mobInp.value !== value) mobInp.value = value;
            const hasVal = String(value || '').trim().length > 0;
            if (deskClr) deskClr.style.display = hasVal ? 'inline-flex' : 'none';
            if (mobClr) mobClr.style.display = hasVal ? 'inline-flex' : 'none';
        }

        function clearDesktopSearchQuery() {
            syncSearchInputs('');
            document.getElementById('liveSearchDropdown')?.classList.remove('active');
            document.getElementById('mobileLiveSearchDropdown')?.classList.remove('active');
        }

        function clearMobileSearchQuery() {
            clearDesktopSearchQuery();
        }

        function executeSearchSubmission(rawQuery) {
            const q = String(rawQuery || '').trim();
            document.getElementById('liveSearchDropdown')?.classList.remove('active');
            document.getElementById('mobileLiveSearchDropdown')?.classList.remove('active');
            syncSearchInputs(q);

            if (!q) {
                return;
            }

            const result = performUnifiedSearch(q);
            if (result.matchedCategory) {
                navigateView('collection', { collectionSlug: result.matchedCategory.slug });
                showAppToast(`Showing all ${result.products.length} products in ${result.matchedCategory.name}`);
                return;
            }

            navigateView('collection', { collectionSlug: 'search', searchQuery: q });
            showAppToast(
                result.products.length
                    ? `Found ${result.products.length} product(s) for "${q}"`
                    : `No matching products found for "${q}"`
            );
        }

        function submitDesktopSearchQuery() {
            const inp = document.getElementById('stDesktopSearchBox');
            const q = (inp?.value || '').trim();
            if (!q) {
                inp?.focus();
                return;
            }
            executeSearchSubmission(q);
        }

        function submitMobileSearchQuery() {
            const inp = document.getElementById('stMobileSearchBox');
            const q = (inp?.value || '').trim();
            if (!q) {
                inp?.focus();
                return;
            }
            executeSearchSubmission(q);
        }

        function renderSearchDropdownHtml(rawQuery, dropdownId) {
            const result = performUnifiedSearch(rawQuery);
            const escapedQ = escapeHtml(result.query);
            let html = '';

            if (result.matchedCategory) {
                const cat = result.matchedCategory;
                html += `
                    <div class="search-category-match" onclick="document.getElementById('${dropdownId}').classList.remove('active'); navigateView('collection', {collectionSlug: '${cat.slug}'});">
                        <div>
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:var(--colorBtnPrimary);font-weight:700;">Category Match</div>
                            <div style="font-size:14px;font-weight:600;color:var(--colorTextBody);">${escapeHtml(cat.name)} (${result.products.length} products)</div>
                        </div>
                        <span style="font-size:12.5px;font-weight:600;color:var(--colorBtnPrimary);">View All →</span>
                    </div>
                `;
            }

            if (result.products.length > 0) {
                html += result.products.slice(0, 7).map(p => {
                    const catName = p.category ? p.category.name : 'Fashion';
                    const catSlug = p.category ? p.category.slug : 'all';
                    return `
                        <div class="search-result-item" onclick="document.getElementById('${dropdownId}').classList.remove('active'); navigateView('product', {productSlug: '${p.slug}', collectionSlug: '${catSlug}'});">
                            <img src="${p.primary_image}" alt="${escapeHtml(p.title)}">
                            <div style="min-width:0;flex:1;">
                                <div style="font-size:13.5px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(p.title)}</div>
                                <div style="font-size:11.5px;color:#888;">${escapeHtml(catName)}</div>
                                <div style="font-size:13px;color:var(--colorBtnPrimary);font-weight:600;">${formatINR(p.price)} ${p.compare_at_price > p.price ? `<span style="color:#999;text-decoration:line-through;font-weight:300;font-size:11.5px;">${formatINR(p.compare_at_price)}</span>` : ''}</div>
                            </div>
                        </div>
                    `;
                }).join('');

                if (!result.matchedCategory) {
                    html += `
                        <div class="search-view-all-row" data-query="${escapedQ}" onclick="executeSearchSubmission(this.dataset.query)">
                            View all ${result.products.length} matching product${result.products.length === 1 ? '' : 's'} for "${escapedQ}" →
                        </div>
                    `;
                }
            } else {
                html = `<div style="padding:14px;font-size:13.5px;color:#777;">No products found for "${escapedQ}". Try Boys, Women's, Girls, Kids, Saree, Shirt, Pant or Jacket.</div>`;
            }

            return html;
        }

        function handleMobileLiveSearch(query) {
            const box = document.getElementById('mobileLiveSearchDropdown');
            syncSearchInputs(query);
            const q = String(query || '').trim();
            if (!q) {
                box?.classList.remove('active');
                return;
            }
            if (!box) return;
            box.innerHTML = renderSearchDropdownHtml(q, 'mobileLiveSearchDropdown');
            box.classList.add('active');
        }

        // Live Desktop Search Dropdown (Supports Category Name & Product Name Search)
        function handleLiveSearch(query) {
            const box = document.getElementById('liveSearchDropdown');
            syncSearchInputs(query);
            const q = String(query || '').trim();
            if (!q) {
                box?.classList.remove('active');
                return;
            }
            if (!box) return;
            box.innerHTML = renderSearchDropdownHtml(q, 'liveSearchDropdown');
            box.classList.add('active');
        }

        document.addEventListener('click', (e) => {
            const wrap = document.querySelector('.search-box-wrap');
            if (wrap && !wrap.contains(e.target)) {
                document.getElementById('liveSearchDropdown')?.classList.remove('active');
            }
            const mobWrap = document.getElementById('mobileSearchBarDrawer');
            if (mobWrap && !mobWrap.contains(e.target)) {
                document.getElementById('mobileLiveSearchDropdown')?.classList.remove('active');
            }
        });

        function handleBannerLink(event, link) {
            if (!link) return true;
            if (link.startsWith('/collections/')) {
                const slug = link.replace('/collections/', '').split('?')[0];
                return navigateSPA(event, 'collection', { collectionSlug: slug });
            }
            if (link.startsWith('/pages/')) {
                const slug = link.replace('/pages/', '').split('?')[0];
                return navigateSPA(event, 'page', { pageSlug: slug });
            }
            return true;
        }

        function handleMobileBack() {
            if (viewHistoryStack.length > 1) {
                viewHistoryStack.pop();
                const prev = viewHistoryStack[viewHistoryStack.length - 1] || 'home';
                navigateView(prev, {}, true);
            } else {
                navigateView('home', {}, true);
            }
        }

        function updateMobileAppNavigationState(viewName, params = {}) {
            document.body.classList.toggle('pdp-view-active', viewName === 'product');
            toggleMobileFilterDrawer(false);

            const backBtn = document.getElementById('mobileAppBackBtn');
            if (backBtn) {
                backBtn.style.display = (window.innerWidth <= 1024 && viewName !== 'home') ? 'inline-flex' : 'none';
            }

            // Update 5-Tab Bottom Navigation Active State
            let activeMobTab = 'home';
            if (viewName === 'categories') activeMobTab = 'categories';
            else if (viewName === 'account' || viewName === 'orders' || viewName === 'delivery') activeMobTab = 'account';
            else if (viewName === 'collection') {
                const cSlug = params.collectionSlug || currentCollectionSlug;
                if (cSlug === 'wishlist') activeMobTab = 'wishlist';
                else if (cSlug === 'sos-sale') activeMobTab = 'sale';
                else activeMobTab = 'categories';
            }

            document.querySelectorAll('.mobile-bottom-nav-item').forEach(btn => {
                btn.classList.toggle('active', btn.getAttribute('data-mob-nav') === activeMobTab);
            });

            // Update Desktop Top Nav Active Category Highlight
            const activeColSlug = viewName === 'collection' ? (params.collectionSlug || currentCollectionSlug) : '';
            document.querySelectorAll('.header-nav-row .nav-link').forEach(link => {
                link.classList.toggle('active', Boolean(activeColSlug && link.getAttribute('data-nav-slug') === activeColSlug));
            });

            // Update Quick Story Pill Bar Active State
            let activePill = viewName === 'home' ? 'home' : (viewName === 'categories' ? 'categories' : (params.collectionSlug || currentCollectionSlug));
            document.querySelectorAll('#mobileAppPillStrip .app-story-pill').forEach(pill => {
                pill.classList.toggle('active', pill.getAttribute('data-pill') === activePill);
            });
        }

        let categoryReloadTimeout = null;
        function triggerCategoryReloadOverlay(label) {
            const overlay = document.getElementById('appCategoryReloadOverlay');
            const textEl = document.getElementById('appCategoryReloadText');
            if (!overlay) return;
            if (textEl) textEl.textContent = label || 'Loading category products...';
            overlay.classList.add('active');
            if (categoryReloadTimeout) clearTimeout(categoryReloadTimeout);
            categoryReloadTimeout = setTimeout(() => {
                overlay.classList.remove('active');
            }, 95);
        }

        function navigateSPA(event, viewName, params = {}) {
            if (event && !event.ctrlKey && !event.metaKey) {
                event.preventDefault();
            }
            navigateView(viewName, params, true);
            return false;
        }

        function navigateView(viewName, params = {}, pushHistory = true) {
            if (pushHistory && viewName === 'collection') {
                const targetSlug = params.collectionSlug || currentCollectionSlug || 'all';
                const targetCat = AACHHO_DATA.categories.find(c => c.slug === targetSlug);
                const catTitle = targetSlug === 'search'
                    ? `"${params.searchQuery || currentSearchQuery || ''}"`
                    : (targetSlug === 'wishlist' ? 'Wishlist' : (targetCat ? targetCat.name : targetSlug.replace(/-/g, ' ')));
                triggerCategoryReloadOverlay(`Loading ${catTitle} products...`);
            }

            currentView = viewName;
            if (viewHistoryStack[viewHistoryStack.length - 1] !== viewName) {
                viewHistoryStack.push(viewName);
            }
            document.querySelectorAll('.spa-view').forEach(el => el.style.display = 'none');

            let url = '/';
            if (viewName === 'home') {
                document.getElementById('view-home').style.display = 'block';
                url = '/';
            } else if (viewName === 'collection') {
                const slug = params.collectionSlug || currentCollectionSlug || 'all';
                document.getElementById('view-collection').style.display = 'block';
                renderCollectionView(slug, params.searchQuery !== undefined ? params.searchQuery : (slug === 'search' ? currentSearchQuery : null));
                url = slug === 'search' && currentSearchQuery
                    ? `/search?q=${encodeURIComponent(currentSearchQuery)}`
                    : `/collections/${slug}`;
            } else if (viewName === 'product') {
                const slug = params.productSlug || currentProductSlug || (AACHHO_DATA.products[0]?.slug || '');
                const colSlug = params.collectionSlug || currentPdpCategorySlug;
                document.getElementById('view-product').style.display = 'block';
                renderProductDetailView(slug);
                url = colSlug ? `/collections/${colSlug}/products/${slug}` : `/products/${slug}`;
            } else if (viewName === 'checkout') {
                document.getElementById('view-checkout').style.display = 'block';
                renderCheckoutView();
                url = '/checkout';
            } else if (viewName === 'orders') {
                document.getElementById('view-orders').style.display = 'block';
                renderOrdersView(params.orderNumber);
                url = '/orders';
            } else if (viewName === 'delivery') {
                document.getElementById('view-delivery').style.display = 'block';
                url = '/delivery';
            } else if (viewName === 'categories') {
                document.getElementById('view-categories').style.display = 'block';
                renderCategoriesExplorerView();
                url = '/categories';
            } else if (viewName === 'account') {
                document.getElementById('view-account').style.display = 'block';
                renderAccountHubView();
                url = '/account';
            } else if (viewName === 'page') {
                const slug = params.pageSlug || currentPageSlug || 'contact-us';
                document.getElementById('view-page').style.display = 'block';
                renderStaticPageView(slug);
                url = `/pages/${slug}`;
            }

            updateMobileAppNavigationState(viewName, params);

            const currentFullUrl = window.location.pathname + window.location.search;
            if (pushHistory && currentFullUrl !== url) {
                window.history.pushState({ viewName, params }, '', url);
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        window.addEventListener('popstate', (e) => {
            if (e.state && e.state.viewName) {
                navigateView(e.state.viewName, e.state.params || {}, false);
            }
        });

        window.addEventListener('resize', () => {
            updateMobileAppNavigationState(currentView, { collectionSlug: currentCollectionSlug });
        });

        function toggleSlideMenu(open) {
            document.getElementById('slideMenuBackdrop').classList.toggle('active', open);
            document.getElementById('slideMenuDrawer').classList.toggle('active', open);
        }

        function toggleCartDrawer(open) {
            document.getElementById('cartDrawerBackdrop').classList.toggle('active', open);
            document.getElementById('gokwikCartDrawer').classList.toggle('active', open);
        }

        function toggleSizeChartModal(open) {
            document.getElementById('sizeChartModal').classList.toggle('active', open);
        }

        // Live Ready-to-Ship Countdown Timer on PDP
        let rtsSecondsLeft = (1 * 3600) + (59 * 60) + 20;
        setInterval(() => {
            rtsSecondsLeft = rtsSecondsLeft > 0 ? rtsSecondsLeft - 1 : 7160;
            const h = Math.floor(rtsSecondsLeft / 3600);
            const m = Math.floor((rtsSecondsLeft % 3600) / 60);
            const s = rtsSecondsLeft % 60;
            const el = document.getElementById('rtsCountdownTimer');
            if (el) el.textContent = `${h}h ${m}m ${s}s`;
        }, 1000);

        // Initialize Storefront on Load
        document.addEventListener('DOMContentLoaded', () => {
            syncUserUI();
            renderHomepageCollections();
            initHeroBannerCarousel();
            renderCategoriesExplorerView();
            renderCartUI();
            updateWishlistBadge();
            if (currentSearchQuery) {
                syncSearchInputs(currentSearchQuery);
            }
            navigateView(currentView, {
                collectionSlug: currentCollectionSlug,
                searchQuery: currentSearchQuery,
                productSlug: currentProductSlug,
                orderNumber: @json($initialOrderNumber),
                pageSlug: currentPageSlug
            }, false);

            if (openCartOnLoad) {
                toggleCartDrawer(true);
            }
        });
    </script>
</body>
</html>
