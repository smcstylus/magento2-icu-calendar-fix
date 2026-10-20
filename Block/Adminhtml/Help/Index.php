<?php
/**
 * SMCstylus_IcuCalendarFix – Help page block.
 *
 * The manual. Content only: the shared template in SMCstylus_MainCore
 * turns these sections into the page.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-icu-calendar-fix
 */

declare(strict_types=1);

namespace SMCstylus\IcuCalendarFix\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_IcuCalendarFix';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-calendar-check-line';
    }

    /**
     * @inheritdoc
     */
    public function getConfigUrl(): ?string
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcicucalendarfix/about/index');
    }

    /**
     * @inheritdoc
     */
    public function getDocSections(): array
    {
        return [
            [
                'id' => 'problem',
                'title' => (string)__('The problem'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Magento builds the date picker settings in `Magento\Framework\View\Element\Html\Calendar`, from the locale data of the PHP intl extension (ICU). From ICU 72 most locales, Romanian, French, German and Italian among them, no longer carry the `AmPmMarkers` table. Magento 2.4.6 and 2.4.7 read it without a check, PHP raises a warning, Magento turns it into an exception and the calendar block is dropped.')],
                    ['type' => 'ul', 'items' => [
                        (string)__('The date fields of the advanced search page get no calendar.'),
                        (string)__('Products with a date custom option lose their date picker.'),
                        (string)__('`var/log/exception.log` collects "Trying to access array offset on null" from `Calendar.php` line 114.'),
                        (string)__('English locales keep working, which hides the problem on stores tested only in English.'),
                    ]],
                ],
            ],
            [
                'id' => 'how-it-works',
                'title' => (string)__('How the fix works'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('A plugin on `Calendar::toHtml()` installs an error handler for the length of the render. It ignores one warning only: reading an offset of null, raised from Magento\'s own `Calendar.php`. Every other error goes on to the handler that was there before, which is Magento\'s. When Magento then assigns the empty AM/PM words, the plugin fills them from the abbreviated markers (`AmPmMarkersAbbr`), so the block gets exactly what Magento 2.4.8 gives it: "a.m."/"p.m." in Romanian, nothing where ICU has neither.')],
                    ['type' => 'note', 'text' => (string)__('The class is not replaced and no Magento file is changed, so the fix survives composer updates and works next to other modules that extend the calendar.')],
                ],
            ],
            [
                'id' => 'steps-aside',
                'title' => (string)__('When it does nothing'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Before each render the plugin checks whether Magento still needs it. It passes the call straight through when the Calendar class already has the `assignAmPmWords()` method (Magento 2.4.8 and later), or when its source already reads `AmPmMarkersAbbr` (a local patch with the same fallback). The About page shows which case applies to this store.')],
                ],
            ],
            [
                'id' => 'install',
                'title' => (string)__('Install and check'),
                'blocks' => [
                    ['type' => 'code', 'text' => "php bin/magento module:enable SMCstylus_IcuCalendarFix\nphp bin/magento setup:upgrade\nphp bin/magento setup:di:compile   # production mode\nphp bin/magento cache:flush"],
                    ['type' => 'p', 'text' => (string)__('Then open `/catalogsearch/advanced/` in a Romanian, French, German or Italian store view. The page source contains the calendar settings (`closeText` in that language) and no new `Calendar.php` lines appear in `var/log/exception.log`.')],
                ],
            ],
            [
                'id' => 'trouble',
                'title' => (string)__('Troubleshooting'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Symptom'), (string)__('Cause and fix')], 'rows' => [
                        [(string)__('The error is still logged after installing'), (string)__('In production mode the plugin list is compiled: run setup:di:compile and flush the cache.')],
                        [(string)__('About says "Not needed" but the error is logged'), (string)__('Another file raises it. Read the file and line in the log: the module covers Calendar.php only.')],
                    ]],
                ],
            ],
        ];
    }
}
