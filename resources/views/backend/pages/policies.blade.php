@extends('backend.layouts.master')

@section('title', 'Website Policy Pages Management')

@section('content')
<style>
    .policy-save-btn {
        background: #0F172A !important;
        color: #FFFFFF !important;
        border: 1px solid #0F172A !important;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.16);
        transition: all 0.2s ease;
    }
    .policy-save-btn:hover {
        background: #E91E63 !important;
        border-color: #E91E63 !important;
        color: #FFFFFF !important;
    }
    .policy-preview-btn {
        background: #FFFFFF !important;
        color: #1E293B !important;
        border: 1px solid #CBD5E1 !important;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .policy-preview-btn:hover {
        background: #F8FAFC !important;
        border-color: #94A3B8 !important;
        color: #0F172A !important;
    }
    .policy-tab-btn {
        background: #F1F5F9 !important;
        color: #334155 !important;
        border: 1px solid #E2E8F0 !important;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.18s ease;
    }
    .policy-tab-btn:hover {
        background: #E2E8F0 !important;
        color: #0F172A !important;
    }
    .policy-tab-btn.is-active {
        background: #0F172A !important;
        color: #FFFFFF !important;
        border-color: #0F172A !important;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.20);
    }
    .policy-template-btn {
        background: #FFF7ED !important;
        color: #EA580C !important;
        border: 1px solid #FDBA74 !important;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .policy-template-btn:hover {
        background: #EA580C !important;
        color: #FFFFFF !important;
        border-color: #EA580C !important;
    }
    /* Crisp Summernote Editor & Reset Fix */
    .note-editor.note-frame {
        border: 1px solid #CBD5E1 !important;
        border-radius: 10px !important;
        overflow: hidden;
        background: #FFFFFF;
    }
    .note-toolbar {
        background: #F8FAFC !important;
        border-bottom: 1px solid #E2E8F0 !important;
        padding: 8px 10px !important;
    }
    .note-toolbar .note-btn {
        background: #FFFFFF !important;
        color: #334155 !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 5px !important;
        padding: 4px 8px !important;
        font-size: 12px !important;
    }
    .note-toolbar .note-btn:hover,
    .note-toolbar .note-btn.active {
        background: #0F172A !important;
        color: #FFFFFF !important;
        border-color: #0F172A !important;
    }
    .note-editable {
        background: #FFFFFF !important;
        color: #1E293B !important;
        font-size: 14px !important;
        line-height: 1.75 !important;
        padding: 18px 22px !important;
        min-height: 320px;
    }
    .note-editable h2, .note-editable h3, .note-editable h4 {
        font-weight: 800 !important;
        color: #0F172A !important;
        margin: 14px 0 8px !important;
        line-height: 1.3 !important;
    }
    .note-editable h2 { font-size: 20px !important; }
    .note-editable h3 { font-size: 16px !important; }
    .note-editable p { margin: 0 0 10px !important; }
    .note-editable ul { list-style: disc !important; padding-left: 22px !important; margin: 8px 0 12px !important; }
    .note-editable ol { list-style: decimal !important; padding-left: 22px !important; margin: 8px 0 12px !important; }
    .note-editable li { margin-bottom: 4px !important; }
    .dark-theme .policy-panel {
        background: #151b2e !important;
        border-color: #242f49 !important;
    }
</style>

