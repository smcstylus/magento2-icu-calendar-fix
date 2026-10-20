<?php
/**
 * SMCstylus_IcuCalendarFix – Calendar AM/PM guard.
 *
 * From ICU 72 most locales (ro, fr, de, it, ...) carry no `AmPmMarkers`
 * table, and Magento 2.4.6 – 2.4.7 read it unguarded in
 * `Calendar::_toHtml()`. The warning becomes an exception, the block is
 * dropped, and the page loses its date picker settings. Magento 2.4.8
 * reads it with a fallback; this plugin gives older versions the same
 * result without replacing the class: while the calendar renders, that one
 * warning from Calendar.php is ignored, and the empty am/pm Magento then
 * assigns get the abbreviated markers, as in 2.4.8. Every other error still
 * reaches Magento's own handler.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-icu-calendar-fix
 */

declare(strict_types=1);

namespace SMCstylus\IcuCalendarFix\Plugin;

use Magento\Framework\Json\EncoderInterface;
use Magento\Framework\Locale\Bundle\DataBundle;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\View\Element\Html\Calendar;

class GuardAmPmMarkers
{
    /**
     * The warning PHP raises when reading an offset of null. PHP 8.1 – 8.2 say
     * "on value of type null", 8.3 and later "on null".
     */
    private const NULL_OFFSET_WARNING = '/^Trying to access array offset on (value of type )?null$/';

    /**
     * @var string|null Path of Magento's Calendar.php, or null when it needs no guard.
     */
    private static ?string $guardedFile = null;

    /**
     * @var bool Whether the check below has run in this request.
     */
    private static bool $checked = false;

    /** @var ResolverInterface */
    private ResolverInterface $localeResolver;

    /** @var EncoderInterface */
    private EncoderInterface $encoder;

    /**
     * @param ResolverInterface $localeResolver
     * @param EncoderInterface $encoder
     */
    public function __construct(ResolverInterface $localeResolver, EncoderInterface $encoder)
    {
        $this->localeResolver = $localeResolver;
        $this->encoder = $encoder;
    }

    /**
     * Gives am/pm the abbreviated markers when the full ones are missing, as
     * Magento 2.4.8 does (e.g. "a.m."/"p.m." in Romanian); null when neither exists.
     *
     * @param Calendar $subject
     * @param string|array $key
     * @param mixed $value
     * @return array
     */
    public function beforeAssign(Calendar $subject, $key, $value = null): array
    {
        $index = is_string($key) ? (['am' => 0, 'pm' => 1][$key] ?? null) : null;
        if ($index === null || $value !== 'null' || self::guardedFile() === null) {
            return [$key, $value];
        }

        $gregorian = (new DataBundle())->get($this->localeResolver->getLocale())['calendar']['gregorian'] ?? null;
        $marker = $gregorian['AmPmMarkersAbbr'][$index] ?? null;

        return [$key, $this->encoder->encode($marker)];
    }

    /**
     * Renders the calendar with the AM/PM warning ignored, when Magento needs it.
     *
     * @param Calendar $subject
     * @param callable $proceed
     * @return string
     */
    public function aroundToHtml(Calendar $subject, callable $proceed)
    {
        $file = self::guardedFile();
        if ($file === null) {
            return $proceed();
        }

        $previous = null;
        $previous = set_error_handler(
            static function (int $level, string $message, string $errFile = '', int $line = 0) use (&$previous, $file) {
                if ($level === E_WARNING && $errFile === $file && preg_match(self::NULL_OFFSET_WARNING, $message)) {
                    return true;
                }

                return $previous !== null ? $previous($level, $message, $errFile, $line) : false;
            }
        );

        try {
            return $proceed();
        } finally {
            restore_error_handler();
        }
    }

    /**
     * Calendar.php when it still reads AmPmMarkers unguarded; null when Magento
     * (2.4.8 and later) or a local patch already falls back to AmPmMarkersAbbr.
     *
     * @return string|null
     */
    public static function guardedFile(): ?string
    {
        if (!self::$checked) {
            self::$checked = true;
            $file = (string)(new \ReflectionClass(Calendar::class))->getFileName();
            $source = $file !== '' ? (string)@file_get_contents($file) : '';
            $fixed = method_exists(Calendar::class, 'assignAmPmWords')
                || $source === ''
                || str_contains($source, 'AmPmMarkersAbbr');
            self::$guardedFile = $fixed ? null : $file;
        }

        return self::$guardedFile;
    }
}
