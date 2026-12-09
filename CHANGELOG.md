# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.1] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.0.0] - 2026-10-20

### Added

- First public release, under the MIT licence: keeps Magento's calendar working on 2.4.6 – 2.4.7
  with ICU 72 or newer, where most locales no longer carry the AM/PM markers Magento reads
  unguarded. The missing markers are taken from the abbreviated ones, as Magento 2.4.8 does, and
  the module steps aside where Magento already has the fallback. PHP 8.1 – 8.5.
