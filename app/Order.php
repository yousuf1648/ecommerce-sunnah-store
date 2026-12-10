<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** Statuses after which the goods are back with us (stock returned). */
    const STOCK_RETURN_STATUSES = ['Canceled', 'Refund', 'Return'];

    public function Coupon()
    {
        return $this->belongsTo('App\Coupon','coupon','coupon_code');
    }

    public function items()
    {
        return $this->hasMany('App\OrderProduct', 'edit_code', 'edit_code');
    }

    public function landingPage()
    {
        return $this->belongsTo('App\LandingPage', 'landing_page_id');
    }

    public function riskFlags()
    {
        $flags = json_decode((string) $this->risk_flags, true);
        return is_array($flags) ? $flags : [];
    }

    /** green / yellow / red badge level for the risk score */
    public function riskLevel()
    {
        if ($this->risk_score >= 50) {
            return 'high';
        }
        if ($this->risk_score >= 20) {
            return 'medium';
        }
        return 'low';
    }

    public function due()
    {
        return max(0, $this->total - $this->advance);
    }
}
