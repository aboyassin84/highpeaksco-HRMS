@php
    $ogTitle = config('app.company_name');
    $ogDescription = 'منظومة الشؤون الإدارية — ' . config('app.company_name');
    $ogUrl = url('/');
    $ogImage = asset('og-image.jpg');
@endphp
<meta name="application-name" content="{{ $ogTitle }}">
<meta name="apple-mobile-web-app-title" content="{{ $ogTitle }}">
<meta property="og:locale" content="ar_AR">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $ogTitle }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $ogUrl }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:alt" content="{{ $ogTitle }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<link rel="image_src" href="{{ $ogImage }}">
