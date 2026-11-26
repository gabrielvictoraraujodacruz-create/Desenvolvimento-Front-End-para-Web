@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'canonical' => null,
    'type' => 'website',
    'noindex' => false,
])

@php
    $siteName = setting('site_name');
    $fullTitle = $title ? "{$title} | {$siteName}" : "{$siteName} — ".setting('tagline');
    $metaDescription = \Illuminate\Support\Str::limit(strip_tags($description ?: setting('description')), 160);
    $canonicalUrl = $canonical ?: url()->current();
    $imageUrl = $image ?: asset('images/og-default.png');
    $twitter = setting('twitter_handle');
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
@if ($noindex)
    <meta name="robots" content="noindex, follow">
@else
    <meta name="robots" content="index, follow, max-image-preview:large">
@endif

<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="pt_BR">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $title ?: $fullTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $imageUrl }}">
<meta property="og:image:alt" content="{{ $title ?: $siteName }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title ?: $fullTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $imageUrl }}">
@if ($twitter)
    <meta name="twitter:site" content="{{ $twitter }}">
@endif
