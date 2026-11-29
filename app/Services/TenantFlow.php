<?php

namespace App\Services;

use App\Models\OwnerWebsite;

/** Route the same transaction engine through the current tenant, never a second database. */
final class TenantFlow
{
    private const ROUTES = [
        'courtbook.payments.checkout'=>'gang.sites.payments.checkout',
        'courtbook.payments.success'=>'gang.sites.payments.success',
        'courtbook.payments.cancel'=>'gang.sites.payments.cancel',
        'courtbook.payments.demo'=>'gang.sites.payments.demo',
        'courtbook.bookings.cancel'=>'gang.sites.bookings.cancel',
        'courtbook.bookings'=>'gang.sites.bookings',
        'courtbook.subscriptions'=>'gang.sites.subscriptions',
        'courtbook.my-subscriptions'=>'gang.sites.my-subscriptions',
        'subscriptions.invoice'=>'gang.sites.subscriptions.invoice',
        'subscriptions.stripe.checkout'=>'gang.sites.subscriptions.checkout',
        'subscriptions.stripe.success'=>'gang.sites.subscriptions.success',
        'subscriptions.destroy'=>'gang.sites.subscriptions.destroy',
        'games.index'=>'gang.sites.games',
        'games.show'=>'gang.sites.game',
        'games.join'=>'gang.sites.game.join',
        'games.leave'=>'gang.sites.game.leave',
        'games.payment.checkout'=>'gang.sites.game.payment.checkout',
        'games.payment.balance'=>'gang.sites.game.payment.balance',
        'games.payment.confirm'=>'gang.sites.game.payment.confirm',
        'games.payment.cancel'=>'gang.sites.game.payment.cancel',
        'courtbook.court'=>'gang.sites.court',
    ];

    public static function website(): ?OwnerWebsite
    {
        return request()->attributes->get('tenant_transaction_website');
    }

    public static function url(string $name, mixed $parameters = [], ?OwnerWebsite $website = null, bool $absolute = true): string
    {
        $website ??= self::website();
        if (!$website || !isset(self::ROUTES[$name])) return route($name, $parameters, $absolute);
        $parameters = is_array($parameters) ? $parameters : [$parameters];
        return route(self::ROUTES[$name], array_merge([$website->slug], $parameters), $absolute);
    }

    public static function published(OwnerWebsite $site): OwnerWebsite
    {
        $site = clone $site;
        $site->fill(app(WebsiteDesign::class)->publicSnapshot($site)['settings']);
        return $site;
    }
}