<div class="p-4 md:p-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-orange-500 mb-1">
                <i class="feather icon-file-text"></i> Website Legal & Information Pages
            </div>
            <h1 class="text-2xl font-black text-slate-800 dark:text-white">Policy Pages Editor</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Edit your store policies and About Us page cleanly with formatted headings, bold text &amp; bullet lists — no HTML code needed.
            </p>
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('frontend.privacy') }}" id="livePreviewPolicyLink" target="_blank" class="policy-preview-btn">
                <i class="feather icon-external-link"></i> Live Preview
            </a>
            <button type="submit" form="policiesForm" class="policy-save-btn">
                <i class="feather icon-save"></i> Save All Policies
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between text-emerald-800 text-sm font-semibold">
            <div class="flex items-center gap-2">
                <i class="feather icon-check-circle text-lg text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
        </div>
    @endif

    <!-- Policy Tabs & Form -->
    <form id="policiesForm" method="POST" action="{{ route('setting.policies.update') }}">
        @csrf

        <!-- Policy Navigation Pills -->
        <div class="flex gap-2 border-b border-slate-200 pb-3 mb-6 overflow-x-auto" style="display: flex; gap: 8px; flex-wrap: nowrap; overflow-x: auto;">
            <button type="button" onclick="switchPolicyTab('privacy', this, '{{ route('frontend.privacy') }}')" class="policy-tab-btn is-active">
                <i class="feather icon-shield"></i> Privacy Policy
            </button>
            <button type="button" onclick="switchPolicyTab('returns', this, '{{ route('frontend.returns') }}')" class="policy-tab-btn">
                <i class="feather icon-rotate-ccw"></i> Return &amp; Refund
            </button>
            <button type="button" onclick="switchPolicyTab('shipping', this, '{{ route('frontend.shipping') }}')" class="policy-tab-btn">
                <i class="feather icon-truck"></i> Shipping &amp; Delivery
            </button>
            <button type="button" onclick="switchPolicyTab('terms', this, '{{ route('frontend.terms') }}')" class="policy-tab-btn">
                <i class="feather icon-file-text"></i> Terms &amp; Conditions
            </button>
            <button type="button" onclick="switchPolicyTab('payment', this, '{{ route('frontend.payment_policy') }}')" class="policy-tab-btn">
                <i class="feather icon-credit-card"></i> Payment Policy
            </button>
            <button type="button" onclick="switchPolicyTab('about', this, '{{ route('frontend.about') }}')" class="policy-tab-btn">
                <i class="feather icon-info"></i> About Us
            </button>
        </div>

        <!-- 1. PRIVACY POLICY PANEL -->
        <div id="policy-privacy" class="policy-panel block bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Privacy &amp; Cookie Policy</h3>
                    <p class="text-xs text-slate-500">Public URL: <a href="{{ route('frontend.privacy') }}" target="_blank" class="text-blue-600 underline">{{ route('frontend.privacy') }}</a></p>
                </div>
                <button type="button" onclick="loadDefaultTemplate('privacy')" class="policy-template-btn">
                    <i class="feather icon-refresh-cw mr-1"></i> Load Recommended Template
                </button>
            </div>
            <textarea name="policy_privacy" id="textarea_privacy" class="policy-wysiwyg w-full">{{ get_setting('policy_privacy') }}</textarea>
        </div>

        <!-- 2. RETURN & REFUND POLICY PANEL -->
        <div id="policy-returns" class="policy-panel hidden bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Return, Exchange &amp; Refund Policy</h3>
                    <p class="text-xs text-slate-500">Public URL: <a href="{{ route('frontend.returns') }}" target="_blank" class="text-blue-600 underline">{{ route('frontend.returns') }}</a></p>
                </div>
                <button type="button" onclick="loadDefaultTemplate('returns')" class="policy-template-btn">
                    <i class="feather icon-refresh-cw mr-1"></i> Load Recommended Template
                </button>
            </div>
            <textarea name="policy_returns" id="textarea_returns" class="policy-wysiwyg w-full">{{ get_setting('policy_returns') }}</textarea>
        </div>

        <!-- 3. SHIPPING & DELIVERY POLICY PANEL -->
        <div id="policy-shipping" class="policy-panel hidden bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Shipping &amp; Delivery Policy</h3>
                    <p class="text-xs text-slate-500">Public URL: <a href="{{ route('frontend.shipping') }}" target="_blank" class="text-blue-600 underline">{{ route('frontend.shipping') }}</a></p>
                </div>
                <button type="button" onclick="loadDefaultTemplate('shipping')" class="policy-template-btn">
                    <i class="feather icon-refresh-cw mr-1"></i> Load Recommended Template
                </button>
            </div>
            <textarea name="policy_shipping" id="textarea_shipping" class="policy-wysiwyg w-full">{{ get_setting('policy_shipping') }}</textarea>
        </div>

        <!-- 4. TERMS & CONDITIONS PANEL -->
        <div id="policy-terms" class="policy-panel hidden bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Terms &amp; Conditions of Service</h3>
                    <p class="text-xs text-slate-500">Public URL: <a href="{{ route('frontend.terms') }}" target="_blank" class="text-blue-600 underline">{{ route('frontend.terms') }}</a></p>
                </div>
                <button type="button" onclick="loadDefaultTemplate('terms')" class="policy-template-btn">
                    <i class="feather icon-refresh-cw mr-1"></i> Load Recommended Template
                </button>
            </div>
            <textarea name="policy_terms" id="textarea_terms" class="policy-wysiwyg w-full">{{ get_setting('policy_terms') }}</textarea>
        </div>

        <!-- 5. PAYMENT POLICY PANEL -->
        <div id="policy-payment" class="policy-panel hidden bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Payment &amp; Billing Policy</h3>
                    <p class="text-xs text-slate-500">Public URL: <a href="{{ route('frontend.payment_policy') }}" target="_blank" class="text-blue-600 underline">{{ route('frontend.payment_policy') }}</a></p>
                </div>
                <button type="button" onclick="loadDefaultTemplate('payment')" class="policy-template-btn">
                    <i class="feather icon-refresh-cw mr-1"></i> Load Recommended Template
                </button>
            </div>
            <textarea name="policy_payment" id="textarea_payment" class="policy-wysiwyg w-full">{{ get_setting('policy_payment') }}</textarea>
        </div>

        <!-- 6. ABOUT US PANEL -->
        <div id="policy-about" class="policy-panel hidden bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">About Us, Our Story &amp; Store Location</h3>
                    <p class="text-xs text-slate-500">Public URL: <a href="{{ route('frontend.about') }}" target="_blank" class="text-blue-600 underline">{{ route('frontend.about') }}</a></p>
                </div>
                <button type="button" onclick="loadDefaultTemplate('about')" class="policy-template-btn">
                    <i class="feather icon-refresh-cw mr-1"></i> Load Recommended Template
                </button>
            </div>
            <textarea name="policy_about" id="textarea_about" class="policy-wysiwyg w-full">{{ get_setting('policy_about') }}</textarea>
        </div>

        <!-- Submit Button Bottom -->
        <div class="mt-6 flex justify-end">
            <button type="submit" class="policy-save-btn">
                <i class="feather icon-save text-sm"></i> Save All Policy Pages
            </button>
        </div>
    </form>
