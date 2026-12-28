# `$uptimeRobot->thirdPartyProviders->all()`

> UptimeRobot API v3 · `GET /third-party-providers/catalog`

Iterate lazily over every item of list(), across all pages.

The whole catalog, ascending by ID; search() finds a provider by name. The cursor is the ID that next of the previous page holds. A page may be empty although more follow, so go by hasMore, as all() does, not by the number of items (according to the specification; not verified live).

## Signature

```php
public function all(?int $limit = null): Paginator
```

## Parameters

| Name | Type | Required | Description |
| --- | --- | --- | --- |
| `$limit` | `int\|null` | no | Providers per page, from 1 to 100, which is also the default, according to the specification. |

## Returns

`Paginator<ThirdPartyProviderSummary>`

## Example

```php
use GoSuccess\UptimeRobot\UptimeRobot;

$uptimeRobot = new UptimeRobot('your-api-key');

foreach ($uptimeRobot->thirdPartyProviders->all() as $item) {
    // ...
}
```
