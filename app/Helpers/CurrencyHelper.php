<?php

namespace App\Helpers;

class CurrencyHelper
{
    // سعر الصرف: 1 دولار = 3.75 ريال
    const USD_TO_SAR = 3.75;

    /**
     * تحويل من ريال إلى دولار
     */
    public static function toDollar($sar)
    {
        return round($sar / self::USD_TO_SAR, 2);
    }

    /**
     * تحويل من دولار إلى ريال
     */
    public static function toSar($dollar)
    {
        return round($dollar * self::USD_TO_SAR, 2);
    }

    /**
     * عرض السعر بالدولار مع رمز $
     */
    public static function formatDollar($sar)
    {
        return '$ ' . number_format(self::toDollar($sar), 2);
    }

    /**
     * عرض السعر بالريال مع رمز ريال
     */
    public static function formatSar($sar)
    {
        return number_format($sar, 2) . ' ريال';
    }
}
