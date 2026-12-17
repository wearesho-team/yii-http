# Changelog

## [1.18.0] - 2026-12-17

### Changed

- With debug mode off, `ErrorHandler` now gives every `HttpValidationException`
  the same response `name` (`Validation Error`) and `message` (`Validation failed.`)
  so clients can display a consistent summary across models.
  Clients that compare these strings should use HTTP status 400 and the
  `errors` array to identify validation failures. The exception code, field
  errors and debug output are unchanged. [#27](https://github.com/wearesho-team/yii-http/pull/27)

## [1.17.0] - 2026-10-26

### Changed

- Raised the minimum PHP version to 8.4 and updated the requirements for
  `yiisoft/yii2` to `^2.0.54` and `horat1us/yii2-base` to `^1.18` for PHP 8.4
  and 8.5 compatibility.

### Fixed

- `Request::getReferrerBase()` now returns an empty string without a deprecation
  warning when the request has no `Referer` header.

[1.18.0]: https://github.com/wearesho-team/yii-http/compare/1.17.0...1.18.0
[1.17.0]: https://github.com/wearesho-team/yii-http/releases/tag/1.17.0
