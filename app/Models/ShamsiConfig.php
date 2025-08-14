<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ShamsiConfig extends Model
{
    protected $fillable = [
        'year_offset',
        'nowruz_month',
        'nowruz_day',
        'leap_year_pattern',
        'current_shamsi_year',
        'current_gregorian_year',
        'month_days',
        'year_adjustments',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'leap_year_pattern' => 'array',
        'month_days' => 'array',
        'year_adjustments' => 'array',
        'is_active' => 'boolean',
    ];

    public static function getActive()
    {
        try {
            return Cache::remember('shamsi_config', 3600, function () {
                return self::where('is_active', true)->first();
            });
        } catch (\Exception $e) {
            Log::error('Failed to load Shamsi config from database: '.$e->getMessage());

            return null;
        }
    }

    public function addYearAdjustment($gregorianYear, $shamsiYear)
    {
        $adjustments = $this->year_adjustments ?? [];
        $adjustments[(string) $gregorianYear] = $shamsiYear;
        $this->year_adjustments = $adjustments;
        $this->save();
        $this->clearCache();
    }

    public function removeYearAdjustment($gregorianYear)
    {
        $adjustments = $this->year_adjustments ?? [];
        unset($adjustments[(string) $gregorianYear]);
        $this->year_adjustments = $adjustments;
        $this->save();
        $this->clearCache();
    }

    public function updateNowruz($month, $day, $notes = null)
    {
        $this->nowruz_month = $month;
        $this->nowruz_day = $day;
        if ($notes) {
            $this->notes = $notes;
        }
        $this->save();
        $this->clearCache();
    }

    protected function clearCache()
    {
        Cache::forget('shamsi_config');
    }

    protected static function boot()
    {
        parent::boot();

        static::saved(function ($model) {
            $model->clearCache();
        });

        static::deleted(function ($model) {
            $model->clearCache();
        });
    }
}
