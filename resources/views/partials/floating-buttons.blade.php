{{-- Nigerian-market quick actions: WhatsApp click-to-chat & Call Now. --}}
@php
    $whatsapp = setting('whatsapp_number', config('xlaundry.contact.whatsapp'));
    $callNow = setting('contact_phone', config('xlaundry.contact.phone'));
@endphp
@if ($whatsapp || $callNow)
    <div class="xl-floating-actions" style="position:fixed;right:20px;bottom:90px;z-index:99;display:flex;flex-direction:column;gap:12px;">
        @if ($whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" rel="noopener"
               title="Chat on WhatsApp"
               style="width:52px;height:52px;border-radius:50%;background:#25D366;color:#fff;display:flex;align-items:center;justify-content:center;font-size:24px;box-shadow:0 6px 18px rgba(0,0,0,.2);">
                <i class="fab fa-whatsapp"></i>
            </a>
        @endif
        @if ($callNow)
            <a href="tel:{{ $callNow }}" title="Call Now"
               style="width:52px;height:52px;border-radius:50%;background:var(--theme-color,#0d6efd);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;box-shadow:0 6px 18px rgba(0,0,0,.2);">
                <i class="fas fa-phone"></i>
            </a>
        @endif
    </div>
@endif
