<!-- ==========================================
     OFFICIAL MINI & MAMA BOUTIQUE HEADER (RAINBOW & PINK THEME)
     ========================================== -->
@php
    $headerPhone = get_setting('com_phone') ?: '01910-405112';
    $rawFb = get_setting('facebook_url');
    $headerFb = ($rawFb && !in_array(rtrim($rawFb, '/'), ['https://facebook.com', 'http://facebook.com'])) ? $rawFb : 'https://www.facebook.com/miniandmamabd';
    $rawIg = get_setting('instagram_url');
    $headerIg = ($rawIg && !in_array(rtrim($rawIg, '/'), ['https://instagram.com', 'http://instagram.com'])) ? $rawIg : 'https://www.instagram.com/miniandmama5';
    $rawTt = get_setting('tiktok_url');
    $headerTt = ($rawTt && !in_array(rtrim($rawTt, '/'), ['https://tiktok.com', 'http://tiktok.com'])) ? $rawTt : 'https://www.tiktok.com/@miniandmamabd';
    $rawYt = get_setting('youtube_url');
    $headerYt = ($rawYt && !in_array(rtrim($rawYt, '/'), ['https://youtube.com', 'http://youtube.com'])) ? $rawYt : 'https://www.youtube.com/channel/UCZw-ODWVyPpJd01fwFOwK0Q';
    $isCustomerLoggedIn = session()->has('customer_auth');
    $cust = session('customer_auth');
