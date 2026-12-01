# Changelog

All notable changes to this library are documented in this file. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this library adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.5.0 - 2026-12-01

Follows the API spec at Instant Snap API 1.6.0.

### Added

- `Capture::$pageTitle` and `Capture::$pageDescription`: the page's title, and its description meta tag (or its
  `og:description` when it has no other). Both are `null` when the page has neither, and on captures taken before
  1 December 2026.

## 0.4.0 - 2026-11-15

Follows the API spec's render links (`render-link-vectors.json`).

### Added

- `RenderLink::build(...)`: a signed render link - a URL that is itself a screenshot, for an `<img>` tag, an
  email or a social preview - made locally from a key's render secret and prefix. Nothing is sent.

## 0.3.0 - 2026-11-15

Follows the API spec at Instant Snap API 1.4.0 and Auto Schedule API 1.3.0.

### Added

- `$client->instantSnap->account()` and `$client->autoSchedule->account()`: whose key it is, as an `Account`
  with the key's name and prefix, its product and the email of the member who created it. It never includes the
  key and costs no capture, so it is also a cheap way to check a key works.

## 0.2.0 - 2026-11-15

Follows the API spec at Instant Snap API 1.3.0.

### Added

- `Capture::$url`: the page the capture was asked for, on every capture and on Instant Snap webhook events, as
  Auto Schedule events already had it.
- The error codes of the webhook endpoints API: `webhook_endpoint_not_found` throws `NotFoundException` and
  `webhook_endpoint_limit_reached` throws `PlanLimitException`.

## 0.1.0 - 2026-11-09

### Added

- `Client` for the Instant Snap and Auto Schedule APIs, working with any PSR-18 HTTP client and reading its keys
  from `WSW_INSTANT_SNAP_API_KEY` and `WSW_AUTO_SCHEDULE_API_KEY` when they are not passed in.
- Instant Snap: `capture()`, `captureFile()`, `captureToBucket()`, `get()`, `download()`, `defaults()` and
  `catalog()`, with readonly option and result classes and constants for every known token.
- Auto Schedule: `triggerNow()`.
- The `pressEscape` capture option, and the `sitemap_schedule_not_triggerable` error code (an
  `InvalidRequestException`: a sitemap schedule runs only on its schedule), from API version 1.1.0.
- An Idempotency-Key on every capture, random or your own, reused on retries.
- Retries for rate limits, busy capture slots, unavailable services and connection failures, following the
  API's `retry_after_seconds` hint.
- Timeouts of 180 seconds for captures and 30 seconds for other calls, covering the whole call with its retries,
  applied to a discovered Guzzle or Symfony HttpClient; a retry gets only the time the call has left, and a call
  that runs out of time is not retried.
- Redirects are never followed by a discovered Guzzle or Symfony HttpClient, so the API key is never sent to
  another host; a 3xx answer is thrown as an error.
- `Webhook::verify()`, which checks the `X-WSW-Signature` header and returns a typed event for each event type of
  both products, or `UnknownEvent`.
- One exception class per error kind, all extending `WebsiteScreenshotWorldException`.
- Async Instant Snap captures: `submit()`, `submitToBucket()` and `wait()`, the `timeout` capture option
  (30-300 seconds, async only), the `CaptureStatus::QUEUED` and `CaptureStatus::RUNNING` statuses, and the
  `queue_full` (a `RateLimitException`, not retried) and `capture_expired` (a `CaptureException`) error codes.
  `Capture::$mediaCategory` is nullable, since a queued capture has none yet.
