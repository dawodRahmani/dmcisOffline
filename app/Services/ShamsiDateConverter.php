
<?php

namespace App\Services;

class ShamsiDateConverter
{
    public static function toGregorian($shamsiDate)
    {
        if (empty($shamsiDate)) {
            return null;
        }

        $parts = explode('/', $shamsiDate);
        if (count($parts) !== 3) {
            return null;
        }

        list($jy, $jm, $jd) = array_map('intval', $parts);

        $g_days_in_month = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $j_days_in_month = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        $jy += 1595;
        $days = -355668 + (365 * $jy) + (((int)($jy / 33)) * 8) + ((int)((($jy % 33) + 3) / 4)) + $jd;

        for ($i = 0; $i < $jm - 1; ++$i) {
            $days += $j_days_in_month[$i];
        }

        $gy = 400 * ((int)($days / 146097));
        $days %= 146097;

        if ($days > 36524) {
            $gy += 100 * ((int)(--$days / 36524));
            $days %= 36524;
            if ($days >= 365) {
                $days++;
            }
        }

        $gy += 4 * ((int)($days / 1461));
        $days %= 1461;

        if ($days > 365) {
            $gy += (int)(($days - 1) / 365);
            $days = ($days - 1) % 365;
        }

        $gd = $days + 1;

        foreach ($g_days_in_month as $gm => $days) {
            if (($gy % 4 == 0 && $gy % 100 != 0) || ($gy % 400 == 0)) {
                if ($gm == 1) {
                    $days = 29;
                }
            }
            if ($gd <= $days) {
                break;
            }
            $gd -= $days;
        }

        return sprintf('%04d-%02d-%02d', $gy, $gm + 1, $gd);
    }
}
