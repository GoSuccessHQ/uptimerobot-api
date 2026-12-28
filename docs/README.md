# API Reference

One page per method of the UptimeRobot API v3 client `UptimeRobot`. See the [README](../README.md) for an introduction and [examples/](../examples/) for runnable scripts.

```php
$uptimeRobot = new UptimeRobot('your-api-key');
```

## `monitors`

Monitors: create, read, change, pause, start and delete them, and read their uptime and response time statistics.

- [`list()`](monitors/list.md) — List monitors
- [`all()`](monitors/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](monitors/get.md) — Get a monitor by ID
- [`create()`](monitors/create.md) — Create a monitor
- [`update()`](monitors/update.md) — Update a monitor
- [`delete()`](monitors/delete.md) — Delete a monitor
- [`pause()`](monitors/pause.md) — Pause a monitor
- [`start()`](monitors/start.md) — Start a monitor
- [`reset()`](monitors/reset.md) — Reset stats for a monitor
- [`uptimeStats()`](monitors/uptimeStats.md) — Get the uptime statistics of all monitors
- [`uptime()`](monitors/uptime.md) — Get monitor uptime statistics
- [`responseTimeStats()`](monitors/responseTimeStats.md) — Get monitor response time statistics
- [`thirdPartyServiceStatus()`](monitors/thirdPartyServiceStatus.md) — Get the current status of a third party service
- [`thirdPartyServiceIncidents()`](monitors/thirdPartyServiceIncidents.md) — Get the incident history of a third party service
- [`thirdPartyServiceIncident()`](monitors/thirdPartyServiceIncident.md) — Get one incident of a third party service
- [`thirdPartyServiceAlerts()`](monitors/thirdPartyServiceAlerts.md) — Get the activity log of a third party service incident
- [`thirdPartyServiceMaintenances()`](monitors/thirdPartyServiceMaintenances.md) — Get the upcoming maintenance windows of a third party service
- [`responseTimeStatsByRegion()`](monitors/responseTimeStatsByRegion.md) — Get monitor response time statistics by region

## `bulkMonitors`

Pause, start or change the monitors of a monitor group and/or with a tag at once.

- [`pause()`](bulkMonitors/pause.md) — Pause the monitors of a group and/or with a tag
- [`start()`](bulkMonitors/start.md) — Start the paused monitors of a group and/or with a tag
- [`update()`](bulkMonitors/update.md) — Change settings of the monitors of a group and/or with a tag

## `monitorGroups`

Monitor groups: named sets of monitors. A monitor is in one group at most; the monitors in none report the groupId 0.

- [`list()`](monitorGroups/list.md) — List monitor groups
- [`all()`](monitorGroups/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](monitorGroups/get.md) — Get a monitor group by ID
- [`create()`](monitorGroups/create.md) — Create a monitor group
- [`update()`](monitorGroups/update.md) — Update a monitor group
- [`delete()`](monitorGroups/delete.md) — Delete a monitor group

## `maintenanceWindows`

Maintenance windows: one-time or recurring periods that suppress the alerts of the monitors assigned to them.

- [`list()`](maintenanceWindows/list.md) — List maintenance windows
- [`all()`](maintenanceWindows/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](maintenanceWindows/get.md) — Get a maintenance window by ID
- [`create()`](maintenanceWindows/create.md) — Create a maintenance window
- [`update()`](maintenanceWindows/update.md) — Update a maintenance window
- [`delete()`](maintenanceWindows/delete.md) — Delete a maintenance window

## `incidents`

Incidents: the downtimes and slow responses of the monitors, with their root cause, activity log and the alerts sent. Incident IDs are strings of digits.

- [`list()`](incidents/list.md) — List incidents
- [`all()`](incidents/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](incidents/get.md) — Get an incident by ID
- [`activityLog()`](incidents/activityLog.md) — Get incident activity log
- [`allActivity()`](incidents/allActivity.md) — Iterate lazily over every item of activityLog(), across all pages
- [`alerts()`](incidents/alerts.md) — Get incident sent alerts
- [`allAlerts()`](incidents/allAlerts.md) — Iterate lazily over every item of alerts(), across all pages

