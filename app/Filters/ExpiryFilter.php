<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Panel validity lock.
 *
 * Until Config\Panel::$expiresAt the request goes through normally. Once the
 * date passes, every page (including login and dashboard) is replaced by the
 * contact/expired page.
 */
class ExpiryFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $config = config('Panel');
        $tz     = new \DateTimeZone($config->timezone ?: 'Asia/Kolkata');

        try {
            $expires = new \DateTimeImmutable($config->expiresAt, $tz);
        } catch (\Exception $e) {
            // A broken date should never lock the owner out.
            log_message('error', 'Panel expiry date is invalid: ' . $config->expiresAt);

            return null;
        }

        $now = new \DateTimeImmutable('now', $tz);
        if ($now < $expires) {
            return null;
        }

        helper('url');

        $body = view('Expired/index', [
            'contact'   => ltrim($config->contact, '@'),
            'message'   => $config->soldMessage,
            'expiresAt' => $expires->format('d M Y'),
        ]);

        return service('response')
            ->setStatusCode(200)
            ->setHeader('Cache-Control', 'no-store, max-age=0')
            ->setBody($body);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
