<?php

namespace App\Support;

use Illuminate\Routing\UrlGenerator;

/**
 * Rewrites "public/..." paths to config('app.public_url') when it is set,
 * so the app works whether the web root is the project root or public/.
 */
class PublicUrlGenerator extends UrlGenerator
{
    public function asset($path, $secure = null)
    {
        return $this->rewritePublic($path) ?? parent::asset($path, $secure);
    }

    public function to($path, $extra = [], $secure = null)
    {
        if (empty($extra) && ($url = $this->rewritePublic($path)) !== null) {
            return $url;
        }

        return parent::to($path, $extra, $secure);
    }

    protected function rewritePublic($path): ?string
    {
        $publicUrl = config('app.public_url');

        if (! $publicUrl || ! is_string($path)
            || ! preg_match('#^/?public(/|$)#', $path, $m)) {
            return null;
        }

        return rtrim($publicUrl, '/').'/'.ltrim(substr($path, strlen($m[0])), '/');
    }
}