## `incidentComments`

Comments on incidents, optionally published on the status page. Requires the plan feature incident-comments.

- [`list()`](incidentComments/list.md) — List incident comments
- [`all()`](incidentComments/all.md) — Iterate lazily over every item of list(), across all pages
- [`create()`](incidentComments/create.md) — Create incident comment
- [`update()`](incidentComments/update.md) — Update an incident comment
- [`delete()`](incidentComments/delete.md) — Delete incident comment

## `statusPages`

Public status pages: the monitors they show, their design and whether they are published.

- [`list()`](statusPages/list.md) — List PSPs
- [`all()`](statusPages/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](statusPages/get.md) — Get a PSP by ID
- [`create()`](statusPages/create.md) — Create a status page
- [`update()`](statusPages/update.md) — Update a status page
- [`delete()`](statusPages/delete.md) — Delete a PSP

## `announcements`

Announcements on status pages: information, maintenance and issue notices, which are also delivered to the subscribers of the page. Requires the plan feature psp-subscribers.

- [`list()`](announcements/list.md) — List announcements
- [`all()`](announcements/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](announcements/get.md) — Get an announcement by ID
- [`create()`](announcements/create.md) — Create an announcement
- [`update()`](announcements/update.md) — Update an announcement
- [`pin()`](announcements/pin.md) — Pin an announcement
- [`unpin()`](announcements/unpin.md) — Unpin an announcement
- [`delete()`](announcements/delete.md) — Delete an announcement

## `alertContacts`

Personal alert contacts: the e-mail addresses, phone numbers and mobile app devices of the account that monitors alert. Team channels such as Slack are integrations.

- [`list()`](alertContacts/list.md) — List personal alert contacts
- [`all()`](alertContacts/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](alertContacts/get.md) — Get a personal alert contact by ID
- [`create()`](alertContacts/create.md) — Create a personal alert contact
- [`update()`](alertContacts/update.md) — Update a personal alert contact
- [`delete()`](alertContacts/delete.md) — Delete a personal alert contact

## `integrations`

Integrations: the team channels that monitors alert, such as Slack, Microsoft Teams, PagerDuty or webhooks. Monitors assign them like personal alert contacts, by ID.

- [`list()`](integrations/list.md) — List Integrations
- [`all()`](integrations/all.md) — Iterate lazily over every item of list(), across all pages
- [`get()`](integrations/get.md) — Get an integration by ID
- [`create()`](integrations/create.md) — Create an Integration
- [`update()`](integrations/update.md) — Update an Integration
- [`delete()`](integrations/delete.md) — Delete an Integration

## `user`

The account the API key belongs to: its plan and its alert contacts.

- [`me()`](user/me.md) — Get current user
- [`alertContacts()`](user/alertContacts.md) — Get alert contacts
- [`allAlertContacts()`](user/allAlertContacts.md) — Get all alert contacts

## `thirdPartyProviders`

The catalog of the providers a THIRD_PARTY_SERVICE monitor can track, with their state and components.

- [`list()`](thirdPartyProviders/list.md) — List third-party providers
- [`all()`](thirdPartyProviders/all.md) — Iterate lazily over every item of list(), across all pages
- [`search()`](thirdPartyProviders/search.md) — Search third-party providers
- [`get()`](thirdPartyProviders/get.md) — Get a third-party provider
- [`searchComponents()`](thirdPartyProviders/searchComponents.md) — Search the components of a third-party provider

## `thirdPartyServices`

The THIRD_PARTY_SERVICE monitors of the account as a whole, across the providers they track.

- [`maintenances()`](thirdPartyServices/maintenances.md) — Get the upcoming maintenance windows across all third party services

## `tags`

Tags of monitors. They are created by naming them on a monitor.

- [`list()`](tags/list.md) — List user tags
- [`all()`](tags/all.md) — Iterate lazily over every item of list(), across all pages
- [`delete()`](tags/delete.md) — Delete a tag

## `stormProtection`

Storm protection: the account-wide grouping of alerts when many monitors go down at once.

- [`get()`](stormProtection/get.md) — Get storm protection settings
- [`update()`](stormProtection/update.md) — Update storm protection settings
