<?php
/**
 * SMCstylus_IcuCalendarFix – About page block.
 *
 * What the fix does, whether this store needs it, and how to set it up.
 * Everything else comes from SMCstylus_MainCore.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-icu-calendar-fix
 */

declare(strict_types=1);

namespace SMCstylus\IcuCalendarFix\Block\Adminhtml\About;

use SMCstylus\IcuCalendarFix\Plugin\GuardAmPmMarkers;
use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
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
    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcicucalendarfix/help/index');
    }

    /**
     * @inheritdoc
     */
    public function getCapabilityGroups(): array
    {
        $active = GuardAmPmMarkers::guardedFile() !== null;

        return [
            [
                'label' => (string)__('On this store'),
                'items' => [
                    $active
                        ? ['icon' => 'ri-shield-check-line', 'title' => (string)__('Guard active'), 'text' => (string)__('Magento reads the AM/PM markers without a fallback here, so the module keeps the calendar from being dropped.')]
                        : ['icon' => 'ri-checkbox-circle-line', 'title' => (string)__('Not needed'), 'text' => (string)__('Magento already falls back when the AM/PM markers are missing (2.4.8 or later, or a local patch), so the module steps aside.')],
                    ['icon' => 'ri-global-line', 'title' => (string)__('ICU version'), 'text' => (string)(defined('INTL_ICU_VERSION') ? INTL_ICU_VERSION : __('intl extension not loaded'))],
                ],
            ],
            [
                'label' => (string)__('What it does'),
                'items' => [
                    ['icon' => 'ri-calendar-check-line', 'title' => (string)__('Calendar kept'), 'text' => (string)__('From ICU 72 most locales have no AM/PM markers; Magento 2.4.6 – 2.4.7 read them unguarded and dropped the calendar. The module lets it render and takes the abbreviated markers instead, as Magento 2.4.8 does.')],
                    ['icon' => 'ri-focus-3-line', 'title' => (string)__('One warning only'), 'text' => (string)__('Only that warning from Calendar.php, and only while the calendar renders. Every other error reaches Magento as before.')],
                    ['icon' => 'ri-door-open-line', 'title' => (string)__('Steps aside'), 'text' => (string)__('Where Magento already has the fallback, the plugin passes the call straight through.')],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Install'),
                'text' => (string)__('Run setup:upgrade, then setup:di:compile in production mode. Nothing to configure.'),
            ],
            [
                'title' => (string)__('Check'),
                'text' => (string)__('Open the advanced search page in a non-English store view: the date fields get their calendar and var/log/exception.log stays free of Calendar.php errors.'),
            ],
            [
                'title' => (string)__('After an upgrade to 2.4.8'),
                'text' => (string)__('The module steps aside on its own; you can keep it or remove it.'),
            ],
        ];
    }
}
