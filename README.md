<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# ICU Calendar Fix

**Keeps Magento's calendar working on 2.4.6 – 2.4.7 with ICU 72 or newer, in every language.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.5-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)

[Why](#why) · [What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Documentation](https://github.com/smcstylus/magento2-icu-calendar-fix#readme)

<br>

<a href="media/readme/calendar-romanian.png"><img src="media/readme/calendar-romanian.png" alt="The Magento admin in Romanian with a date picker open on a grid filter, the calendar the module keeps from being dropped" width="900"></a>

<sub>The date picker in a non-English interface language: the calendar block the module keeps rendering on ICU 72 and newer (demo data).</sub>

</div>

---

## Why

Magento builds the date picker settings from the locale data of the PHP intl extension (ICU).
From ICU 72 most locales no longer carry the `AmPmMarkers` table, and Magento 2.4.6 – 2.4.7
read it without a check:

```
main.CRITICAL: Exception: Warning: Trying to access array offset on value of type null
in vendor/magento/framework/View/Element/Html/Calendar.php on line 114
```

The calendar block is dropped, so in Romanian, French, German, Italian and most other store
views:

- the date fields of the advanced search page get no calendar;
- products with a date custom option lose their date picker;
- the admin, in those interface languages, can fail on pages with a date field.

English keeps working, which is why it often goes unnoticed. Magento fixed it in 2.4.8.

## What it does

<table>
<tr>
<td width="33%" valign="top">

### 📅 Calendar kept
A plugin on `Calendar::toHtml()` lets the block render and fills the missing AM/PM words from
the abbreviated markers, exactly as Magento 2.4.8 does ("a.m."/"p.m." in Romanian).

</td>
<td width="33%" valign="top">

### 🎯 One warning only
Only that warning, only from `Calendar.php`, only during the render. Every other error goes
on to Magento's handler.

</td>
<td width="33%" valign="top">

### 🚪 Steps aside
Where Magento already falls back (2.4.8 and later, or a local patch), the call passes straight
through.

</td>
</tr>
<tr>
<td valign="top">

### 🧩 No rewrite
No class preference and no Magento file changed: it survives composer updates and sits next to
other modules.

</td>
<td valign="top">

### 🔎 Status in the admin
**SMCstylus Tools → ICU Calendar Fix → About** shows whether this store needs the guard and
its ICU version.

</td>
<td valign="top">

### ⚙️ Nothing to set
No settings, no database tables.

</td>
</tr>
</table>

**Status in the admin**

<a href="media/readme/admin-about.png"><img src="media/readme/admin-about.png" alt="The About page of the module: whether this store needs the guard, the ICU version and what the module does" width="900"></a>

<sub>SMCstylus Tools, ICU Calendar Fix, About: whether the guard is active or not needed on this store, and its ICU version.</sub>

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 – 2.4.7 (on 2.4.8 and later it is not needed and
  steps aside)
- PHP 8.1 – 8.5 with the intl extension
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) >= 1.8.4

## Install

```bash
composer require smcstylus/module-icu-calendar-fix
bin/magento module:enable SMCstylus_IcuCalendarFix
bin/magento setup:upgrade
bin/magento setup:di:compile   # production mode
bin/magento cache:flush
```

**Update:** `composer update smcstylus/module-icu-calendar-fix`, then `bin/magento setup:upgrade`, `setup:di:compile` (production mode) and `cache:flush`.

Check: open `/catalogsearch/advanced/` in a non-English store view. The page source has the
calendar settings (`closeText` in that language) and `var/log/exception.log` gets no new
`Calendar.php` lines.

## Links

- Repository: <https://github.com/smcstylus/magento2-icu-calendar-fix>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-icu-calendar-fix/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-icu-calendar-fix>

## License

MIT. See [LICENSE](LICENSE).

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