@endphp
<header class="shein-official-header" id="sheinHeader" style="width: 100%; position: sticky; top: 0; z-index: 1000; background: #ffffff; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.08);">
    <!-- 1. TOP RAINBOW UTILITY BAR -->
    <div class="shein-top-ticker" style="background: linear-gradient(90deg, #FF512F 0%, #E91E63 22%, #FF9800 45%, #22C55E 68%, #0EA5E9 85%, #1D4ED8 100%); color: #ffffff; font-size: 11px; font-weight: 700; height: 34px; display: flex; align-items: center; justify-content: space-between; padding: 0 24px; letter-spacing: 0.3px; text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
        <div class="top-delivery-label" style="display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-truck-fast"></i>
            <span>Nationwide Delivery | Cash on Delivery Available</span>
        </div>
        <div class="top-center-motto" style="display: flex; align-items: center; gap: 6px; font-weight: 800;">
            <i class="fa-solid fa-heart" style="color: #ffffff;"></i>
            <span>Happiness Matters</span>
        </div>
        <div style="display: flex; align-items: center; gap: 16px; font-size: 11px; color: #ffffff;">
            <div class="top-social-icons" style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
                <a href="{{ $headerFb }}" target="_blank" rel="noopener noreferrer" title="Facebook" style="color: #ffffff;"><i class="fa-brands fa-facebook"></i></a>
                <a href="{{ $headerIg }}" target="_blank" rel="noopener noreferrer" title="Instagram" style="color: #ffffff;"><i class="fa-brands fa-instagram"></i></a>
                <a href="{{ $headerTt }}" target="_blank" rel="noopener noreferrer" title="TikTok" style="color: #ffffff;"><i class="fa-brands fa-tiktok"></i></a>
                <a href="{{ $headerYt }}" target="_blank" rel="noopener noreferrer" title="YouTube" style="color: #ffffff;"><i class="fa-brands fa-youtube"></i></a>
            </div>
            <a href="{{ route('frontend.track_order') }}" style="display: flex; align-items: center; gap: 4px; color: #ffffff; text-decoration: none;">
                <i class="fa-solid fa-location-dot"></i> Track Order
            </a>
            <span style="display: flex; align-items: center; gap: 4px; cursor: pointer; color: #ffffff;" onclick="showToast('Region: 🇧🇩 Bangladesh | Currency: ৳ BDT')">🇧🇩 ৳ BDT</span>
            @if(!$isCustomerLoggedIn)
                <a href="{{ route('frontend.login') }}" class="top-auth-link" style="display: flex; align-items: center; gap: 4px; color: #ffffff; text-decoration: none; border-left: 1px solid rgba(255,255,255,0.35); padding-left: 12px;">
                    <i class="fa-regular fa-user"></i> Login / Register
                </a>
            @endif
        </div>
    </div>

    <!-- 2. MAIN HEADER BAR (CRISP WHITE GLASS BACKGROUND & CHARCOAL/PINK ACCENTS) -->
    <div style="background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(8px); border-bottom: 1px solid #FCE7F3;">
        <div class="shein-wrap" style="max-width: 1440px; margin: 0 auto; padding: 6px 20px; min-height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 20px;">
            <!-- Mobile Hamburger Menu Button -->
            <button type="button" class="mobile-hamburger-btn" onclick="toggleMobileMenu()" style="display: none; background: transparent; border: none; color: #1E293B; font-size: 22px; cursor: pointer; padding: 4px; flex-shrink: 0;">
                <i class="fa-solid fa-bars" id="hamburgerIcon"></i>
            </button>

            <!-- Brand Logo (System Icon + System Logo Side-by-Side) -->
            <div style="display: flex; align-items: center; flex-shrink: 0;">
                @php
                    $sysIcon = get_setting('system_icon');
                    $sysLogo = get_setting('system_logo');
                    $invLogo = get_setting('inv_logo');

                    $iconFile = null;
                    if (!empty($sysIcon) && file_exists(public_path('uploads/logo/' . $sysIcon))) {
                        $iconFile = $sysIcon;
                    }

                    $logoFile = null;
                    if (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) {
                        $logoFile = $sysLogo;
                    } elseif (!empty($invLogo) && file_exists(public_path('uploads/logo/' . $invLogo))) {
                        $logoFile = $invLogo;
                    }

                    $companyName = get_setting('com_name') ?: 'Mini & Mama';
                    $showLogoImgSeparately = $logoFile && ($logoFile !== $iconFile);
                @endphp

                <a href="{{ route('frontend.home') }}" title="{{ $companyName }}" class="mm-brand-lockup" style="display: inline-flex; align-items: center; gap: 10px; text-decoration: none;">
                    {{-- Left: Circular System Icon Badge --}}
                    <span class="mm-brand-icon-wrap" style="width: 50px; height: 50px; border-radius: 50%; padding: 2px; background: conic-gradient(#FF512F, #FF9800, #FACC15, #22C55E, #0EA5E9, #8B5CF6, #E91E63, #FF512F); display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(233,30,99,0.18);">
                        <span style="width: 100%; height: 100%; border-radius: 50%; background: #ffffff; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            @if($iconFile)
                                <img src="{{ asset('uploads/logo/' . $iconFile) }}"
                                     alt="{{ $companyName }} Icon"
                                     style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            @else
                                <span style="font-size: 13px; font-weight: 900; letter-spacing: -0.5px; background: linear-gradient(135deg, #E91E63, #F59E0B, #10B981, #0EA5E9); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">M&amp;M</span>
                            @endif
                        </span>
                    </span>

                    {{-- Right: System Logo beside System Icon (or colorful brand wordmark fallback) --}}
                    @if($showLogoImgSeparately)
                        <img src="{{ asset('uploads/logo/' . $logoFile) }}"
                             alt="{{ $companyName }}"
                             class="mm-brand-logo-img"
                             style="max-height: 44px; max-width: 170px; height: auto; width: auto; object-fit: contain; vertical-align: middle;">
                    @else
                        <span style="display: inline-flex; flex-direction: column; line-height: 1.08;">
                            <span class="mm-brand-title-text" style="font-size: 20px; font-weight: 900; letter-spacing: 0.8px; background: linear-gradient(90deg, #E91E63 0%, #FF6B35 35%, #22C55E 70%, #0EA5E9 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-transform: uppercase;">{{ $companyName }}</span>
                            <span class="mm-brand-sub-text" style="font-size: 10px; font-weight: 700; color: #475569; letter-spacing: 0.5px; text-align: center;">Happiness Matters</span>
                        </span>
                    @endif
                </a>
            </div>

            <!-- Search Form (Desktop - Pill Styled) -->
            <div class="desktop-search-container" style="flex: 1; max-width: 600px; position: relative;">
                <form action="{{ route('frontend.search') }}" method="GET" style="display: flex; align-items: center; border: 1.5px solid #F3E8F0; border-radius: 999px; height: 42px; background: #FFFBFD; box-shadow: 0 2px 10px rgba(233,30,99,0.06); overflow: hidden; width: 100%; padding-right: 4px;">
                    <input type="search" id="headerSearchBox" name="q" value="{{ request('q') }}" placeholder="Search for products..." autocomplete="off" style="flex: 1; height: 100%; border: none; outline: none; padding: 0 18px; font-size: 13px; font-family: inherit; color: #1E293B; background: transparent;">
                    
                    <button type="button" onclick="showToast('Visual Search: Upload an outfit photo to find similar styles')" title="Search by image" style="border: none; background: transparent; padding: 0 10px; color: #94A3B8; cursor: pointer; font-size: 15px;">
                        <i class="fa-solid fa-camera"></i>
                    </button>

                    <button type="submit" style="width: 44px; height: 34px; border-radius: 999px; background: linear-gradient(135deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; box-shadow: 0 2px 8px rgba(233,30,99,0.28);">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <!-- Search Suggestions Dropdown -->
                <div id="search-suggestions" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: #ffffff; border: 1px solid #FCE7F3; box-shadow: 0 12px 30px rgba(233,30,99,0.14); padding: 16px; border-radius: 14px; z-index: 1005; margin-top: 6px;">
                    <div style="font-size: 11px; font-weight: 800; color: #E91E63; text-transform: uppercase; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <span>✨ Trending Searches</span>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <a href="{{ route('frontend.search', ['q' => 'dress']) }}" style="background: #FFF0F6; color: #E91E63; font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 999px; border: 1px solid #FBCFE8;">👗 Dresses</a>
                        <a href="{{ route('frontend.search', ['q' => 'blouse']) }}" style="background: #F8FAFC; color: #1E293B; font-size: 12px; padding: 6px 14px; border-radius: 999px; border: 1px solid #E2E8F0;">Tops & Blouses</a>
                        <a href="{{ route('frontend.search', ['q' => 'kids']) }}" style="background: #F0F9FF; color: #0284C7; font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 999px; border: 1px solid #BAE6FD;">🧸 Kids</a>
                        <a href="{{ route('frontend.search', ['q' => 'hair']) }}" style="background: #FFF0F6; color: #E91E63; font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 999px; border: 1px solid #FBCFE8;">🎀 Hair Accessories</a>
                        <a href="{{ route('frontend.search', ['q' => 'bag']) }}" style="background: #FEF3C7; color: #D97706; font-size: 12px; padding: 6px 14px; border-radius: 999px; border: 1px solid #FDE68A;">👜 Handbags</a>
                        <a href="{{ route('frontend.search', ['q' => 'gift']) }}" style="background: #F3E8FF; color: #7C3AED; font-size: 12px; padding: 6px 14px; border-radius: 999px; border: 1px solid #DDD6FE;">🎁 Gifts</a>
                    </div>
                </div>
            </div>

            <!-- Action Tools Icons (Slate Charcoal + Vibrant Pink Badges + Contact Phone) -->
            <div style="display: flex; align-items: center; gap: 18px; color: #1E293B;">
                <!-- User Account -->
                <div class="bsc-user-container" style="position: relative; cursor: pointer;">
                    <a href="{{ $isCustomerLoggedIn ? route('frontend.account') : route('frontend.login') }}" style="color: #1E293B; display: flex; align-items: center; gap: 6px; font-size: 20px;" title="Account">
                        <i class="fa-regular fa-user"></i>
                        @if($isCustomerLoggedIn)
                            <span style="font-size: 11px; font-weight: 800; color: #E91E63; max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ explode(' ', $cust['name'] ?? 'User')[0] }}</span>
                        @endif
                    </a>
                    <!-- Flyout Dropdown -->
                    <div class="bsc-user-container__dropdown" id="sheinUserDropdown" style="display: none; position: absolute; top: 100%; right: 0; width: 245px; background: #ffffff; box-shadow: 0 12px 30px rgba(233,30,99,0.16); border: 1px solid #FCE7F3; padding: 16px; z-index: 1003; margin-top: 10px; border-radius: 14px;">
                        @if($isCustomerLoggedIn)
                            <div style="margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #FCE7F3;">
                                <div style="font-size: 13px; font-weight: 800; color: #1E293B;">{{ $cust['name'] ?? 'Customer' }}</div>
                                <div style="font-size: 11px; color: #64748B;">{{ $cust['email'] ?? '' }}</div>
                                <div style="margin-top: 6px;">
                                    <span style="background: #FFF0F6; color: #E91E63; font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 999px;">{{ $cust['tier'] ?? 'VIP Member' }}</span>
                                </div>
                            </div>
                            <a href="{{ route('frontend.account') }}" style="display: block; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; text-align: center; padding: 9px 0; font-weight: 800; font-size: 11px; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.5px; border-radius: 999px;">
                                <i class="fa-solid fa-chart-pie" style="margin-right: 4px;"></i> MY ACCOUNT DASHBOARD
                            </a>
                        @else
                            <a href="{{ route('frontend.login') }}" style="display: block; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; text-align: center; padding: 10px 0; font-weight: 800; font-size: 12px; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.5px; border-radius: 999px;">SIGN IN / REGISTER</a>
                        @endif

                        <div style="display: flex; flex-direction: column; gap: 4px; font-size: 12px; color: #334155;">
                            @if($isCustomerLoggedIn)
                                <a href="{{ route('frontend.account', ['tab' => 'orders']) }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-solid fa-box" style="margin-right: 8px; color: #E91E63;"></i> My Orders</span> <i class="fa-solid fa-angle-right"></i></a>
                                <a href="{{ route('frontend.account', ['tab' => 'profile']) }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-regular fa-id-card" style="margin-right: 8px; color: #8B5CF6;"></i> My Profile</span> <i class="fa-solid fa-angle-right"></i></a>
                                <a href="{{ route('frontend.account', ['tab' => 'addresses']) }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-solid fa-location-dot" style="margin-right: 8px; color: #10B981;"></i> My Addresses</span> <i class="fa-solid fa-angle-right"></i></a>
                            @endif
                            <a href="{{ route('frontend.track_order') }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5; color: #0284c7; font-weight: 700;"><span><i class="fa-solid fa-truck-fast" style="margin-right: 8px;"></i> Track Order</span> <i class="fa-solid fa-angle-right"></i></a>
                            <a href="{{ route('frontend.wishlist') }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-regular fa-heart" style="margin-right: 8px; color: #E91E63;"></i> My Wishlist</span> <span style="color: #E91E63; font-weight: 700;">❤️</span></a>
                            <a href="{{ route('frontend.cart') }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-solid fa-bag-shopping" style="margin-right: 8px; color: #F59E0B;"></i> Shopping Bag</span></a>
                            @if($isCustomerLoggedIn)
                                <a href="{{ route('frontend.account', ['tab' => 'password']) }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-solid fa-lock" style="margin-right: 8px;"></i> Change Password</span> <i class="fa-solid fa-angle-right"></i></a>
                                <a href="{{ route('frontend.customer_logout') }}" style="padding: 7px 0; display: flex; justify-content: space-between; align-items: center; color: #E91E63; font-weight: 700; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-solid fa-arrow-right-from-bracket" style="margin-right: 8px;"></i> Logout</span></a>
                            @else
                                <a href="{{ route('frontend.account', ['tab' => 'guest']) }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5; color: #0284C7; font-weight: 700;"><span><i class="fa-solid fa-magnifying-glass" style="margin-right: 8px;"></i> Guest Order Lookup</span></a>
                            @endif
                            <a href="{{ url('/login') }}" style="padding: 8px 0; display: flex; justify-content: space-between; align-items: center; color: #64748B; font-size: 11px; font-weight: 700;"><span><i class="fa-solid fa-lock" style="margin-right: 8px;"></i> Staff ERP Portal</span> <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Wishlist -->
                <a href="{{ route('frontend.wishlist') }}" style="position: relative; color: #1E293B; display: flex; align-items: center; font-size: 21px;" title="Wishlist">
                    <i class="fa-regular fa-heart"></i>
                    <span id="navWishlistBadge" style="position: absolute; top: -6px; right: -8px; background: #E91E63; color: #ffffff; font-size: 10px; font-weight: 800; width: 17px; height: 17px; border-radius: 50%; display: flex; align-items: center; justify-content: center; line-height: 1; box-shadow: 0 2px 6px rgba(233,30,99,0.35);">0</span>
                </a>

                <!-- Bag / Cart -->
                <div style="position: relative; cursor: pointer;" onclick="openCartDrawer()" title="Shopping Bag">
                    <span style="font-size: 21px; color: #1E293B; display: flex; align-items: center;">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </span>
                    <span class="bsc-cart-num" id="navCartBadge" style="position: absolute; top: -6px; right: -8px; background: #E91E63; color: #ffffff; font-size: 10px; font-weight: 800; width: 17px; height: 17px; border-radius: 50%; display: flex; align-items: center; justify-content: center; line-height: 1; box-shadow: 0 2px 6px rgba(233,30,99,0.35);">0</span>
                </div>

                <!-- Contact Us Phone Block (Desktop) -->
                <a href="tel:{{ $headerPhone }}" class="header-contact-desktop" style="display: flex; align-items: center; gap: 8px; border-left: 1px solid #FCE7F3; padding-left: 16px; text-decoration: none;" title="Contact Us Hotline">
                    <div style="width: 34px; height: 34px; border-radius: 50%; background: #FFF0F6; color: #E91E63; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                        <i class="fa-solid fa-phone-volume"></i>
                    </div>
                    <div style="line-height: 1.15;">
                        <div style="font-size: 10px; color: #64748B; font-weight: 600;">Contact Us</div>
                        <div style="font-size: 12px; color: #1E293B; font-weight: 800;">{{ $headerPhone }}</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Dedicated Mobile Search Bar Row (Visible only on mobile screens <= 900px) -->
    <div class="mobile-search-row" style="display: none; background: #FFF9FC; padding: 8px 16px 10px; border-bottom: 1px solid #FCE7F3;">
        <form action="{{ route('frontend.search') }}" method="GET" style="display: flex; align-items: center; border: 1.5px solid #FBCFE8; border-radius: 999px; height: 38px; background: #ffffff; overflow: hidden; width: 100%; padding-right: 3px;">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products, styles, categories..." autocomplete="off" style="flex: 1; height: 100%; border: none; outline: none; padding: 0 14px; font-size: 13px; font-family: inherit; color: #1E293B; background: transparent;">
            <button type="submit" style="width: 38px; height: 30px; border-radius: 999px; background: linear-gradient(135deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 13px;">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    <!-- 3. SECONDARY CATEGORY NAVIGATION STRIP (WHITE BG + PINK PILL BUTTON + PASTEL RAINBOW STRIP) -->
    <div style="background: #ffffff; border-bottom: 1px solid #FCE7F3; position: relative;">
        <div class="shein-wrap" style="max-width: 1440px; margin: 0 auto; padding: 6px 20px; min-height: 48px; display: flex; align-items: center; justify-content: space-between; gap: 14px;">
            <!-- Categories Dropdown Pill Button -->
            <button type="button" class="first-cate" id="sheinCatBtn" onclick="toggleCategoriesMenu()" style="display: flex; align-items: center; justify-content: space-between; gap: 8px; font-weight: 800; font-size: 12.5px; text-transform: uppercase; color: #ffffff; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); padding: 9px 18px; min-width: 240px; border-radius: 999px; border: none; cursor: pointer; flex-shrink: 0; box-shadow: 0 4px 12px rgba(233, 30, 99, 0.25);">
                <span style="display: inline-flex; align-items: center; gap: 8px; color: #ffffff;">
                    <i class="fa-solid fa-bars" style="font-size: 12px;"></i>
                    <span>All Categories</span>
                </span>
                <i class="fa-solid fa-chevron-down" id="sheinCatChevron" style="font-size: 10px; color: #ffffff; transition: transform 0.2s;"></i>
            </button>

            @php
                $navCategories = \App\Models\Category::where('name', '!=', 'General')
                    ->with(['subCategories' => function($q) {
                        $q->orderBy('order_num', 'asc')->orderBy('id', 'asc');
                    }])
                    ->orderBy('order_num', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            @endphp

            <!-- Categories Mega Menu Flyout (2-Tier with Circular Subcategory Thumbnails) -->
            <div id="sheinCategoriesFlyout" style="display: {{ request('show_menu') ? 'block' : 'none' }}; position: absolute; top: 100%; left: 20px; width: 940px; max-width: calc(100vw - 40px); height: 530px; background: #ffffff; box-shadow: 0 18px 45px rgba(233,30,99,0.18); border: 1px solid #FCE7F3; z-index: 1100; border-radius: 0 0 16px 16px; overflow: hidden;">
                <div style="display: flex; height: 100%; width: 100%;">
                    
                    <!-- Left Column: Primary Categories List -->
                    <div class="mega-cat-sidebar" style="width: 220px; flex-shrink: 0; background: #ffffff; border-right: 1px solid #FCE7F3; overflow-y: auto; padding: 6px 0;">
                        @foreach($navCategories as $catIndex => $navCat)
                            @php
                                $isFirst = ($catIndex === 0);
                                $isHot = ($navCat->badge || \Illuminate\Support\Str::contains(strtolower($navCat->name), 'sale'));
                            @endphp
                            <a href="javascript:void(0)" 
                               class="mega-cat-link {{ $isFirst ? 'active' : '' }}" 
                               onmouseenter="showMegaTab('{{ $navCat->id }}', this)" 
                               onclick="showMegaTab('{{ $navCat->id }}', this)" 
                               style="display: flex; align-items: center; justify-content: space-between; padding: 11px 18px; font-size: 13px; font-weight: {{ $isFirst ? '700' : '500' }}; color: {{ ($isFirst || $isHot) ? '#E91E63' : '#1E293B' }}; background: {{ $isFirst ? '#FFF0F6' : 'transparent' }}; text-decoration: none; border-left: 3px solid {{ $isFirst ? '#E91E63' : 'transparent' }};">
                                <span style="display: flex; align-items: center; gap: 6px;">
                                    {{ $navCat->name }}
                                    @if($navCat->badge)
                                        <span style="font-size: 9px; font-weight: 800; background: #E91E63; color: #ffffff; padding: 1px 6px; border-radius: 999px;">{{ $navCat->badge }}</span>
                                    @endif
                                </span>
                                <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: {{ ($isFirst || $isHot) ? '#E91E63' : '#CBD5E1' }};"></i>
                            </a>
                        @endforeach
                    </div>

                    <!-- Right Column: Subcategories Grid Panels -->
                    <div style="flex: 1; overflow-y: auto; padding: 22px 28px; background: #ffffff;">
                        @foreach($navCategories as $catIndex => $navCat)
                            @php
                                $isFirst = ($catIndex === 0);
                                $isHot = ($navCat->badge || \Illuminate\Support\Str::contains(strtolower($navCat->name), 'sale'));
                            @endphp
                            <div id="tab-{{ $navCat->id }}" class="mega-cat-panel" style="display: {{ $isFirst ? 'block' : 'none' }};">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; border-bottom: 1px solid #FCE7F3; padding-bottom: 10px;">
                                    <div style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: {{ $isHot ? '#E91E63' : '#1E293B' }}; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa-solid {{ $isHot ? 'fa-fire' : 'fa-grip' }}" style="font-size: 14px; color: #E91E63;"></i>
                                        <span>{{ $navCat->name }}</span>
                                    </div>
                                    <a href="{{ route('frontend.category', $navCat->slug ?: $navCat->id) }}" style="font-size: 12px; color: #E91E63; text-decoration: none; font-weight: 700;">
                                        View All <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                                    </a>
                                </div>

                                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px 16px;">
                                    @forelse($navCat->subCategories as $subItem)
                                        <a href="{{ route('frontend.category', $navCat->slug ?: $navCat->id) }}?subcategory={{ $subItem->id }}" style="display: flex; flex-direction: column; align-items: center; text-decoration: none; text-align: center;">
                                            <div style="width: 78px; height: 78px; border-radius: 50%; overflow: hidden; background: #FFF5F9; margin-bottom: 8px; border: 2px solid #FCE7F3; transition: transform 0.2s, border-color 0.2s;" onmouseover="this.style.transform='scale(1.06)'; this.style.borderColor='#E91E63';" onmouseout="this.style.transform='scale(1)'; this.style.borderColor='#FCE7F3';">
                                                <img src="{{ $subItem->image_url }}" alt="{{ $subItem->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <span style="font-size: 12px; font-weight: 600; color: #1E293B; line-height: 1.25; max-width: 110px;">{{ $subItem->name }}</span>
                                        </a>
                                    @empty
                                        <div style="grid-column: span 4; text-align: center; color: #94A3B8; padding: 40px 0; font-size: 13px;">
                                            <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block;"></i>
                                            No subcategories available yet
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @php
                $womenCat = $navCategories->first(function($c) {
                    return \Illuminate\Support\Str::contains(strtolower($c->name), 'women');
                });
                $kidsCat = $navCategories->first(function($c) {
                    return \Illuminate\Support\Str::contains(strtolower($c->name), 'kid');
                });
                $womenUrl = $womenCat ? route('frontend.category', $womenCat->slug ?: $womenCat->id) : route('frontend.category', 'women');
                $kidsUrl = $kidsCat ? route('frontend.category', $kidsCat->slug ?: $kidsCat->id) : route('frontend.category', 'kids');
            @endphp

            <!-- Horizontal Scrollable Pastel Navigation Strip -->
            <div style="flex: 1; overflow: hidden; display: flex; align-items: center; position: relative; background: linear-gradient(90deg, #FFF0F6 0%, #FFFBEB 48%, #ECF8FF 100%); border: 1px solid #FCE7F3; border-radius: 999px; padding: 6px 20px;">
                <div class="bs-nav__content-inner" id="categoryNavInner" style="display: flex; align-items: center; gap: 24px; overflow-x: auto; scrollbar-width: none; white-space: nowrap; scroll-behavior: smooth; width: 100%;">
                    <!-- Navigation Links: Home, Shop All, Women, Kids, New Arrivals, Offers, Blog, Contact Us -->
                    <a href="{{ route('frontend.home') }}" style="font-size: 12.5px; font-weight: 800; color: #E91E63; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-house" style="font-size: 12px; color: #E91E63;"></i> Home
                    </a>
                    <a href="{{ route('frontend.category', 'all') }}" style="font-size: 12.5px; font-weight: 700; color: #1E293B; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-star" style="font-size: 12px; color: #F59E0B;"></i> Shop All
                    </a>
                    <a href="{{ $womenUrl }}" style="font-size: 12.5px; font-weight: 700; color: #1E293B; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-bag-shopping" style="font-size: 12px; color: #10B981;"></i> Women
                    </a>
                    <a href="{{ $kidsUrl }}" style="font-size: 12.5px; font-weight: 700; color: #1E293B; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-gift" style="font-size: 12px; color: #0EA5E9;"></i> Kids
                    </a>
                    <a href="{{ route('frontend.category', 'new-in') }}" style="font-size: 12.5px; font-weight: 800; color: #1E293B; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-sparkles" style="font-size: 12px; color: #8B5CF6;"></i> New Arrivals
                    </a>
                    <a href="{{ route('frontend.category', 'sale') }}" style="font-size: 12.5px; font-weight: 800; color: #E91E63; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px; animation: salePulse 1.5s ease-in-out infinite;">
                        <i class="fa-solid fa-tag" style="font-size: 12px; color: #F97316;"></i> Offers
                    </a>

                    <span style="color: #CBD5E1; font-size: 11px; flex-shrink: 0;">|</span>

                    <!-- Blog & Contact Links -->
                    <a href="{{ url('/blog') }}" style="font-size: 12.5px; font-weight: 700; color: #1E293B; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-circle-info" style="font-size: 12px; color: #0284C7;"></i> Blog
                    </a>
                    <a href="{{ url('/contact') }}" style="font-size: 12.5px; font-weight: 700; color: #1E293B; text-decoration: none; padding: 2px 0; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-headset" style="font-size: 12px; color: #6366F1;"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- MOBILE SLIDE-OUT NAVIGATION MENU -->
<div class="mobile-nav-overlay" id="mobileNavOverlay" onclick="toggleMobileMenu()" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(30,41,59,0.55); z-index: 2000;"></div>
<div class="mobile-nav-drawer" id="mobileNavDrawer" style="position: fixed; top: 0; left: -320px; width: 300px; max-width: 85vw; height: 100vh; background: #ffffff; z-index: 2001; transition: left 0.35s cubic-bezier(0.16, 1, 0.3, 1); overflow-y: auto; box-shadow: 5px 0 25px rgba(233,30,99,0.18);">
    <!-- Mobile Menu Header -->
    <div style="background: linear-gradient(135deg, #FF1E74 0%, #D80B65 55%, #7C3AED 100%); color: #ffffff; padding: 20px 16px; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-regular fa-user" style="font-size: 28px;"></i>
            <div>
                @if(session()->has('customer_auth'))
                    <div style="font-size: 14px; font-weight: 800;">Hi, {{ explode(' ', session('customer_auth.name'))[0] }}</div>
                    <a href="{{ route('frontend.account') }}" style="font-size: 11px; color: #FEF08A; text-decoration: underline;">View Account Dashboard</a>
                @else
                    <div style="font-size: 14px; font-weight: 800;">Welcome!</div>
                    <a href="{{ route('frontend.login') }}" style="font-size: 11px; color: #FFF0F6; text-decoration: underline;">Sign In / Register</a>
                @endif
            </div>
        </div>
        <button onclick="toggleMobileMenu()" style="background: none; border: none; color: #ffffff; font-size: 20px; cursor: pointer;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Mobile Nav Links -->
    <div style="padding: 8px 0;">
        <a href="{{ route('frontend.home') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 700; color: #E91E63; border-bottom: 1px solid #FCE7F3; text-decoration: none;">
            <i class="fa-solid fa-house" style="width: 20px; text-align: center; color: #E91E63;"></i> Home
        </a>
        <a href="{{ route('frontend.category', 'all') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-solid fa-store" style="width: 20px; text-align: center; color: #F59E0B;"></i> Shop All
        </a>
        <a href="{{ $womenUrl }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-solid fa-bag-shopping" style="width: 20px; text-align: center; color: #10B981;"></i> Women
        </a>
        <a href="{{ $kidsUrl }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-solid fa-gift" style="width: 20px; text-align: center; color: #0EA5E9;"></i> Kids
        </a>
        <a href="{{ route('frontend.category', 'new-in') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 700; color: #8B5CF6; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-solid fa-sparkles" style="width: 20px; text-align: center;"></i> New Arrivals
        </a>
        <a href="{{ route('frontend.category', 'sale') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 800; color: #E91E63; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-solid fa-tags" style="width: 20px; text-align: center; color: #F97316;"></i> Offers
        </a>

        <!-- Divider -->
        <div style="padding: 8px 20px; font-size: 10px; font-weight: 800; color: #E91E63; text-transform: uppercase; letter-spacing: 1px; background: #FFF5F9;">Categories</div>

        @foreach($navCategories as $cat)
            <a href="{{ route('frontend.category', $cat->slug ?: $cat->id) }}" class="mobile-nav-link" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 20px; font-size: 13px; font-weight: 500; color: #1E293B; border-bottom: 1px solid #f5f5f5; text-decoration: none;">
                <span>{{ $cat->name }}</span>
                @if($cat->badge)
                    <span style="font-size: 9px; font-weight: 800; background: #E91E63; color: #fff; padding: 1px 6px; border-radius: 999px;">{{ $cat->badge }}</span>
                @else
                    <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: #CBD5E1;"></i>
                @endif
            </a>
        @endforeach

        <!-- Divider -->
        <div style="padding: 8px 20px; font-size: 10px; font-weight: 800; color: #E91E63; text-transform: uppercase; letter-spacing: 1px; background: #FFF5F9;">More</div>

        <a href="{{ url('/blog') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-regular fa-newspaper" style="width: 20px; text-align: center; color: #0284C7;"></i> Blog
        </a>
        <a href="{{ url('/contact') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-solid fa-headset" style="width: 20px; text-align: center; color: #6366F1;"></i> Contact Us
        </a>
        <a href="{{ route('frontend.track_order') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 700; color: #0284c7; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-solid fa-truck-fast" style="width: 20px; text-align: center; color: #0284c7;"></i> Track Order
        </a>
        <a href="{{ route('frontend.wishlist') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-regular fa-heart" style="width: 20px; text-align: center; color: #E91E63;"></i> My Wishlist
        </a>
        <a href="{{ route('frontend.login') }}" class="mobile-nav-link" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; text-decoration: none;">
            <i class="fa-regular fa-user" style="width: 20px; text-align: center; color: #8B5CF6;"></i> My Account
        </a>
        <div class="mobile-nav-link" onclick="openCartDrawer(); toggleMobileMenu();" style="display: flex; align-items: center; gap: 12px; padding: 13px 20px; font-size: 14px; font-weight: 600; color: #1E293B; border-bottom: 1px solid #f2f2f2; cursor: pointer;">
            <i class="fa-solid fa-bag-shopping" style="width: 20px; text-align: center; color: #F59E0B;"></i> Shopping Cart
        </div>
    </div>
</div>

<style>
    @media (max-width: 1024px) {
        .header-contact-desktop { display: none !important; }
    }
    @media (max-width: 900px) {
        .mobile-hamburger-btn { display: flex !important; }
        .desktop-search-container { display: none !important; }
        .mobile-search-row { display: block !important; }
        .first-cate { font-size: 11px !important; padding: 6px 12px !important; min-width: auto !important; }
        .top-delivery-label, .top-social-icons, .top-auth-link { display: none !important; }
        .shein-top-ticker { justify-content: center !important; gap: 16px; }
        .mm-brand-icon-wrap { width: 38px !important; height: 38px !important; }
        .mm-brand-logo-img { max-height: 34px !important; max-width: 120px !important; }
        .mm-brand-title-text { font-size: 15px !important; }
        .mm-brand-sub-text { font-size: 9px !important; }
        .mm-brand-lockup { gap: 7px !important; }
    }
    .mobile-nav-link:hover { background: #FFF5F9; color: #E91E63 !important; }
    @keyframes salePulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.72; }
    }
</style>

<script>
function toggleMobileMenu() {
    const drawer = document.getElementById('mobileNavDrawer');
    const overlay = document.getElementById('mobileNavOverlay');
    const icon = document.getElementById('hamburgerIcon');
    const isOpen = drawer.style.left === '0px';

    if (isOpen) {
        drawer.style.left = '-320px';
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    } else {
        drawer.style.left = '0px';
        overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}
</script>