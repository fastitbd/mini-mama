@extends('frontend.layouts.master')

@section('title', 'Shop The Latest Styles | Fashion Clothes for Women, Men & Kids Online | ' . (get_setting('com_name') ?: 'Mini Mama'))

@section('content')

    <!-- ========================================================
         1. TOP SHOWCASE ROW: LEFT CATEGORIES SIDEBAR + HERO BANNER
         ======================================================== -->
    @php
        $sidebarCategories = \App\Models\Category::where('name', '!=', 'General')
            ->with(['subCategories' => function($q) {
                $q->orderBy('order_num', 'asc')->orderBy('id', 'asc');
            }])
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $heroBanners = \App\Models\Banner::where('status', 1)
            ->where(function($q) {
                $q->whereNull('banner_type')
                  ->orWhereIn('banner_type', ['slider', 'image', 'trend', 'promo']);
            })
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $sidebarPromoBanner = \App\Models\Banner::where('status', 1)
            ->where('banner_type', 'sidebar')
            ->orderBy('order_num', 'asc')
            ->first();

        $mmPastelHeroBg = 'linear-gradient(125deg, #FFF7CC 0%, #FFE4F2 38%, #E0F2FE 76%, #FCE7F3 100%)';
    @endphp

    <div class="shein-wrap" style="max-width: 1440px; margin: 14px auto 0; padding: 0 16px;">
        <div class="mm-hero-grid" style="display: grid; grid-template-columns: 240px minmax(0, 1fr); gap: 18px; align-items: stretch;">
            
            <!-- LEFT: DYNAMIC VERTICAL CATEGORIES SIDEBAR + CIRCULAR SUBCATEGORIES FLYOUT -->
            <div class="mm-sidebar-hover-zone" style="position: relative; z-index: 60;" onmouseleave="hideHeroSubcatsDelayed()" onmouseenter="cancelHideHeroSubcats()">
                <aside class="mm-hero-cats-sidebar" style="background: #ffffff; border: 1.5px solid #FCE7F3; border-radius: 16px; box-shadow: 0 4px 18px rgba(233,30,99,0.06); padding: 8px 0; height: 370px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden;">
                    <div class="mm-sidebar-cat-scroll" style="display: flex; flex-direction: column; flex: 1; overflow-y: auto; scrollbar-width: none;">
                        @foreach($sidebarCategories as $sCat)
                            @php
                                $sIsHot = ($sCat->badge || \Illuminate\Support\Str::contains(strtolower($sCat->name), 'sale'));
                            @endphp
                            <a href="{{ route('frontend.category', $sCat->slug ?: $sCat->id) }}" 
                               class="mm-sidebar-cat-item" 
                               onmouseenter="showHeroSubcats('{{ $sCat->id }}', this)"
                               style="display: flex; align-items: center; justify-content: space-between; padding: 7.5px 14px; text-decoration: none; color: {{ $sIsHot ? '#E91E63' : '#1E293B' }}; font-size: 12.5px; font-weight: 600; transition: all 0.15s; border-bottom: 1px solid #FFF5F9; border-left: 3px solid transparent; flex-shrink: 0;">
                                <span style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                                    <span style="width: 26px; height: 26px; border-radius: 50%; background: #FFF0F6; border: 1px solid #FCE7F3; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        @if(!empty($sCat->image))
                                            <img src="{{ $sCat->image_url }}" alt="{{ $sCat->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="fa-solid fa-tag" style="font-size: 11px; color: #E91E63;"></i>
                                        @endif
                                    </span>
                                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $sCat->name }}</span>
                                    @if($sCat->badge)
                                        <span style="font-size: 9px; font-weight: 800; background: #E91E63; color: #fff; padding: 1px 5px; border-radius: 999px;">{{ $sCat->badge }}</span>
                                    @endif
                                </span>
                                <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: #94A3B8; flex-shrink: 0;"></i>
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('frontend.category', 'all') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px 4px; font-size: 11.5px; font-weight: 800; color: #E91E63; text-decoration: none; border-top: 1px solid #FFF0F6; background: #ffffff; flex-shrink: 0;">
                        <span>All Categories</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                    </a>
                </aside>

                <!-- Floating Right-Hand Subcategories Circular Grid Panel -->
                <div id="mmSidebarFlyoutPanel" class="mm-sidebar-flyout" onmouseenter="cancelHideHeroSubcats()" onmouseleave="hideHeroSubcatsDelayed()" style="display: none; position: absolute; top: 0; left: calc(100% + 12px); width: 700px; max-width: calc(100vw - 295px); min-height: 370px; max-height: 490px; overflow-y: auto; background: #ffffff; border: 1.5px solid #FCE7F3; border-radius: 16px; padding: 20px 26px; box-shadow: 0 18px 45px rgba(233,30,99,0.18); z-index: 120;">
                    @foreach($sidebarCategories as $sCat)
                        @php
                            $sIsHot = ($sCat->badge || \Illuminate\Support\Str::contains(strtolower($sCat->name), 'sale'));
                        @endphp
                        <div id="hero-subtab-{{ $sCat->id }}" class="hero-subcat-panel" style="display: none;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; border-bottom: 1px solid #FCE7F3; padding-bottom: 10px;">
                                <div style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: {{ $sIsHot ? '#E91E63' : '#1E293B' }}; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fa-solid {{ $sIsHot ? 'fa-fire' : 'fa-grip' }}" style="font-size: 14px; color: #E91E63;"></i>
                                    <span>{{ $sCat->name }}</span>
                                </div>
                                <a href="{{ route('frontend.category', $sCat->slug ?: $sCat->id) }}" style="font-size: 12px; color: #E91E63; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                    View All <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                                </a>
                            </div>

                            @if($sCat->subCategories->isNotEmpty())
                                <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 22px 16px;">
                                    @foreach($sCat->subCategories as $subItem)
                                        <a href="{{ route('frontend.category', $sCat->slug ?: $sCat->id) }}?subcategory={{ $subItem->id }}" style="display: flex; flex-direction: column; align-items: center; text-decoration: none; text-align: center; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                                            <div style="width: 76px; height: 76px; border-radius: 50%; overflow: hidden; background: #FFF5F9; margin-bottom: 8px; border: 2px solid #FCE7F3; box-shadow: 0 3px 10px rgba(233,30,99,0.08); transition: transform 0.2s, border-color 0.2s;" onmouseover="this.style.transform='scale(1.06)'; this.style.borderColor='#E91E63';" onmouseout="this.style.transform='scale(1)'; this.style.borderColor='#FCE7F3';">
                                                <img src="{{ $subItem->image_url }}" alt="{{ $subItem->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <span style="font-size: 12px; font-weight: 600; color: #1E293B; line-height: 1.25; max-width: 115px;">{{ $subItem->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div style="text-align: center; padding: 65px 20px;">
                                    <div style="width: 74px; height: 74px; border-radius: 50%; background: #FFF0F6; border: 2px solid #FCE7F3; margin: 0 auto 14px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                        @if(!empty($sCat->image))
                                            <img src="{{ $sCat->image_url }}" alt="{{ $sCat->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="fa-solid fa-sparkles" style="font-size: 24px; color: #E91E63;"></i>
                                        @endif
                                    </div>
                                    <div style="font-size: 14px; font-weight: 800; color: #1E293B; margin-bottom: 6px;">Explore {{ $sCat->name }}</div>
                                    <p style="font-size: 12px; color: #64748B; margin: 0 0 16px;">Browse all curated products inside {{ $sCat->name }}</p>
                                    <a href="{{ route('frontend.category', $sCat->slug ?: $sCat->id) }}" style="background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; font-size: 12px; font-weight: 800; padding: 9px 22px; border-radius: 999px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                        Shop {{ $sCat->name }} <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT: HERO BANNER CAROUSEL -->
            <div class="cccx-comp-container home-index__ccc-content home-index__1" id="main" role="main" data-v-49c16825 style="min-width: 0;">
                <div class="new-h1-carousel mm-hero-carousel" style="--crop-img-fit:cover; margin: 0 !important; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(233,30,99,0.09); border: 1.5px solid #FCE7F3; height: 100%;">
                    <swiper-container navigation="true" pagination="true" loop="true" autoplay-delay="4500" class="new-h1-carousel__swiper-container" style="height: 100%;">
                        @forelse($heroBanners as $banner)
                            @php
                                $rawBg = strtolower(trim($banner->bg_color ?? ''));
                                $usePastelBg = empty($rawBg) || in_array($rawBg, ['#111', '#111111', '#000', '#000000', '#222', '#222222']);
                                $resolvedHeroBg = $usePastelBg ? $mmPastelHeroBg : $banner->bg_color;
                            @endphp
                            <swiper-slide class="new-h1-carousel__swiper-slide home-a11y-focus__overflow" role="link" tabindex="0" aria-label="{{ $banner->title ?: 'Banner' }}">
                                @if(($banner->banner_type == 'image' || (empty($banner->title) && empty($banner->subtitle))) && $banner->image)
                                    <div class="new-trends-frame hero-graphic-banner" style="--new-trends-frame-max-height:375px; height: 370px; max-height: 375px; min-height: 220px; background: {{ $usePastelBg ? '#FFF9FC' : $resolvedHeroBg }}; overflow:hidden; border-radius:16px; position:relative; display:flex; align-items:center; justify-content:center;">
                                        <div style="position: absolute; inset: -20px; background-image: url('{{ $banner->image_url }}'); background-size: cover; background-position: center; filter: blur(24px) saturate(1.25); opacity: 0.35; z-index: 1; pointer-events: none;"></div>
                                        <a href="{{ $banner->btn_url ?: route('frontend.category', 'all') }}" style="position: relative; z-index: 2; display:flex; align-items:center; justify-content:center; width:100%; height:100%; text-decoration: none;">
                                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'Banner' }}" style="max-width:100%; max-height:100%; width:100%; height:100%; object-fit:contain; display:block;">
                                        </a>
                                    </div>
                                @else
                                    <div class="new-trends-frame" style="--new-trends-frame-max-height:375px; height: 370px; min-height: 240px; background: {{ $resolvedHeroBg }}; border-radius: 16px; overflow: hidden;">
                                        @if($banner->image)
                                        <div class="new-trends-frame__bg not-fsp-element">
                                            <div class="base-img new-trends-frame__bg_product-mask">
                                                <a href="{{ $banner->btn_url ?: route('frontend.category', 'all') }}" style="padding-bottom:100.00%;" class="base-img__href" aria-hidden="true" tabindex="-1">
                                                    <img style="object-position:initial;" class="base-img__initial fsp__h1-carousel-trends-product-mask base-img__inner fsp-element" src="{{ $banner->image_url }}" alt="{{ $banner->title }}" fetchpriority="auto">
                                                </a>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="new-trends-frame__main-content">
                                            <div class="new-trends-frame__content" style="width: 100% !important; max-width: 600px; padding-left: {{ $banner->image ? '40px' : '50px' }};">
                                                <div style="background: rgba(255,255,255,0.88); backdrop-filter: blur(8px); padding: 22px 28px; border-radius: 18px; display: inline-block; box-shadow: 0 8px 25px rgba(233,30,99,0.12); border: 1px solid #FCE7F3; max-width: 540px;">
                                                    <span style="background: linear-gradient(90deg, #FF1E74 0%, #FF6B35 100%); color: #ffffff; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 999px; text-transform: uppercase; letter-spacing: 0.8px; display: inline-block; margin-bottom: 10px;">SEASON SPECIAL</span>
                                                    @if($banner->title)
                                                        <div style="font-size: 32px; font-weight: 900; color: #E91E63; letter-spacing: 0.6px; text-transform: uppercase; line-height: 1.1;">
                                                            {{ $banner->title }}
                                                        </div>
                                                    @endif
                                                    @if($banner->subtitle)
                                                        <div style="font-size: 14px; font-weight: 700; color: #1E293B; margin: 8px 0 18px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                            {{ $banner->subtitle }}
                                                        </div>
                                                    @endif
                                                    <a href="{{ $banner->btn_url ?: route('frontend.category', 'all') }}" style="background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #fff; font-size: 13px; font-weight: 800; padding: 11px 28px; border-radius: 999px; display: inline-flex; align-items: center; gap: 8px; text-transform: uppercase; letter-spacing: 0.5px; text-decoration: none; box-shadow: 0 4px 15px rgba(233,30,99,0.35); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                                        <span>{{ $banner->btn_text ?: 'Shop Now' }}</span>
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </swiper-slide>
                        @empty
                            <swiper-slide class="new-h1-carousel__swiper-slide home-a11y-focus__overflow" role="link" tabindex="0" aria-label="MEGA SALE">
                                <div class="new-trends-frame" style="--new-trends-frame-max-height:375px; height: 370px; min-height: 240px; background: {{ $mmPastelHeroBg }}; border-radius: 16px; overflow: hidden;">
                                    <div class="new-trends-frame__main-content">
                                        <div class="new-trends-frame__content" style="width: 100% !important; max-width: 600px; padding-left:50px;">
                                            <div style="background: rgba(255,255,255,0.88); backdrop-filter: blur(8px); padding: 24px 32px; border-radius: 18px; display: inline-block; box-shadow: 0 8px 25px rgba(233,30,99,0.12); border: 1px solid #FCE7F3;">
                                                <span style="background: linear-gradient(90deg, #FF1E74 0%, #F59E0B 100%); color: #ffffff; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 999px; text-transform: uppercase; letter-spacing: 0.8px; display: inline-block; margin-bottom: 10px;">WELCOME TO MINI &amp; MAMA</span>
                                                <div style="font-size:38px; font-weight:900; color:#E91E63; letter-spacing:1px; text-transform:uppercase; line-height:1;">HAPPINESS MATTERS</div>
                                                <div style="font-size:15px; font-weight:700; color:#1E293B; margin:8px 0 18px; text-transform:uppercase; letter-spacing:0.6px;">FASHION • ACCESSORIES • GIFTS • MORE</div>
                                                <a href="{{ route('frontend.category', 'sale') }}" style="background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color:#fff; font-size:13px; font-weight:800; padding:11px 28px; border-radius:999px; display:inline-flex; align-items:center; gap:8px; text-transform:uppercase; letter-spacing:0.5px; box-shadow: 0 4px 15px rgba(233,30,99,0.35);">
                                                    <span>Shop Now</span>
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </swiper-slide>
                        @endforelse
                    </swiper-container>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================
         2. TRUST BADGES BAR + GET SPECIAL OFFERS NEWSLETTER
         ======================================================== -->
    <div class="shein-wrap" style="max-width: 1440px; margin: 16px auto 0; padding: 0 16px;">
        <div class="mm-trust-news-grid" style="display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 16px; align-items: stretch;">
            
            <!-- LEFT: 4 TRUST BADGES BAR -->
            <div class="mm-trust-bar-card" style="background: #ffffff; border: 1.5px solid #FCE7F3; border-radius: 16px; padding: 14px 20px; box-shadow: 0 4px 16px rgba(233,30,99,0.05); display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; align-items: center;">
                <div style="display: flex; align-items: center; gap: 11px;">
                    <div style="width: 42px; height: 42px; border-radius: 50%; background: #FCE7F3; color: #E91E63; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #1E293B; line-height: 1.2;">Fast Delivery</div>
                        <div style="font-size: 11px; color: #64748B;">Across Bangladesh</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 11px;">
                    <div style="width: 42px; height: 42px; border-radius: 50%; background: #DCFCE7; color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #1E293B; line-height: 1.2;">Secure Payment</div>
                        <div style="font-size: 11px; color: #64748B;">100% Safe</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 11px;">
                    <div style="width: 42px; height: 42px; border-radius: 50%; background: #F3E8FF; color: #8B5CF6; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fa-solid fa-rotate-left"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #1E293B; line-height: 1.2;">Easy Return</div>
                        <div style="font-size: 11px; color: #64748B;">Within 20 Days</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 11px;">
                    <div style="width: 42px; height: 42px; border-radius: 50%; background: #FEF3C7; color: #F59E0B; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #1E293B; line-height: 1.2;">Dedicated Support</div>
                        <div style="font-size: 11px; color: #64748B;">9AM - 10PM</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: COMPACT NEWSLETTER BOX -->
            <div class="mm-compact-newsletter" style="background: linear-gradient(135deg, #FFD54F 0%, #FFB74D 38%, #FF80AB 82%, #EC407A 100%); border-radius: 16px; padding: 12px 16px; box-shadow: 0 4px 16px rgba(233,30,99,0.12); display: flex; flex-direction: column; justify-content: center; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 34px; height: 34px; border-radius: 10px; background: rgba(255,255,255,0.88); display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                        🎁
                    </div>
                    <div style="line-height: 1.15;">
                        <div style="font-size: 13.5px; font-weight: 900; color: #1E293B;">Get Special Offers</div>
                        <div style="font-size: 11px; color: #334155; font-weight: 600;">Subscribe to our newsletter</div>
                    </div>
                </div>
                <form onsubmit="event.preventDefault(); const inp = this.querySelector('input'); if(inp.value){ showToast('🎉 Subscribed! Promo code NEW15 unlocked!'); this.reset(); }" style="display: flex; align-items: center; height: 34px; background: #ffffff; border-radius: 999px; overflow: hidden; padding-right: 3px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <input type="email" placeholder="Your Email Address" required style="flex: 1; height: 100%; border: none; outline: none; padding: 0 14px; font-size: 12px; color: #1E293B; background: transparent;">
                    <button type="submit" aria-label="Subscribe" style="width: 36px; height: 28px; border-radius: 999px; background: #D80B65; color: #ffffff; border: none; display: flex; align-items: center; justify-content: center; font-size: 12px; cursor: pointer; flex-shrink: 0;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- ========================================================
         3. LEFT PROMO BANNER (UP TO 50% OFF) + RIGHT BEST SELLERS
         ======================================================== -->
    <section style="max-width: 1440px; margin: 22px auto 0; padding: 0 16px;">
        <div class="mm-bestseller-split-grid" style="display: grid; grid-template-columns: 240px minmax(0, 1fr); gap: 18px; align-items: stretch;">
            
            <!-- LEFT: UP TO 50% OFF SIDEBAR PROMO BANNER -->
            @if($sidebarPromoBanner && $sidebarPromoBanner->image)
                <a href="{{ $sidebarPromoBanner->btn_url ?: route('frontend.category', 'sale') }}" class="mm-promo-side-card" style="border-radius: 16px; overflow: hidden; display: block; box-shadow: 0 8px 24px rgba(233,30,99,0.16); border: 1.5px solid #FCE7F3; min-height: 290px;">
                    <img src="{{ $sidebarPromoBanner->image_url }}" alt="{{ $sidebarPromoBanner->title ?: 'Special Offer' }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </a>
            @else
                @php
                    $sbBg = ($sidebarPromoBanner && !empty($sidebarPromoBanner->bg_color)) ? $sidebarPromoBanner->bg_color : 'linear-gradient(145deg, #FACC15 0%, #FB923C 32%, #EC4899 68%, #0EA5E9 100%)';
                    $sbTitle = ($sidebarPromoBanner && !empty($sidebarPromoBanner->title)) ? $sidebarPromoBanner->title : '50%';
                    $sbSubTop = ($sidebarPromoBanner && !empty($sidebarPromoBanner->subtitle)) ? $sidebarPromoBanner->subtitle : 'Up to';
                    $sbBtn = ($sidebarPromoBanner && !empty($sidebarPromoBanner->btn_text)) ? $sidebarPromoBanner->btn_text : 'Shop Now';
                    $sbUrl = ($sidebarPromoBanner && !empty($sidebarPromoBanner->btn_url)) ? $sidebarPromoBanner->btn_url : route('frontend.category', 'sale');
                @endphp
                <a href="{{ $sbUrl }}" class="mm-promo-side-card" style="background: {{ $sbBg }}; border-radius: 16px; padding: 24px 16px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; position: relative; overflow: hidden; text-decoration: none; box-shadow: 0 8px 24px rgba(233,30,99,0.22); min-height: 290px;">
                    <div style="position: absolute; top: -25px; left: -25px; width: 90px; height: 90px; border-radius: 50%; background: rgba(255,255,255,0.18);"></div>
                    <div style="position: absolute; bottom: -25px; right: -25px; width: 100px; height: 100px; border-radius: 50%; background: rgba(255,255,255,0.16);"></div>
                    <span style="position: relative; z-index: 2; font-size: 20px; margin-bottom: 4px;">🎀</span>
                    <div style="position: relative; z-index: 2;">
                        <div style="font-size: 22px; font-weight: 800; color: #ffffff; text-shadow: 0 2px 6px rgba(0,0,0,0.22); line-height: 1.1;">{{ $sbSubTop }}</div>
                        <div style="font-size: 54px; font-weight: 900; color: #FEF08A; text-shadow: 0 3px 10px rgba(0,0,0,0.25); line-height: 1; margin: 4px 0;">{{ $sbTitle }}</div>
                        <div style="font-size: 28px; font-weight: 900; color: #ffffff; text-shadow: 0 2px 6px rgba(0,0,0,0.22); line-height: 1.05; letter-spacing: 1px;">OFF</div>
                    </div>
                    <span style="position: relative; z-index: 2; margin-top: 16px; background: #FDE047; color: #1E293B; font-size: 12.5px; font-weight: 900; padding: 9px 22px; border-radius: 999px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.18);">
                        {{ $sbBtn }} <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                    </span>
                </a>
            @endif

            <!-- RIGHT: BEST SELLERS HEADER + 5 PRODUCT CARDS -->
            <div style="min-width: 0; display: flex; flex-direction: column; justify-content: space-between;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 10px;">
                    <h2 style="font-size: 20px; font-weight: 900; color: #1E293B; letter-spacing: 0.3px; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span style="color: #F59E0B;">⭐</span> Best Sellers
                    </h2>
                    <a href="{{ route('frontend.category', 'best-sellers') }}" style="font-size: 12px; font-weight: 700; color: #1E293B; background: #ffffff; border: 1.5px solid #FBCFE8; padding: 5px 14px; border-radius: 999px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 6px rgba(233,30,99,0.06);">
                        View All <i class="fa-solid fa-arrow-right" style="font-size: 10px; color: #E91E63;"></i>
                    </a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px;" class="shein-card-grid mm-bestsellers-cards">
                    @foreach($bestSellers->take(5) as $rank => $bItem)
                        @php
                            $cItem = [
                                'id' => $bItem->id,
                                'name' => $bItem->name,
                                'price' => (float)$bItem->selling_price,
                                'image' => $bItem->image_url,
                            ];
                        @endphp
                        <div style="display: flex; flex-direction: column; background: #ffffff; border: 1px solid #F3E8F0; border-radius: 14px; padding: 10px; box-shadow: 0 3px 12px rgba(233,30,99,0.05); overflow: hidden; position: relative; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(233,30,99,0.12)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 3px 12px rgba(233,30,99,0.05)';">
                            <div style="position: relative; width: 100%; aspect-ratio: 1/1; border-radius: 10px; overflow: hidden; background: #FFF9FC; cursor: pointer;" onclick="window.location='{{ route('frontend.product', $bItem->id) }}'">
                                <img src="{{ $bItem->image_url }}" alt="{{ $bItem->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                                <button type="button" class="shein-heart-btn" data-id="{{ $bItem->id }}" onclick="event.stopPropagation(); toggleWishlist({{ json_encode($cItem) }})" style="width: 28px; height: 28px; top: 6px; right: 6px; font-size: 13px;"><i class="fa-regular fa-heart"></i></button>
                            </div>
                            <div style="padding: 8px 2px 2px; display: flex; flex-direction: column; flex: 1; justify-content: space-between;">
                                <a href="{{ route('frontend.product', $bItem->id) }}" style="font-size: 12px; font-weight: 600; color: #1E293B; text-decoration: none; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $bItem->name }}
                                </a>
                                <div style="margin-top: 6px;">
                                    <div style="font-size: 15px; font-weight: 900; color: #E91E63; margin-bottom: 8px;">
                                        <span style="font-size: 12px;">৳</span> {{ number_format($bItem->selling_price, 0) }}
                                    </div>
                                    <button type="button" onclick="addToBag({{ json_encode($cItem) }})" style="width: 100%; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; font-size: 11px; font-weight: 800; padding: 7px 8px; border-radius: 999px; border: none; display: flex; align-items: center; justify-content: center; gap: 5px; cursor: pointer; box-shadow: 0 3px 10px rgba(233,30,99,0.2);" title="Add to Cart">
                                        <i class="fa-solid fa-cart-shopping" style="font-size: 11px;"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    <!-- ========================================================
         4. PROMOTIONAL ANNOUNCEMENT BAR (FLASH SALE TICKER)
         ======================================================== -->
    <div style="max-width: 1440px; margin: 28px auto 0; padding: 0 16px;">
        <div style="background: linear-gradient(90deg, #FF1E74 0%, #FF6B35 50%, #F59E0B 100%); color: #ffffff; padding: 11px 18px; border-radius: 14px; text-align: center; font-size: 13px; font-weight: 700; letter-spacing: 0.4px; box-shadow: 0 4px 14px rgba(233,30,99,0.18);">
            <div style="display: flex; align-items: center; justify-content: center; gap: 14px; flex-wrap: wrap;">
                <span style="background: #ffffff; color: #E91E63; font-size: 11px; font-weight: 900; padding: 3px 10px; border-radius: 999px; text-transform: uppercase;">LIMITED TIME</span>
                <span style="text-shadow: 0 1px 2px rgba(0,0,0,0.15);">✨ <strong>FLASH SALE:</strong> UP TO 85% OFF EVERYTHING + EXTRA 15% OFF USE CODE: <strong>NEW15</strong></span>
                <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.22); border: 1px solid rgba(255,255,255,0.35); padding: 3px 10px; border-radius: 999px; font-size: 11px; font-family: monospace;">
                    <i class="fa-regular fa-clock"></i>
                    <span id="homePromoCountdown">08 : 45 : 12</span>
                </div>
                <a href="{{ route('frontend.category', 'sale') }}" style="background: #ffffff; color: #E91E63; padding: 5px 16px; border-radius: 999px; font-size: 11px; font-weight: 800; text-transform: uppercase; text-decoration: none; margin-left: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.12);">SHOP SALE →</a>
            </div>
        </div>
    </div>

    <!-- ========================================================
         4. SPECIAL OFFERS / FLASH SALE & SUPER DEALS
         ======================================================== -->
    <div class="shein-container" style="max-width: 1440px; margin: 26px auto 0; padding: 0 16px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <h2 style="font-size: 20px; font-weight: 900; text-transform: uppercase; color: #1E293B; letter-spacing: 0.5px; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-bolt" style="color: #E91E63;"></i> Special Offers & Flash Deals
                </h2>
                <div style="display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(90deg, #FF1E74 0%, #FF6B35 100%); color: #ffffff; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 800; box-shadow: 0 3px 10px rgba(233,30,99,0.22);">
                    <span>ENDS IN:</span>
                    <span id="flashTimer" style="color: #FEF08A;">04:18:36</span>
                </div>
            </div>
            <a href="{{ route('frontend.category', 'sale') }}" style="font-size: 12px; font-weight: 700; color: #E91E63; background: #FFF0F6; border: 1px solid #FBCFE8; padding: 5px 14px; border-radius: 999px; text-decoration: none;">
                View All Deals <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
            </a>
        </div>

        <div class="super-deals-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
            {{-- Left Block: SuperDeals --}}
            <div style="background: linear-gradient(180deg, #FFFFFF 0%, #FFF7FB 100%); border-radius: 16px; padding: 16px 18px; box-shadow: 0 4px 16px rgba(233,30,99,0.06); border: 1.5px solid #FCE7F3;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span style="font-size: 17px; font-weight: 900; font-style: italic; color: #1E293B;">
                        💖 {{ $storeSections['super_deals']->name ?? 'SuperDeals' }}
                    </span>
                    <span style="font-size: 10px; font-weight: 800; background: #FFF0F6; color: #E91E63; border: 1px solid #FBCFE8; padding: 3px 10px; border-radius: 999px;">UP TO 70% OFF</span>
                </div>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                    @foreach($superDeals->take(3) as $sd)
                        <div class="super-deal-card" onclick="window.location='{{ route('frontend.product', $sd->id) }}'" style="cursor: pointer; display: flex; flex-direction: column; background: #ffffff; padding: 6px; border-radius: 12px; border: 1px solid #FCE7F3;">
                            <div style="position: relative; width: 100%; aspect-ratio: 3/4; border-radius: 8px; overflow: hidden; background: #FFF9FC;">
                                <img src="{{ $sd->image_url }}" alt="{{ $sd->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
                                <span style="position: absolute; top: 6px; left: 6px; background: linear-gradient(90deg, #FF1E74, #FF6B35); color: #ffffff; font-size: 9px; font-weight: 800; padding: 2px 7px; border-radius: 999px;">
                                    {{ $sd->badge ?: 'HOT' }}
                                </span>
                            </div>
                            <div style="margin-top: 7px; padding: 0 2px;">
                                <div style="color: #E91E63; font-size: 15px; font-weight: 900; line-height: 1.1;">
                                    <span style="font-size: 12px; font-weight: 800; margin-right: 1px;">৳</span>{{ number_format($sd->selling_price, 2) }}
                                </div>
                                <div style="color: #94A3B8; font-size: 10px; text-decoration: line-through;">
                                    ৳ {{ number_format($sd->dis_selling_price ?: $sd->selling_price * 1.4, 2) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right Block: Top Trends Deals --}}
            <div style="background: linear-gradient(180deg, #FFFFFF 0%, #F5FBFF 100%); border-radius: 16px; padding: 16px 18px; box-shadow: 0 4px 16px rgba(14,165,233,0.06); border: 1.5px solid #E0F2FE;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span style="font-size: 17px; font-weight: 900; font-style: italic; color: #1E293B;">
                        ✨ {{ $storeSections['trends']->name ?? 'Top Trending Deals' }}
                    </span>
                    <span style="font-size: 10px; font-weight: 800; background: #F3E8FF; color: #7C3AED; border: 1px solid #DDD6FE; padding: 3px 10px; border-radius: 999px;">TRENDING</span>
                </div>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                    @foreach($trends->take(3) as $tr)
                        <div class="trend-deal-card" onclick="window.location='{{ route('frontend.product', $tr->id) }}'" style="cursor: pointer; display: flex; flex-direction: column; background: #ffffff; padding: 6px; border-radius: 12px; border: 1px solid #E0F2FE;">
                            <div style="position: relative; width: 100%; aspect-ratio: 3/4; border-radius: 8px; overflow: hidden; background: #F8FAFC;">
                                <img src="{{ $tr->image_url }}" alt="{{ $tr->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
                                <span style="position: absolute; top: 6px; left: 6px; background: linear-gradient(90deg, #8B5CF6, #0EA5E9); color: #ffffff; font-size: 9px; font-weight: 800; padding: 2px 7px; border-radius: 999px;">
                                    TREND
                                </span>
                            </div>
                            <div style="margin-top: 7px; padding: 0 2px;">
                                <div style="color: #E91E63; font-size: 15px; font-weight: 900; line-height: 1.1;">
                                    <span style="font-size: 12px; font-weight: 800; margin-right: 1px;">৳</span>{{ number_format($tr->selling_price, 2) }}
                                </div>
                                <div style="color: #7C3AED; font-size: 10px; font-weight: 700; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $tr->badge ?: '#MiniAndMamaStyle' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         5. NEW ARRIVALS (DEDICATED CAROUSEL / GRID)
         ======================================================== -->
    <section style="max-width: 1440px; margin: 36px auto 0; padding: 0 16px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
            <div>
                <h2 style="font-size: 20px; font-weight: 900; text-transform: uppercase; color: #1E293B; letter-spacing: 0.5px; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span style="color: #10B981;">✨</span> New Arrivals
                </h2>
                <p style="font-size: 12px; color: #64748B; margin: 2px 0 0;">Fresh drops, latest season styles added daily</p>
            </div>
            <a href="{{ route('frontend.category', 'new-in') }}" style="font-size: 12px; font-weight: 700; color: #E91E63; background: #FFF0F6; border: 1px solid #FBCFE8; padding: 5px 14px; border-radius: 999px; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                View All <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
            </a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px 12px;" class="shein-card-grid">
            @foreach($newArrivals->take(5) as $item)
                @php
                    $cItem = [
                        'id' => $item->id,
                        'name' => $item->name,
                        'price' => (float)$item->selling_price,
                        'image' => $item->image_url,
                    ];
                @endphp
                <div style="display: flex; flex-direction: column; background: #ffffff; border: 1px solid #F3E8F0; border-radius: 14px; padding: 10px; box-shadow: 0 3px 12px rgba(233,30,99,0.05); overflow: hidden; position: relative; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(233,30,99,0.12)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 3px 12px rgba(233,30,99,0.05)';">
                    <div style="position: relative; width: 100%; aspect-ratio: 3/4; border-radius: 10px; overflow: hidden; background: #FFF9FC; cursor: pointer;" onclick="window.location='{{ route('frontend.product', $item->id) }}'">
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 8px; left: 8px; background: linear-gradient(90deg, #10B981, #0EA5E9); color: #fff; font-size: 9px; font-weight: 800; padding: 3px 8px; border-radius: 999px; text-transform: uppercase;">NEW</span>
                        <button type="button" class="shein-heart-btn" data-id="{{ $item->id }}" onclick="event.stopPropagation(); toggleWishlist({{ json_encode($cItem) }})" style="width: 28px; height: 28px; top: 8px; right: 8px; font-size: 13px;"><i class="fa-regular fa-heart"></i></button>
                    </div>
                    <div style="padding: 8px 2px 2px; display: flex; flex-direction: column; flex: 1; justify-content: space-between;">
                        <a href="{{ route('frontend.product', $item->id) }}" style="font-size: 12px; font-weight: 600; color: #1E293B; text-decoration: none; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $item->name }}
                        </a>
                        <div style="margin-top: 6px;">
                            <div style="font-size: 15px; font-weight: 900; color: #E91E63; margin-bottom: 8px;">
                                <span style="font-size: 12px;">৳</span> {{ number_format($item->selling_price, 2) }}
                            </div>
                            <button type="button" onclick="addToBag({{ json_encode($cItem) }})" style="width: 100%; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; font-size: 11px; font-weight: 800; padding: 7px 10px; border-radius: 999px; border: none; display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; box-shadow: 0 3px 10px rgba(233,30,99,0.2);" title="Add to Cart">
                                <i class="fa-solid fa-cart-shopping" style="font-size: 11px;"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- (Best Sellers showcase now prominently positioned with Left Promo Banner directly below Trust Badges above) -->

    <!-- ========================================================
         7. FEATURED PRODUCTS (CATEGORY TABS 5-COLUMN GRID)
         ======================================================== -->
    <section class="shein-product-showcase-section" style="max-width: 1440px; margin: 40px auto 0; padding: 0 16px;">
        <div style="text-align: center; margin-bottom: 16px;">
            <h2 style="font-size: 22px; font-weight: 900; text-transform: uppercase; color: #1E293B; letter-spacing: 1px; margin: 0 0 6px;">
                🌸 Featured Products
            </h2>
            <p style="font-size: 13px; color: #64748B; margin: 0;">Shop by category — carefully chosen daily trend highlights</p>
        </div>

        {{-- Category Tabs Bar --}}
        <div class="shein-tab-nav-bar" style="display: flex; justify-content: center; align-items: center; gap: 26px; border-bottom: 1px solid #FCE7F3; overflow-x: auto; white-space: nowrap; margin-bottom: 20px; padding-bottom: 0;">
            <button type="button" class="shein-tab-pill active" onclick="switchCategoryTab('women', this)">Women</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('men', this)">Men</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('plus', this)">Plus Size</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('kids', this)">Kids</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('home', this)">Home & Living</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('beauty', this)">Beauty & Health</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('shoes', this)">Shoes & Bags</button>
        </div>

        {{-- 5-Column Responsive Product Grid --}}
        <div class="shein-card-grid" id="sheinMainProductGrid" style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px 12px;">
            @foreach($dbProducts as $prod)
                @php
                    $nameLower = strtolower($prod->name);
                    $catLower = strtolower($prod->category?->name ?? '');

                    $tab = 'women';
                    if (str_contains($nameLower, 'plus') || str_contains($nameLower, 'curve') || str_contains($catLower, 'plus')) {
                        $tab = 'plus';
                    } elseif (str_contains($nameLower, 'kid') || str_contains($nameLower, 'baby') || str_contains($catLower, 'kid')) {
                        $tab = 'kids';
                    } elseif (str_contains($nameLower, 'shoe') || str_contains($nameLower, 'bag') || str_contains($nameLower, 'heel') || str_contains($nameLower, 'mule') || str_contains($catLower, 'shoe') || str_contains($catLower, 'bag') || str_contains($catLower, 'footwear')) {
                        $tab = 'shoes';
                    } elseif (str_contains($nameLower, 'beauty') || str_contains($nameLower, 'makeup') || str_contains($catLower, 'beauty')) {
                        $tab = 'beauty';
                    } elseif (str_contains($nameLower, 'home') || str_contains($nameLower, 'living') || str_contains($catLower, 'home')) {
                        $tab = 'home';
                    } elseif (preg_match('/\bmen(\'s)?\b/i', $nameLower) && !str_contains($nameLower, 'women')) {
                        $tab = 'men';
                    } else {
                        $tab = 'women';
                    }

                    $isSale = ($prod->discount > 0) || !empty($prod->badge) || ($prod->selling_price < $prod->dis_selling_price);
                    $cartItem = [
                        'id' => $prod->id,
                        'name' => $prod->name,
                        'price' => (float)$prod->selling_price,
                        'image' => $prod->image_url,
                    ];
                @endphp
                <div class="shein-product-item" data-tab-group="{{ $tab }}" style="display: flex; flex-direction: column; background: #ffffff; border: 1px solid #F3E8F0; border-radius: 14px; padding: 10px; box-shadow: 0 3px 12px rgba(233,30,99,0.04); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(233,30,99,0.1)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 3px 12px rgba(233,30,99,0.04)';">
                    <div style="position: relative; width: 100%; aspect-ratio: 3/4; border-radius: 10px; overflow: hidden; background: #FFF9FC; cursor: pointer;" onclick="window.location='{{ route('frontend.product', $prod->id) }}'">
                        <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block; transition: opacity 0.15s ease;" onmouseover="this.style.opacity='0.92'" onmouseout="this.style.opacity='1'">
                        <button type="button" class="shein-heart-btn" data-id="{{ $prod->id }}" onclick="event.stopPropagation(); toggleWishlist({{ json_encode($cartItem) }})" style="width: 28px; height: 28px; top: 8px; right: 8px; font-size: 13px;"><i class="fa-regular fa-heart"></i></button>
                    </div>

                    <a href="{{ route('frontend.product', $prod->id) }}" style="font-size: 12px; font-weight: 600; color: #1E293B; text-decoration: none; margin-top: 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; line-height: 1.3;" title="{{ $prod->name }}">
                        {{ $prod->name }}
                    </a>

                    <div style="margin-top: 6px;">
                        <div style="font-size: 15px; font-weight: 900; color: {{ $isSale ? '#E91E63' : '#1E293B' }}; line-height: 1.1; margin-bottom: 8px;">
                            <span style="font-size: 12px; font-weight: 800; margin-right: 1px;">৳</span> {{ number_format($prod->selling_price, 2) }}
                        </div>

                        <button type="button" onclick="event.stopPropagation(); addToBag({{ json_encode($cartItem) }})" style="width: 100%; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; font-size: 11px; font-weight: 800; padding: 7px 10px; border-radius: 999px; border: none; display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; box-shadow: 0 3px 10px rgba(233,30,99,0.2);" title="{{ __('Add to Cart') }}">
                            <i class="fa-solid fa-cart-shopping" style="font-size: 11px;"></i> Add to Cart
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 32px;">
            <a href="{{ route('frontend.category', 'all') }}" class="btn-shein-outline" style="display: inline-block; width: auto; padding: 12px 44px; font-weight: 800; font-size: 13px; border-radius: 999px;">
                EXPLORE ALL STYLES →
            </a>
        </div>
    </section>

    <!-- ========================================================
         9. CUSTOMER REVIEWS & EXPERIENCES
         ======================================================== -->
    <section style="max-width: 1440px; margin: 42px auto 0; padding: 0 16px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="color: #F59E0B; font-size: 18px; margin-bottom: 4px;">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
            </div>
            <h2 style="font-size: 22px; font-weight: 900; text-transform: uppercase; color: #1E293B; letter-spacing: 0.5px; margin: 0 0 6px;">
                Customer Reviews & Experiences
            </h2>
            <p style="font-size: 13px; color: #64748B; margin: 0;">Trusted by over 50,000+ happy customers worldwide</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;" class="reviews-grid">
            @php
                $dbReviews = \App\Models\ProductReview::with('product')->approved()->latest()->take(6)->get();
                $fallbackReviews = [
                    ['name' => 'Sarah M.', 'rating' => 5, 'text' => 'The fabric quality exceeded my expectations! Delivered within 3 days and fits perfectly. Will definitely order again.', 'product' => 'Summer Floral Maxi Dress', 'verified' => true],
                    ['name' => 'Aisyah K.', 'rating' => 5, 'text' => 'Super fast delivery and cash on delivery made it completely worry-free. Customer support was also very helpful!', 'product' => 'Ribbed Knit Casual Top', 'verified' => true],
                    ['name' => 'Farhana Z.', 'rating' => 5, 'text' => 'Great value for money! I got the 15% discount on my first order. 10/10 recommend to all fashion lovers.', 'product' => 'High Waist Wide Leg Pants', 'verified' => true],
                ];
            @endphp
            @if($dbReviews->isNotEmpty())
                @foreach($dbReviews as $rev)
                    <div style="background: linear-gradient(180deg, #FFFFFF 0%, #FFF9FC 100%); border: 1px solid #FCE7F3; border-radius: 16px; padding: 22px; box-shadow: 0 4px 14px rgba(233,30,99,0.05);">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #FF1E74 0%, #8B5CF6 100%); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                                    {{ substr($rev->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-size: 13px; font-weight: 800; color: #1E293B;">{{ $rev->customer_name }}</div>
                                    @if($rev->is_verified_buyer)
                                        <div style="font-size: 10px; color: #10B981; font-weight: 700;">
                                            <i class="fa-solid fa-circle-check"></i> Verified Buyer
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div style="color: #F59E0B; font-size: 12px;">
                                @for($s = 0; $s < $rev->rating; $s++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p style="font-size: 13px; color: #475569; line-height: 1.5; margin: 0 0 14px; font-style: italic;">
                            "{{ $rev->comment }}"
                        </p>
                        @if($rev->product)
                            <div style="border-top: 1px solid #FCE7F3; padding-top: 10px; font-size: 11px; color: #64748B;">
                                <i class="fa-solid fa-tag" style="margin-right: 4px; color: #E91E63;"></i> Purchased: <strong>{{ $rev->product->name }}</strong>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                @foreach($fallbackReviews as $rev)
                    <div style="background: linear-gradient(180deg, #FFFFFF 0%, #FFF9FC 100%); border: 1px solid #FCE7F3; border-radius: 16px; padding: 22px; box-shadow: 0 4px 14px rgba(233,30,99,0.05);">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #FF1E74 0%, #8B5CF6 100%); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                                    {{ substr($rev['name'], 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-size: 13px; font-weight: 800; color: #1E293B;">{{ $rev['name'] }}</div>
                                    @if($rev['verified'])
                                        <div style="font-size: 10px; color: #10B981; font-weight: 700;">
                                            <i class="fa-solid fa-circle-check"></i> Verified Buyer
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div style="color: #F59E0B; font-size: 12px;">
                                @for($s = 0; $s < $rev['rating']; $s++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p style="font-size: 13px; color: #475569; line-height: 1.5; margin: 0 0 14px; font-style: italic;">
                            "{{ $rev['text'] }}"
                        </p>
                        <div style="border-top: 1px solid #FCE7F3; padding-top: 10px; font-size: 11px; color: #64748B;">
                            <i class="fa-solid fa-tag" style="margin-right: 4px; color: #E91E63;"></i> Purchased: <strong>{{ $rev['product'] }}</strong>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    <!-- ========================================================
         10. BLOG & STYLE / GIFT GUIDES
         ======================================================== -->
    <section style="max-width: 1440px; margin: 44px auto 0; padding: 0 16px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <div>
                <h2 style="font-size: 20px; font-weight: 900; text-transform: uppercase; color: #1E293B; letter-spacing: 0.5px; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>📰</span> From Our Blog & Style Guides
                </h2>
                <p style="font-size: 12px; color: #64748B; margin: 2px 0 0;">Tips, tricks, and fashion inspiration to elevate your wardrobe</p>
            </div>
            <a href="{{ route('frontend.blog') }}" style="font-size: 12px; font-weight: 700; color: #E91E63; background: #FFF0F6; border: 1px solid #FBCFE8; padding: 5px 14px; border-radius: 999px; text-decoration: none;">
                Read All Articles <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
            </a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;" class="blog-grid">
            @php
                $dbBlogPosts = \App\Models\BlogPost::published()->latest()->take(3)->get();
                $fallbackBlogPosts = [
                    [
                        'title' => 'Top 10 Fashion Trends You Need to Try This Season',
                        'desc' => 'Discover the essential pieces making waves in global fashion runways and street style.',
                        'tag' => 'TRENDS',
                        'date' => 'Oct 2026',
                        'img' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=500&auto=format&fit=crop&q=60',
                        'url' => route('frontend.blog')
                    ],
                    [
                        'title' => 'The Ultimate Gift Guide: Fashion Finds Under ৳1,000',
                        'desc' => 'Stuck on gift ideas? Check out our budget-friendly yet chic fashion gift recommendations.',
                        'tag' => 'GIFT GUIDE',
                        'date' => 'Oct 2026',
                        'img' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=500&auto=format&fit=crop&q=60',
                        'url' => route('frontend.blog')
                    ],
                    [
                        'title' => 'How to Build an Effortless Capsule Wardrobe in 5 Steps',
                        'desc' => 'Simplify your morning routine with versatile essentials that mix and match effortlessly.',
                        'tag' => 'STYLE TIPS',
                        'date' => 'Oct 2026',
                        'img' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=500&auto=format&fit=crop&q=60',
                        'url' => route('frontend.blog')
                    ],
                ];
            @endphp
            @if($dbBlogPosts->isNotEmpty())
                @foreach($dbBlogPosts as $post)
                    <div style="background: #ffffff; border: 1px solid #FCE7F3; border-radius: 16px; overflow: hidden; box-shadow: 0 3px 12px rgba(233,30,99,0.05); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 24px rgba(233,30,99,0.12)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 3px 12px rgba(233,30,99,0.05)';">
                        <div style="height: 180px; overflow: hidden; position: relative; background: #FFF5F9;">
                            <img src="{{ Str::startsWith($post->image, ['http://', 'https://']) ? $post->image : asset($post->image) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; top: 10px; left: 10px; background: linear-gradient(90deg, #FF1E74, #D80B65); color: #fff; font-size: 10px; font-weight: 800; padding: 3px 10px; border-radius: 999px;">
                                {{ $post->tags ? trim(explode(',', $post->tags)[0]) : 'GUIDE' }}
                            </span>
                        </div>
                        <div style="padding: 16px;">
                            <div style="font-size: 11px; color: #94A3B8; margin-bottom: 6px;">
                                <i class="fa-regular fa-calendar" style="margin-right: 4px; color: #E91E63;"></i> {{ $post->created_at->format('M Y') }}
                            </div>
                            <h3 style="font-size: 15px; font-weight: 800; color: #1E293B; margin: 0 0 8px; line-height: 1.35;">
                                <a href="{{ route('frontend.blog.detail', $post->slug) }}" style="color: inherit; text-decoration: none;">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p style="font-size: 12px; color: #64748B; line-height: 1.5; margin: 0 0 14px;">
                                {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 90) }}
                            </p>
                            <a href="{{ route('frontend.blog.detail', $post->slug) }}" style="font-size: 12px; font-weight: 800; color: #E91E63; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                Read Guide <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach($fallbackBlogPosts as $post)
                    <div style="background: #ffffff; border: 1px solid #FCE7F3; border-radius: 16px; overflow: hidden; box-shadow: 0 3px 12px rgba(233,30,99,0.05); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 24px rgba(233,30,99,0.12)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 3px 12px rgba(233,30,99,0.05)';">
                        <div style="height: 180px; overflow: hidden; position: relative; background: #FFF5F9;">
                            <img src="{{ $post['img'] }}" alt="{{ $post['title'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; top: 10px; left: 10px; background: linear-gradient(90deg, #FF1E74, #D80B65); color: #fff; font-size: 10px; font-weight: 800; padding: 3px 10px; border-radius: 999px;">
                                {{ $post['tag'] }}
                            </span>
                        </div>
                        <div style="padding: 16px;">
                            <div style="font-size: 11px; color: #94A3B8; margin-bottom: 6px;">
                                <i class="fa-regular fa-calendar" style="margin-right: 4px; color: #E91E63;"></i> {{ $post['date'] }}
                            </div>
                            <h3 style="font-size: 15px; font-weight: 800; color: #1E293B; margin: 0 0 8px; line-height: 1.35;">
                                {{ $post['title'] }}
                            </h3>
                            <p style="font-size: 12px; color: #64748B; line-height: 1.5; margin: 0 0 14px;">
                                {{ $post['desc'] }}
                            </p>
                            <a href="{{ $post['url'] }}" style="font-size: 12px; font-weight: 800; color: #E91E63; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                Read Guide <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    <!-- ========================================================
         11. NEWSLETTER SUBSCRIPTION (PASTEL RAINBOW BANNER)
         ======================================================== -->
    <section style="background: linear-gradient(125deg, #FFF3B0 0%, #FFD6E7 50%, #DCF2FF 100%); color: #1E293B; padding: 48px 16px; margin-top: 48px; border-top: 1.5px solid #FCE7F3; position: relative; overflow: hidden;">
        <div style="position: absolute; right: -40px; top: -40px; width: 180px; height: 180px; border-radius: 50%; background: rgba(233,30,99,0.12); filter: blur(30px);"></div>
        <div style="position: absolute; left: -40px; bottom: -40px; width: 180px; height: 180px; border-radius: 50%; background: rgba(14,165,233,0.14); filter: blur(30px);"></div>
        <div class="shein-wrap" style="max-width: 800px; margin: 0 auto; text-align: center; position: relative; z-index: 2;">
            <span style="background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #fff; font-size: 11px; font-weight: 900; padding: 4px 14px; border-radius: 999px; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 3px 10px rgba(233,30,99,0.25);">🎁 JOIN THE VIP CLUB</span>
            <h2 style="font-size: 32px; font-weight: 900; text-transform: uppercase; color: #1E293B; margin: 14px 0 8px; letter-spacing: 0.8px;">
                Get Special Offers & 15% Off
            </h2>
            <p style="font-size: 14px; color: #475569; margin: 0 0 24px; font-weight: 500;">
                Subscribe to get special offers, cute arrivals, and once-in-a-lifetime deals.
            </p>

            <form class="home-newsletter-form" onsubmit="event.preventDefault(); const email = this.querySelector('input').value; if(email){ showToast('🎉 Welcome! Promo code NEW15 applied to your bag!'); this.reset(); }" style="display: flex; max-width: 520px; margin: 0 auto; gap: 8px;">
                <input type="email" placeholder="Your Email Address..." required style="flex: 1; height: 46px; border: 1.5px solid #F9A8D4; border-radius: 999px; padding: 0 20px; font-size: 14px; background: #ffffff; color: #1E293B; outline: none; box-shadow: 0 2px 10px rgba(233,30,99,0.06);">
                <button type="submit" style="background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #fff; font-weight: 800; font-size: 13px; text-transform: uppercase; padding: 0 26px; border: none; border-radius: 999px; cursor: pointer; letter-spacing: 0.5px; box-shadow: 0 4px 14px rgba(233,30,99,0.3);">
                    SUBSCRIBE
                </button>
            </form>
            <div style="font-size: 11px; color: #64748B; margin-top: 12px; font-weight: 500;">
                🔒 We respect your privacy. Unsubscribe at any time.
            </div>
        </div>
    </section>

    <!-- Floating Back to Top -->
    <div class="j-up-to-top_container" onclick="window.scrollTo({top:0, behavior:'smooth'})" style="position:fixed; bottom:70px; right:24px; width:44px; height:44px; background:#fff; border-radius:50%; box-shadow:0 4px 14px rgba(233,30,99,0.18); display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:990; border:1px solid #FCE7F3; transition:all 0.2s;" title="Back to Top">
        <i class="fa-solid fa-chevron-up" style="color:#E91E63; font-size:16px;"></i>
    </div>

@endsection

@push('styles')
<style>
    .mm-sidebar-cat-scroll::-webkit-scrollbar {
        display: none;
    }
    .mm-sidebar-flyout::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: -16px;
        width: 16px;
    }
    .mm-sidebar-cat-item:hover,
    .mm-sidebar-cat-item.active {
        background: #FFF0F6 !important;
        color: #E91E63 !important;
        border-left-color: #E91E63 !important;
        padding-left: 17px !important;
    }
    .mm-sidebar-cat-item:hover i.fa-chevron-right,
    .mm-sidebar-cat-item.active i.fa-chevron-right {
        color: #E91E63 !important;
    }
    .shein-card-grid {
        display: grid !important;
        grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
        gap: 14px 10px !important;
    }
    @media (max-width: 1150px) {
        .mm-hero-grid, .mm-bestseller-split-grid {
            grid-template-columns: 205px minmax(0, 1fr) !important;
            gap: 14px !important;
        }
        .mm-trust-news-grid {
            grid-template-columns: 1fr !important;
        }
        .mm-bestsellers-cards {
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        }
    }
    @media (max-width: 992px) {
        .shein-card-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        }
        .gift-grid, .reviews-grid, .blog-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        .super-deals-grid {
            grid-template-columns: 1fr !important;
        }
    }
    @media (max-width: 900px) {
        .mm-sidebar-hover-zone, .mm-hero-cats-sidebar {
            display: none !important;
        }
        .mm-hero-grid, .mm-bestseller-split-grid {
            grid-template-columns: 1fr !important;
        }
        .mm-promo-side-card {
            min-height: 150px !important;
            padding: 18px 22px !important;
            flex-direction: row !important;
            justify-content: space-between !important;
            text-align: left !important;
            gap: 14px;
        }
        .mm-promo-side-card > div > div:nth-child(2) {
            font-size: 38px !important;
        }
        .mm-trust-bar-card {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 14px !important;
        }
    }
    @media (max-width: 768px) {
        .category-swiper-btn-prev, .category-swiper-btn-next {
            display: none !important;
        }
        .new-trends-frame {
            height: 240px !important;
            min-height: 220px !important;
        }
        .new-trends-frame__content {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        .new-trends-frame__content div:nth-child(2) {
            font-size: 22px !important;
        }
    }
    @media (max-width: 640px) {
        .shein-card-grid, .mm-bestsellers-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px 8px !important;
        }
        .gift-grid, .reviews-grid, .blog-grid {
            grid-template-columns: 1fr !important;
        }
        .mm-trust-bar-card {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            padding: 12px !important;
            gap: 10px !important;
        }
        .home-newsletter-form {
            flex-direction: column !important;
            gap: 10px !important;
        }
        .home-newsletter-form button {
            height: 44px !important;
            width: 100% !important;
        }
        .hero-graphic-banner {
            height: 200px !important;
            min-height: 180px !important;
        }
    }
    .shein-tab-nav-bar {
        -webkit-overflow-scrolling: touch;
    }
    .shein-tab-nav-bar::-webkit-scrollbar {
        display: none;
    }
    .shein-tab-pill {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 600;
        color: #64748B;
        padding: 8px 6px 10px;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: all 0.15s ease;
        margin-bottom: -1px;
    }
    .shein-tab-pill:hover {
        color: #E91E63;
    }
    .shein-tab-pill.active {
        font-weight: 800;
        color: #E91E63;
        border-bottom: 3px solid #E91E63;
    }
