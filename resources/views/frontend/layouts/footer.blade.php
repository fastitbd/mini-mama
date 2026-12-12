<!-- ==========================================
     OFFICIAL FOOTER
     ========================================== -->
@php
    $sitePhone = get_setting('com_phone') ?: '01910-405112';
    $siteEmail = get_setting('com_email') ?: 'support@minimama.com.bd';
    $siteAddress = get_setting('com_address') ?: 'Shah Ali Plaza, Mirpur-1216, Dhaka';
    $siteWhatsapp = get_setting('whatsapp_number') ?: preg_replace('/[^0-9]/', '', $sitePhone);
    if (!str_starts_with($siteWhatsapp, '88') && strlen($siteWhatsapp) === 11) {
        $siteWhatsappFull = '88' . $siteWhatsapp;
    } else {
        $siteWhatsappFull = $siteWhatsapp;
    }
    $rawFb = get_setting('facebook_url');
    $fbUrl = ($rawFb && !in_array(rtrim($rawFb, '/'), ['https://facebook.com', 'http://facebook.com'])) ? $rawFb : 'https://www.facebook.com/miniandmamabd';
    $rawIg = get_setting('instagram_url');
    $igUrl = ($rawIg && !in_array(rtrim($rawIg, '/'), ['https://instagram.com', 'http://instagram.com'])) ? $rawIg : 'https://www.instagram.com/miniandmama5';
    $rawTt = get_setting('tiktok_url');
    $ttUrl = ($rawTt && !in_array(rtrim($rawTt, '/'), ['https://tiktok.com', 'http://tiktok.com'])) ? $rawTt : 'https://www.tiktok.com/@miniandmamabd';
    $rawYt = get_setting('youtube_url');
    $ytUrl = ($rawYt && !in_array(rtrim($rawYt, '/'), ['https://youtube.com', 'http://youtube.com'])) ? $rawYt : 'https://www.youtube.com/channel/UCZw-ODWVyPpJd01fwFOwK0Q';
