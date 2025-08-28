<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EodModel extends Model
{
    protected $table = 'eod_daily_stock_posisition';
    protected $primaryKey = 'id';
    protected $fillable = [
        'date_time_stock',
        'beginning_total_cpko',
        'beginning_total_cpkol',
        'receipt_cpko',
        'receipt_cpkol',
        'receipt_vessel_or_port',
        'cpko_consumption_eob_1',
        'cpko_consumption_eob_2',
        'cpko_consumption_eob_3',
        'cpkol_consumption_eob_1',
        'cpkol_consumption_eob_2',
        'cpkol_consumption_eob_3',
        'ending_total_cpko',
        'ending_total_cpkol',
        'no_of_days_cpko',
        'no_of_days_cpkol',
    ];
}