</div>
@endsection

@push('js')
<script>
    function switchPolicyTab(tabId, btn, previewUrl) {
        document.querySelectorAll('.policy-panel').forEach(p => {
            p.classList.remove('block');
            p.classList.add('hidden');
        });
        const panel = document.getElementById('policy-' + tabId);
        if (panel) {
            panel.classList.remove('hidden');
            panel.classList.add('block');
        }

        document.querySelectorAll('.policy-tab-btn').forEach(b => {
            b.classList.remove('is-active');
        });
        if (btn) {
            btn.classList.add('is-active');
        }
        if (previewUrl) {
            const link = document.getElementById('livePreviewPolicyLink');
            if (link) link.href = previewUrl;
        }
    }

    const defaultTemplates = {
        privacy: `<h3>1. Overview & Data Protection</h3>
<p>At <strong>{{ get_setting('com_name') ?: 'Mini & Mama' }}</strong>, protecting the privacy of our visitors and customers is of highest priority. We use industry-standard SSL encryption to protect your sensitive personal details.</p>

<h3>2. Information We Collect</h3>
<ul>
  <li><strong>Contact Details:</strong> Customer full name, email address, mobile phone number.</li>
  <li><strong>Shipping Addresses:</strong> Division, District, Area, and postal address.</li>
  <li><strong>Order History:</strong> Product items ordered, quantities, invoices, and payment statuses.</li>
</ul>

<h3>3. Security & Third Parties</h3>
<p>We do not sell, rent, or trade your personally identifiable information to external third parties. Information is strictly shared only with trusted delivery couriers to fulfill your orders.</p>`,

        returns: `<h3>7-Day Easy Return & Refund Guarantee</h3>
<p>We take pride in our product quality. If your received item has defects, sizing problems, or is not as described, you can request a return or exchange within <strong>7 calendar days</strong> of receiving your parcel.</p>

<h3>Conditions for Return:</h3>
<ul>
  <li>Items must be unused, unwashed, and in original condition with all tags and protective packaging.</li>
  <li>Proof of purchase (Order Number or phone number) must be provided.</li>
</ul>

<h3>How to Request an Exchange or Refund:</h3>
<ol>
  <li>Contact our support team on WhatsApp at <strong>{{ get_setting('com_phone') ?: '01910-405112' }}</strong> with your Order Number.</li>
  <li>Our team will arrange courier pickup or provide return shipment instructions.</li>
  <li>Upon receiving the package, your refund will be disbursed to your bKash/Nagad wallet or original payment method within 48 business hours.</li>
</ol>`,

        shipping: `<h3>Nationwide Shipping & Delivery Policy</h3>
<p>We deliver parcels across all 64 districts in Bangladesh with rapid delivery times.</p>

<h3>Delivery Charges & Timeframes:</h3>
<ul>
  <li><strong>Inside Dhaka City:</strong> Delivery charge is <strong>৳ 70</strong> (24 to 48 hours delivery).</li>
  <li><strong>Outside Dhaka (All Divisions & Districts):</strong> Delivery charge is <strong>৳ 150</strong> (2 to 4 business days) — <strong>৳ 150 advance payment required via bKash or Bank Transfer</strong>.</li>
</ul>

<h3>Order Tracking:</h3>
<p>Every parcel receives real-time tracking updates. You can track your shipment live using your Order Number and phone number on our website.</p>`,

        terms: `<h3>1. Terms of Service Acceptance</h3>
<p>By browsing or making a purchase on <strong>{{ get_setting('com_name') ?: 'Mini & Mama' }}</strong>, you agree to be bound by these Terms and Conditions. Please review them carefully.</p>

<h3>2. Orders & Guest Checkout</h3>
<p>Both registered members and guest customers are welcome to place orders without creating a mandatory account. All orders placed are subject to stock availability and confirmation.</p>

<h3>3. Pricing & Billing</h3>
<p>All prices listed on the site are in Bangladeshi Taka (৳ / BDT). There are no hidden fees or undisclosed surcharges.</p>`,

        payment: `<h3>Payment & Billing Policy</h3>
<p>We offer secure and convenient payment options for all our shoppers.</p>

<h3>Accepted Payment Methods:</h3>
<ul>
  <li><strong>Cash on Delivery (COD):</strong> Pay cash at your doorstep when you receive and inspect your parcel (Inside Dhaka full COD; Outside Dhaka remaining balance via COD after ৳ 150 advance).</li>
  <li><strong>bKash &amp; Bank Transfer:</strong> Used for Outside Dhaka ৳ 150 advance delivery payment or instant online payments.</li>
  <li><strong>Cards &amp; Digital Wallets:</strong> Visa, Mastercard, bKash, Nagad, and Rocket supported.</li>
</ul>

<h3>Payment Security:</h3>
<p>All online transactions are verified securely. We never store credit/debit card PINs or full security CVV numbers.</p>`,

        about: `<h3>About {{ get_setting('com_name') ?: 'Mini & Mama' }}</h3>
<p>Welcome to <strong>{{ get_setting('com_name') ?: 'Mini & Mama' }}</strong> — your trusted online fashion, kids, accessories &amp; lifestyle store in Bangladesh.</p>

<h3>Our Story</h3>
<p>Started with the belief that <strong>Happiness Matters</strong>, we bring hand-picked, trendy, and affordable products for mothers, kids, and families across all 64 districts.</p>

<h3>Store Location &amp; Contact</h3>
<p><strong>Address:</strong> {{ get_setting('com_address') ?: 'Shah Ali Plaza, Mirpur-1216, Dhaka' }}<br>
<strong>Phone / WhatsApp:</strong> {{ get_setting('com_phone') ?: '01910-405112' }}<br>
<strong>Email:</strong> {{ get_setting('com_email') ?: 'support@minimama.com.bd' }}</p>`
    };

    $(document).ready(function() {
        if ($.fn.summernote) {
            $('.policy-wysiwyg').summernote({
                height: 320,
                placeholder: 'Write or paste formatted content here (or click Load Recommended Template)...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['fullscreen']]
                ]
            });
        }

        $('#policiesForm').on('submit', function() {
            if ($.fn.summernote) {
                $('.policy-wysiwyg').each(function() {
                    $(this).val($(this).summernote('code'));
                });
            }
        });
    });

    function loadDefaultTemplate(type) {
        if (confirm('Load the recommended template for ' + type + '? Any unsaved edits in this tab will be replaced.')) {
            const $ta = $('#textarea_' + type);
            if ($ta.length && $.fn.summernote) {
                $ta.summernote('code', defaultTemplates[type]);
            } else if ($ta.length) {
                $ta.val(defaultTemplates[type]);
            }
        }
    }
</script>
@endpush
