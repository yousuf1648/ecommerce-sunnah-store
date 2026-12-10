@php
    $site = website();
    $cleanPhone = isset($site->phone) ? preg_replace('/[^0-9]/', '', $site->phone) : '';
    $waPhone = whatsapp_number();
@endphp

<div class="chat_social d-none">
    @if ($waPhone)
        <a href="https://wa.me/{{ $waPhone }}" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp">
            <svg class="svgSizeController mt-2" width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="24" r="24" fill="#25D366"></circle>
                <svg x="12" y="11" width="24" height="26" viewBox="0 0 448 512">
                    <path fill="#fff" d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
                </svg>
            </svg>
        </a>
    @endif
    @if (!empty($site->messenger))
        <a href="{{ $site->messenger }}" target="_blank" rel="noopener" title="Messenger" aria-label="Messenger">
            <svg class="svgSizeController mt-2" width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="ffMsgGrad" x1="0" y1="1" x2="1" y2="0">
                        <stop offset="0" stop-color="#0099FF"></stop>
                        <stop offset="0.6" stop-color="#A033FF"></stop>
                        <stop offset="1" stop-color="#FF5280"></stop>
                    </linearGradient>
                </defs>
                <circle cx="24" cy="24" r="24" fill="url(#ffMsgGrad)"></circle>
                <svg x="12" y="12" width="24" height="24" viewBox="0 0 512 512">
                    <path fill="#fff" d="M256.55 8C116.52 8 8 110.34 8 248.57c0 72.3 29.71 134.78 78.07 177.94 8.35 7.51 6.63 11.86 8.05 58.23A19.92 19.92 0 0 0 122 502.31c52.91-23.3 53.59-25.14 62.56-22.7C337.85 521.8 504 423.7 504 248.57 504 110.34 396.59 8 256.55 8zm149.24 185.13l-73 115.57a37.37 37.37 0 0 1-53.91 9.93l-58.08-43.47a15 15 0 0 0-18 0l-78.37 59.44c-10.46 7.93-24.16-4.6-17.11-15.67l73-115.57a37.36 37.36 0 0 1 53.91-9.93l58.06 43.46a15 15 0 0 0 18 0l78.41-59.38c10.44-7.98 24.14 4.54 17.09 15.62z"></path>
                </svg>
            </svg>
        </a>
    @endif
    @if ($cleanPhone)
        <a href="tel:{{ $site->phone }}" title="Call Us">
            <svg class="svgSizeController mt-2" width="48" height="48" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="19.4395" cy="19.4395" r="19.4395" fill="#15803d"></circle>
                <path d="M19.3929 14.9176C17.752 14.7684 16.2602 14.3209 14.7684 13.7242C14.0226 13.4259 13.1275 13.7242 12.8292 14.4701L11.7849 16.2602C8.65222 14.6193 6.11623 11.9341 4.47529 8.95057L6.41458 7.90634C7.16046 7.60799 7.45881 6.71293 7.16046 5.96705C6.56375 4.47529 6.11623 2.83435 5.96705 1.34259C5.96705 0.596704 5.22117 0 4.47529 0H0.745882C0.298353 0 5.69062e-07 0.298352 5.69062e-07 0.745881C5.69062e-07 3.72941 0.596704 6.71293 1.93929 9.3981C3.87858 13.575 7.30964 16.8569 11.3374 18.7962C14.0226 20.1388 17.0061 20.7355 19.9896 20.7355C20.4371 20.7355 20.7355 20.4371 20.7355 19.9896V16.4094C20.7355 15.5143 20.1388 14.9176 19.3929 14.9176Z" transform="translate(9.07179 9.07178)" fill="white"></path>
            </svg>
        </a>
    @endif
    <a href="javascript:void(0)" id="chat_close" title="Close">
        <svg class="svgSizeController mt-2" width="48" height="48" viewBox="0 0 52 52" fill="#fff" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="26" cy="26" rx="26" ry="26" fill="#374151"></ellipse>
            <rect width="27.1433" height="3.89857" rx="1.94928" transform="translate(18.35 15.6599) scale(0.998038 1.00196) rotate(45)" fill="#fff"></rect>
            <rect width="27.1433" height="3.89857" rx="1.94928" transform="translate(37.5056 18.422) scale(0.998038 1.00196) rotate(135)" fill="#fff"></rect>
        </svg>
    </a>
</div>

<div class="chat_option">
    <span class="text" id="chat_text">
        <a href="javascript:void(0)" style="color:var(--ff-text);">Need help?</a>
        <img id="chat_text_remove" src="{{ asset('images/minus.svg') }}" alt="close" style="cursor:pointer;width:14px;">
    </span>
    <div id="chat_open" title="Contact Support">
        <i class="material-icons" style="color:#fff;font-size:26px;">chat</i>
    </div>
</div>
