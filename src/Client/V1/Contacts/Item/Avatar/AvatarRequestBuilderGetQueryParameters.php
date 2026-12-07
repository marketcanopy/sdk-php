<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Avatar;

/**
 * Redirects (302) to a short-lived storage URL for the avatar, or returns that URL as JSON when `redirect=false`. This is the stable link carried by `avatarUrl` on contact responses; the storage URL behind it expires and must not be cached in its place.
*/
class AvatarRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $redirect Set to false to receive the storage URL as JSON instead of a 302. Clients that cannot follow a cookie-authenticated redirect from an <img> tag — the desktop shell, which proxies API calls over IPC — use this form and load the returned URL directly.
    */
    public ?bool $redirect = null;
    
    /**
     * @var string|null $v Cache-busting token. Ignored by the server; it carries the avatar file id so a replaced avatar gets a new URL.
    */
    public ?string $v = null;
    
    /**
     * Instantiates a new AvatarRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $redirect Set to false to receive the storage URL as JSON instead of a 302. Clients that cannot follow a cookie-authenticated redirect from an <img> tag — the desktop shell, which proxies API calls over IPC — use this form and load the returned URL directly.
     * @param string|null $v Cache-busting token. Ignored by the server; it carries the avatar file id so a replaced avatar gets a new URL.
    */
    public function __construct(?bool $redirect = null, ?string $v = null) {
        $this->redirect = $redirect;
        $this->v = $v;
    }

}
