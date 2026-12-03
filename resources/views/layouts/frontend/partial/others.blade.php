@php
    $site = website();
    $cleanPhone = isset($site->phone) ? preg_replace('/[^0-9]/', '', $site->phone) : '';
    $waPhone = $cleanPhone ? (substr($cleanPhone, 0, 2) === '88' ? $cleanPhone : '88' . $cleanPhone) : '';
@endphp

<div class="chat_social d-none">
    @if ($waPhone)
        <a href="https://wa.me/{{ $waPhone }}" target="_blank" rel="noopener" title="WhatsApp">
            <svg class="svgSizeController mt-2" width="48" height="48" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="19.4395" cy="19.4395" r="19.4395" fill="#16a34a"></circle>
                <path d="M12.9821 10.1115C12.7029 10.7767 11.5862 11.442 10.7486 11.575C10.1902 11.7081 9.35269 11.8411 6.84003 10.7767C3.48981 9.44628 1.39593 6.25317 1.25634 6.12012C1.11674 5.85403 2.13001e-06 4.39053 2.13001e-06 2.92702C2.13001e-06 1.46351 0.83755 0.665231 1.11673 0.399139C1.39592 0.133046 1.8147 1.01506e-06 2.23348 1.01506e-06C2.37307 1.01506e-06 2.51267 1.01506e-06 2.65226 1.01506e-06C2.93144 1.01506e-06 3.21063 -2.02219e-06 3.35022 0.532183C3.62941 1.19741 4.32736 2.66092 4.32736 2.79397C4.46696 2.92702 4.46696 3.19311 4.32736 3.32616C4.18777 3.59225 4.18777 3.59224 3.90858 3.85834C3.76899 3.99138 3.6294 4.12443 3.48981 4.39052C3.35022 4.52357 3.21063 4.78966 3.35022 5.05576C3.48981 5.32185 4.18777 6.38622 5.16491 7.18449C6.42125 8.24886 7.39839 8.51496 7.81717 8.78105C8.09636 8.91409 8.37554 8.9141 8.65472 8.648C8.93391 8.38191 9.21309 7.98277 9.49228 7.58363C9.77146 7.31754 10.0507 7.1845 10.3298 7.31754C10.609 7.45059 12.2841 8.11582 12.5633 8.38191C12.8425 8.51496 13.1217 8.648 13.1217 8.78105C13.1217 8.78105 13.1217 9.44628 12.9821 10.1115Z" transform="translate(12.9597 12.9597)" fill="#FAFAFA"></path>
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
