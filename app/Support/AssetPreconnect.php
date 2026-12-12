<?php

namespace App\Support;

class AssetPreconnect
{
    public function origin(): ?string
    {
        if (! config('app.asset_preconnect')) {
            return null;
        }

        $assetUrl = config('app.asset_url');

        if (! is_string($assetUrl) || filter_var($assetUrl, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $parts = parse_url($assetUrl);

        $scheme = strtolower($parts['scheme'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true) || ! isset($parts['host']) || isset($parts['user'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        return $scheme.'://'.$host.$port;
    }
}
