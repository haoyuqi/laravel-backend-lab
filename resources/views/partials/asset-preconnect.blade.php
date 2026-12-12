@php($assetOrigin = app(\App\Support\AssetPreconnect::class)->origin())
@if ($assetOrigin !== null)
    <link rel="dns-prefetch" href="{{ $assetOrigin }}">
    <link rel="preconnect" href="{{ $assetOrigin }}" crossorigin>
@endif