</style>
@endpush

@push('scripts')
<script>
    let heroSidebarTimer = null;

    function showHeroSubcats(catId, linkEl) {
        if (heroSidebarTimer) clearTimeout(heroSidebarTimer);

        const panel = document.getElementById('mmSidebarFlyoutPanel');
        if (!panel) return;

        document.querySelectorAll('.hero-subcat-panel').forEach(p => p.style.display = 'none');
        const target = document.getElementById('hero-subtab-' + catId);
        if (target) {
            target.style.display = 'block';
            panel.style.display = 'block';
        }

        document.querySelectorAll('.mm-sidebar-cat-item').forEach(el => {
            el.classList.remove('active');
        });
        if (linkEl) {
            linkEl.classList.add('active');
        }
    }

    function cancelHideHeroSubcats() {
        if (heroSidebarTimer) clearTimeout(heroSidebarTimer);
    }

    function hideHeroSubcatsDelayed() {
        heroSidebarTimer = setTimeout(() => {
            const panel = document.getElementById('mmSidebarFlyoutPanel');
            if (panel) panel.style.display = 'none';
            document.querySelectorAll('.mm-sidebar-cat-item').forEach(el => el.classList.remove('active'));
        }, 200);
    }

    // Live countdown timer for Flash Sales & Ticker
    function startTimer(duration, display1, display2) {
        let timer = duration, hours, minutes, seconds;
        setInterval(function () {
            hours = parseInt(timer / 3600, 10);
            minutes = parseInt((timer % 3600) / 60, 10);
            seconds = parseInt(timer % 60, 10);

            hours = hours < 10 ? "0" + hours : hours;
            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = seconds < 10 ? "0" + seconds : seconds;

            if (display1) display1.textContent = hours + " : " + minutes + " : " + seconds;
            if (display2) display2.textContent = hours + ":" + minutes + ":" + seconds;

            if (--timer < 0) {
                timer = duration;
            }
        }, 1000);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const d1 = document.getElementById('homePromoCountdown');
        const d2 = document.getElementById('flashTimer');
        startTimer(31512, d1, d2);
    });

    // Category Tabs Filter (5-column grid)
    function switchCategoryTab(tab, btn) {
        document.querySelectorAll('.shein-tab-pill').forEach(b => {
            b.classList.remove('active');
            b.style.fontWeight = '600';
            b.style.color = '#64748B';
            b.style.borderBottom = '3px solid transparent';
        });
        btn.classList.add('active');
        btn.style.fontWeight = '800';
        btn.style.color = '#E91E63';
        btn.style.borderBottom = '3px solid #E91E63';

        const items = document.querySelectorAll('.shein-product-item');
        let matchCount = 0;
        items.forEach(item => {
            const itemTab = item.getAttribute('data-tab-group');
            if (tab === 'all' || itemTab === tab) {
                item.style.display = 'flex';
                matchCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (matchCount === 0) {
            items.forEach(item => item.style.display = 'flex');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const defaultTab = document.querySelector('.shein-tab-pill.active');
        if (defaultTab) {
            switchCategoryTab('women', defaultTab);
        }
    });
</script>
@endpush
