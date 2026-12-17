# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v2.4.1] - 2026-12-17

### Fixed

- `DefaultErrorHandler` reads the response only when the exception has `getResponse()`. A Guzzle 8 `RequestException` that is not a `ResponseException` has no such method, so the handler caused an `Error`.

## [v2.4.0] - 2026-12-10

### Changed

- Allow `guzzlehttp/guzzle` 8 and `doctrine/annotations` 2. The 7 and 1 lines still work.

## [v2.2.0] - 2022-05-13

### Added

- Error handler for failed response

## [v2.1.1] - 2021-09-29

### Fixed

- Fix exception message retrieving from error collection

## [v2.1.0] - 2021-07-02

### Changed

- Increase code coverage

## [v2.0.0] - 2021-06-23
### Added

- Add new file entity to serialize

### Changed

- Refactor factories
- Update jms/serializer to 3+ version
- Update guzzle to 7+ version

### Deprecated

- Deprecate SignNow\Rest\EntityManagerFactory

### Fixed

- Fix array type mapping
- Fix FileLink type formatting for multipart
- Fix SplFileInfo type formatting for multipart

## [v1.0.1] - 2021-04-16

### Fixed

- Add required php extension to composer.json

## [v1.0.0] - 2019-10-23

### Added

- Initial release