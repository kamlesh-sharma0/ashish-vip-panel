<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Panel sale / validity settings.
 *
 * The panel stays fully usable until $expiresAt. After that every request is
 * replaced by the "sold" page that asks visitors to DM the owner.
 */
class Panel extends BaseConfig
{
    /** Expiry moment in the panel timezone. 30 days from 14 Dec 2026. */
    public string $expiresAt = '2027-01-13 23:59:59';

    /** Timezone used for the expiry comparison. */
    public string $timezone = 'Asia/Kolkata';

    /** Telegram username shown on the expired page (without @). */
    public string $contact = 'KAMLESHMODZZ';

    /** Main line shown on the expired page. */
    public string $soldMessage = 'YE PANNEL SELL KIYA 30 DAYS KE LIYE SIRF';

    public function __construct()
    {
        parent::__construct();

        $value = env('PANEL_EXPIRY');
        if (is_string($value) && $value !== '') {
            $this->expiresAt = $value;
        }

        $value = env('PANEL_CONTACT');
        if (is_string($value) && $value !== '') {
            $this->contact = ltrim($value, '@');
        }

        $value = env('PANEL_SOLD_MESSAGE');
        if (is_string($value) && $value !== '') {
            $this->soldMessage = $value;
        }
    }
}
