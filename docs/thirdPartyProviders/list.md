# `$uptimeRobot->thirdPartyProviders->list()`

> UptimeRobot API v3 · `GET /third-party-providers/catalog`

List third-party providers

Browse available providers by increasing ID without a search term. Continue with nextCursorId until it is null, even after an empty page. isTracked applies to the current account. Use the provider detail endpoint to list components.

The whole catalog, ascending by ID; search() finds a provider by name. The cursor is the ID that next of the previous page holds. A page may be empty although more follow, so go by hasMore, as all() does, not by the number of items (according to the specification; not verified live).

## Signature

```php
public function list(?int $cursor = null, ?int $limit = null): Page
```

## Parameters

| Name | Type | Required | Description |
| --- | --- | --- | --- |
| `$cursor` | `int\|null` | no | The cursor of the page to return, as the previous page reported it; null for the first page. |
| `$limit` | `int\|null` | no | Providers per page, from 1 to 100, which is also the default, according to the specification. |

## Returns

`Page<ThirdPartyProviderSummary>`

## Example

```php
use GoSuccess\UptimeRobot\UptimeRobot;

$uptimeRobot = new UptimeRobot('your-api-key');

$result = $uptimeRobot->thirdPartyProviders->list();
```