@endphp
<footer class="shein-official-footer" style="background: rgba(255, 252, 254, 0.90); backdrop-filter: blur(8px); padding: 0 0 32px; border-top: none; font-family: var(--shein-font), -apple-system, sans-serif; position: relative; z-index: 1;">
    <!-- Thin Rainbow Divider Ribbon -->
    <div style="height: 4px; width: 100%; background: linear-gradient(90deg, #FF512F 0%, #E91E63 22%, #F59E0B 45%, #22C55E 68%, #0EA5E9 85%, #8B5CF6 100%); margin-bottom: 44px;"></div>
    <div class="shein-wrap" style="max-width: 1440px; margin: 0 auto; padding: 0 24px;">
        
        <!-- MAIN FOOTER TOP ROW (LEFT 4 COLUMNS + RIGHT FORMS & SOCIALS) -->
        <div style="display: flex; justify-content: space-between; gap: 40px; flex-wrap: wrap;">
            
            <!-- LEFT 4 COLUMNS: NAVIGATION LINKS -->
            <div class="footer-links-grid" style="display: flex; gap: 40px; flex-wrap: wrap; flex: 1; min-width: 260px;">
                
                <!-- 1. CUSTOMER SERVICE -->
                <div style="min-width: 135px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 16px; letter-spacing: 0.3px;">CUSTOMER SERVICE</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: #475569; line-height: 2.15;">
                        <li><a href="{{ route('frontend.contact') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Contact Us</a></li>
                        <li><a href="{{ route('frontend.contact') }}#faq" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">FAQ</a></li>
                        <li><a href="{{ route('frontend.track_order') }}" style="color: #0284c7; font-weight: 700; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#0284c7'"><i class="fa-solid fa-truck-fast" style="margin-right: 4px;"></i> Track Order</a></li>
                        <li><a href="{{ route('frontend.shipping') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Shipping & Delivery</a></li>
                        <li><a href="#" onclick="showToast('How To Order: Choose style, pick size, and checkout securely')" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">How To Order</a></li>
                        <li><a href="#" onclick="showToast('Size Guide: Find your perfect fit with our measurement chart')" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Size Guide</a></li>
                    </ul>
                </div>

                <!-- 2. POLICIES -->
                <div style="min-width: 135px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 16px; letter-spacing: 0.3px;">POLICIES</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: #475569; line-height: 2.15;">
                        <li><a href="{{ route('frontend.privacy') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Privacy Policy</a></li>
                        <li><a href="{{ route('frontend.returns') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Return & Refund Policy</a></li>
                        <li><a href="{{ route('frontend.shipping') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Shipping & Delivery Policy</a></li>
                        <li><a href="{{ route('frontend.terms') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Terms & Conditions</a></li>
                        <li><a href="{{ route('frontend.payment_policy') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Payment Policy</a></li>
                    </ul>
                </div>

                <!-- 3. ABOUT US -->
                <div style="min-width: 135px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 16px; letter-spacing: 0.3px;">ABOUT US</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: #475569; line-height: 2.15;">
                        <li><a href="{{ route('frontend.about') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">About the Shop</a></li>
                        <li><a href="{{ route('frontend.about') }}#our-story" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Our Story</a></li>
                        <li><a href="{{ route('frontend.about') }}#store-location" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Store Location</a></li>
                        <li><a href="#" onclick="showToast('Fashion Blogger Program: Earn rewards by sharing outfits')" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Fashion Blogger</a></li>
                        <li><a href="#" onclick="showToast('Social Responsibility: Committed to green supply chain & sustainability')" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Social Responsibility</a></li>
                    </ul>
                </div>

                <!-- 4. EXPLORE -->
                <div style="min-width: 135px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 16px; letter-spacing: 0.3px;">EXPLORE</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: #475569; line-height: 2.15;">
                        <li><a href="{{ route('frontend.blog') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Blog</a></li>
                        <li><a href="{{ route('frontend.category', 'all') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Gift Guides</a></li>
                        <li><a href="{{ route('frontend.blog') }}" style="color: #475569; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#475569'">Shopping Tips</a></li>
                        <li><a href="{{ route('frontend.category', 'new-in') }}" style="color: #10B981; font-weight: 700; text-decoration: none;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#10B981'">New Arrivals</a></li>
                        <li><a href="{{ route('frontend.category', 'sale') }}" style="color: #E91E63; font-weight: 800; text-decoration: none;" onmouseover="this.style.color='#1E293B'" onmouseout="this.style.color='#E91E63'">Flash Sale</a></li>
                    </ul>
                </div>

            </div>

            <!-- RIGHT SECTION: SOCIALS, APP, NEWSLETTER, PAYMENTS -->
            <div style="flex: 1; min-width: 320px; max-width: 540px;">
                
                <!-- TOP ROW: FOLLOW US & APP -->
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 22px; flex-wrap: wrap; gap: 20px;">
                    <!-- FOLLOW US -->
                    <div>
                        <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">FOLLOW US</h4>
                        <div style="display: flex; align-items: center; gap: 14px; font-size: 19px; color: #1E293B;">
                            <!-- Facebook -->
                            <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" title="Facebook" style="color: #1877F2; text-decoration: none; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='none'">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <!-- Instagram -->
                            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" title="Instagram" style="color: #E4405F; text-decoration: none; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='none'">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                            <!-- WhatsApp -->
                            <a href="https://wa.me/{{ $siteWhatsappFull }}?text=Hello%20{{ urlencode(get_setting('com_name') ?: 'Mini Mama') }}%20Support" target="_blank" rel="noopener noreferrer" title="WhatsApp" style="color: #25D366; text-decoration: none; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='none'">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <!-- TikTok -->
                            <a href="{{ $ttUrl }}" target="_blank" rel="noopener noreferrer" title="TikTok" style="color: #1E293B; text-decoration: none; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='none'">
                                <i class="fa-brands fa-tiktok"></i>
                            </a>
                            <!-- YouTube -->
                            <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" title="YouTube" style="color: #FF0000; text-decoration: none; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='none'">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                        </div>
                    </div>

                    <!-- APP -->
                    <div>
                        <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">APP</h4>
                        <div style="display: flex; align-items: center; gap: 14px; font-size: 20px; color: #1E293B;">
                            <a href="#" onclick="showToast('{{ get_setting('com_name') ?: 'Mini Mama' }} App on iOS App Store')" title="Download iOS App" style="color: #1E293B; text-decoration: none;"><i class="fa-brands fa-apple"></i></a>
                            <a href="#" onclick="showToast('{{ get_setting('com_name') ?: 'Mini Mama' }} App on Google Play Store')" title="Download Android App" style="color: #10B981; text-decoration: none;"><i class="fa-brands fa-android"></i></a>
                        </div>
                    </div>
                </div>

                <!-- SIGN UP FOR STYLE NEWS -->
                <div style="margin-bottom: 24px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">SIGN UP FOR {{ strtoupper(get_setting('com_name') ?: 'MINI & MAMA') }} STYLE NEWS</h4>
                    
                    <!-- Form 1: Email Address -->
                    <form onsubmit="event.preventDefault(); showToast('Thank you for subscribing to {{ get_setting('com_name') ?: 'Mini Mama' }} Style News!'); this.reset();" style="display: flex; height: 38px; margin-bottom: 10px; width: 100%; border-radius: 999px; overflow: hidden; border: 1.5px solid #FBCFE8; background: #ffffff;">
                        <input type="email" placeholder="Your Email Address" required style="flex: 1; height: 100%; border: none; padding: 0 16px; font-size: 13px; font-family: inherit; color: #1E293B; outline: none; background: transparent;">
                        <button type="submit" style="width: 125px; height: 100%; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; font-weight: 800; font-size: 12px; border: none; cursor: pointer; text-transform: uppercase; letter-spacing: 0.4px;">Subscribe</button>
                    </form>

                    <!-- Form 2: Phone number for SMS -->
                    <form onsubmit="event.preventDefault(); showToast('Thank you for subscribing to {{ get_setting('com_name') ?: 'Mini Mama' }} SMS Alerts!'); this.reset();" style="display: flex; height: 38px; margin-bottom: 10px; width: 100%; border-radius: 999px; overflow: hidden; border: 1.5px solid #FBCFE8; background: #ffffff;">
                        <div style="display: flex; align-items: center; gap: 6px; padding: 0 12px; background: #FFF5F9; border-right: 1px solid #FCE7F3; font-size: 12px; font-weight: 700; color: #E91E63; cursor: pointer;">
                            <span>BD +880</span>
                            <i class="fa-solid fa-caret-down" style="font-size: 10px;"></i>
                        </div>
                        <input type="tel" placeholder="Your phone number for SMS" required style="flex: 1; height: 100%; border: none; padding: 0 14px; font-size: 13px; font-family: inherit; color: #1E293B; outline: none; background: transparent;">
                        <button type="submit" style="width: 125px; height: 100%; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; font-weight: 800; font-size: 12px; border: none; cursor: pointer; text-transform: uppercase; letter-spacing: 0.4px;">Subscribe</button>
                    </form>

                    <!-- Form 3: WhatsApp Account -->
                    <form onsubmit="event.preventDefault(); showToast('Thank you for subscribing to {{ get_setting('com_name') ?: 'Mini Mama' }} WhatsApp Updates!'); this.reset();" style="display: flex; height: 38px; width: 100%; border-radius: 999px; overflow: hidden; border: 1.5px solid #FBCFE8; background: #ffffff;">
                        <div style="display: flex; align-items: center; gap: 6px; padding: 0 12px; background: #FFF5F9; border-right: 1px solid #FCE7F3; font-size: 12px; font-weight: 700; color: #E91E63; cursor: pointer;">
                            <span>BD +880</span>
                            <i class="fa-solid fa-caret-down" style="font-size: 10px;"></i>
                        </div>
                        <input type="tel" placeholder="WhatsApp Account" required style="flex: 1; height: 100%; border: none; padding: 0 14px; font-size: 13px; font-family: inherit; color: #1E293B; outline: none; background: transparent;">
                        <button type="submit" style="width: 125px; height: 100%; background: linear-gradient(90deg, #FF1E74 0%, #D80B65 100%); color: #ffffff; font-weight: 800; font-size: 12px; border: none; cursor: pointer; text-transform: uppercase; letter-spacing: 0.4px;">Subscribe</button>
                    </form>
                </div>

                <!-- WE ACCEPT (PAYMENT BADGES) -->
                <div>
                    <h4 style="font-size: 13px; font-weight: 800; color: #1E293B; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">WE ACCEPT</h4>
                    
                    <!-- Row of Payment Badges -->
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 7px; margin-bottom: 12px;">
                        
                        <!-- 1. CASH ON DELIVERY -->
                        <div title="Cash On Delivery" style="height: 24px; padding: 0 6px; background: #10B981; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 800;">
                            <i class="fa-solid fa-money-bill-wave" style="font-size: 11px;"></i>
                            <span>COD CASH</span>
                        </div>

                        <!-- 2. VISA -->
                        <div title="Visa" style="height: 24px; width: 38px; background: #0D2B82; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 900; font-style: italic; letter-spacing: 0.5px;">
                            VISA
                        </div>

                        <!-- 3. MASTERCARD -->
                        <div title="Mastercard" style="height: 24px; width: 36px; background: #ffffff; border: 1px solid #e0e0e0; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center;">
                            <svg width="24" height="15" viewBox="0 0 24 15">
                                <circle cx="8" cy="7.5" r="6.5" fill="#EB001B"/>
                                <circle cx="16" cy="7.5" r="6.5" fill="#F79E1B"/>
                                <path d="M12 2.6a6.5 6.5 0 0 1 0 9.8 6.5 6.5 0 0 1 0-9.8z" fill="#FF5F00"/>
                            </svg>
                        </div>

                        <!-- 4. MAESTRO -->
                        <div title="Maestro" style="height: 24px; width: 36px; background: #ffffff; border: 1px solid #e0e0e0; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center;">
                            <svg width="24" height="15" viewBox="0 0 24 15">
                                <circle cx="8" cy="7.5" r="6.5" fill="#00A2E5"/>
                                <circle cx="16" cy="7.5" r="6.5" fill="#EB001B"/>
                            </svg>
                        </div>

                        <!-- 5. AMERICAN EXPRESS -->
                        <div title="American Express" style="height: 24px; width: 44px; background: #0070CE; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 800; letter-spacing: -0.3px; line-height: 1; text-align: center;">
                            AMERICAN<br>EXPRESS
                        </div>

                        <!-- 6. BKASH / MOBILE BANKING -->
                        <div title="bKash Mobile Banking" style="height: 24px; padding: 0 7px; background: #E2136E; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; font-size: 10px; font-weight: 900;">
                            bKash
                        </div>

                        <!-- 7. NAGAD -->
                        <div title="Nagad" style="height: 24px; padding: 0 7px; background: #F7941D; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; font-size: 10px; font-weight: 900;">
                            Nagad
                        </div>

                        <!-- 8. PAYPAL -->
                        <div title="PayPal" style="height: 24px; width: 40px; background: #ffffff; border: 1px solid #e0e0e0; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; color: #003087; font-size: 13px; font-weight: 800;">
                            <i class="fa-brands fa-paypal"></i>
                        </div>

                        <!-- 9. Apple Pay -->
                        <div title="Apple Pay" style="height: 24px; padding: 0 6px; background: #ffffff; border: 1px solid #e0e0e0; color: #000000; border-radius: 2px; display: inline-flex; align-items: center; gap: 2px; font-size: 10px; font-weight: 700;">
                            <i class="fa-brands fa-apple-pay" style="font-size: 18px;"></i>
                        </div>

                        <!-- 10. Google Pay -->
                        <div title="Google Pay" style="height: 24px; padding: 0 6px; background: #ffffff; border: 1px solid #e0e0e0; color: #333333; border-radius: 2px; display: inline-flex; align-items: center; gap: 2px; font-size: 10px; font-weight: 700;">
                            <i class="fa-brands fa-google-pay" style="font-size: 17px;"></i>
                        </div>

                    </div>

                    <!-- TRUST & SECURITY BADGES (TRUSTe & DMCA) -->
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <!-- TRUSTe Badge -->
                        <div style="height: 18px; padding: 0 6px; border: 1px solid #00509d; border-radius: 2px; background: #00509d; color: #ffffff; font-size: 9px; font-weight: 800; display: inline-flex; align-items: center; gap: 3px;">
                            <i class="fa-solid fa-check" style="font-size: 9px;"></i>
                            <span>TRUSTe</span>
                        </div>

                        <!-- DMCA Protected Badge -->
                        <div style="height: 18px; padding: 0 6px; border: 1px solid #334155; border-radius: 2px; background: #1E293B; color: #ffffff; font-size: 9px; font-weight: 800; display: inline-flex; align-items: center; gap: 3px;">
                            <i class="fa-solid fa-shield-halved" style="font-size: 9px; color: #E91E63;"></i>
                            <span>DMCA</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- CONTACT DETAILS STRIP (HOTLINE, WHATSAPP, EMAIL, ADDRESS) -->
        <div class="footer-contact-strip" style="margin-top: 40px; padding: 18px 20px; background: #FFF9FC; border: 1px solid #FCE7F3; border-radius: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; font-size: 12px; color: #475569;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-phone" style="color: #E91E63; font-size: 14px;"></i>
                <span>Hotline: <a href="tel:{{ $sitePhone }}" style="font-weight: 800; color: #1E293B; text-decoration: none;">{{ $sitePhone }}</a></span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-brands fa-whatsapp" style="color: #25D366; font-size: 16px;"></i>
                <span>WhatsApp: <a href="https://wa.me/{{ $siteWhatsappFull }}?text=Hello%20{{ urlencode(get_setting('com_name') ?: 'Mini Mama') }}%20Support" target="_blank" style="font-weight: 800; color: #25D366; text-decoration: none;">{{ $siteWhatsapp }}</a></span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-regular fa-envelope" style="color: #8B5CF6; font-size: 14px;"></i>
                <span>Email: <a href="mailto:{{ $siteEmail }}" style="font-weight: 700; color: #1E293B; text-decoration: none;">{{ $siteEmail }}</a></span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-location-dot" style="color: #E91E63; font-size: 14px;"></i>
                <span>Store: <strong>{{ $siteAddress }}</strong></span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-regular fa-clock" style="color: #F59E0B; font-size: 14px;"></i>
                <span>Hours: <strong>9:00 AM - 10:00 PM (Daily)</strong></span>
            </div>
        </div>

        <!-- BOTTOM LEGAL & COPYRIGHT ROW -->
        <div style="margin-top: 26px; font-size: 11px; color: #64748B; line-height: 1.8; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; border-top: 1px solid #FCE7F3; padding-top: 20px;">
            <div>
                ©2009-{{ date('Y') }} {{ get_setting('com_name') ?: 'Mini Mama' }}. All Rights Reserved.
            </div>
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                <a href="{{ route('frontend.privacy') }}" style="color: #64748B; text-decoration: underline;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#64748B'">Privacy Policy</a>
                <span style="color: #CBD5E1;">|</span>
                <a href="{{ route('frontend.returns') }}" style="color: #64748B; text-decoration: underline;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#64748B'">Return & Refund Policy</a>
                <span style="color: #CBD5E1;">|</span>
                <a href="{{ route('frontend.terms') }}" style="color: #64748B; text-decoration: underline;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#64748B'">Terms & Conditions</a>
                <span style="color: #CBD5E1;">|</span>
                <a href="{{ route('frontend.payment_policy') }}" style="color: #64748B; text-decoration: underline;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#64748B'">Payment Policy</a>
                <span style="color: #CBD5E1;">|</span>
                <a href="{{ route('frontend.about') }}" style="color: #64748B; text-decoration: underline;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#64748B'">About Us</a>
                <span style="color: #CBD5E1;">|</span>
                <a href="{{ route('frontend.contact') }}" style="color: #64748B; text-decoration: underline;" onmouseover="this.style.color='#E91E63'" onmouseout="this.style.color='#64748B'">Contact Support</a>
            </div>
        </div>

    </div>

    <!-- FLOATING RIGHT-SIDE ACTION BUTTONS (FEEDBACK & SCROLL TO TOP) - Positioned neatly above the chat widget -->
    <div style="position: fixed; right: 24px; bottom: 100px; display: flex; flex-direction: column; gap: 8px; z-index: 999;">
        <!-- Survey / Feedback Button -->
        <button type="button" onclick="showToast('Customer Feedback Survey: We value your experience!')" title="Feedback" style="width: 38px; height: 38px; background: #ffffff; border: 1px solid #e0e0e0; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #333333; font-size: 15px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
            <i class="fa-regular fa-comment-dots"></i>
        </button>

        <!-- Back to Top Button -->
        <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Back to top" style="width: 38px; height: 38px; background: #ffffff; border: 1px solid #e0e0e0; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #333333; font-size: 15px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
            <i class="fa-solid fa-arrow-up"></i>
        </button>
    </div>

    <style>
        @media (max-width: 900px) {
            .footer-links-grid {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 24px 16px !important;
                min-width: 100% !important;
            }
            .footer-contact-strip {
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
                padding: 16px !important;
            }
        }
        @media (max-width: 480px) {
            .footer-links-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</footer>
