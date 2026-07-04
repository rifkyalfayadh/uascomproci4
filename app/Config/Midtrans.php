<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    /**
     * Midtrans Server Key
     * Dapatkan dari Dashboard Midtrans
     */
    public string $serverKey;

    /**
     * Midtrans Client Key
     * Dapatkan dari Dashboard Midtrans
     */
    public string $clientKey;

    /**
     * Is Production Mode
     * Set true untuk production, false untuk sandbox
     */
    public bool $isProduction;

    /**
     * Sandbox URL
     */
    public string $sandboxUrl;

    /**
     * Production URL
     */
    public string $productionUrl;

    /**
     * Payment Finish URL (callback setelah payment sukses)
     */
    public string $paymentFinishUrl;

    /**
     * Payment Unfinish URL (callback setelah user cancel)
     */
    public string $paymentUnfinishUrl;

    /**
     * Payment Error URL (callback jika terjadi error)
     */
    public string $paymentErrorUrl;

    /**
     * Get Snap URL based on environment
     */
    public function getSnapUrl(): string
    {
        return $this->isProduction ? $this->productionUrl : $this->sandboxUrl;
    }

    /**
     * Get Server Key with Basic Auth format
     */
    public function getServerKeyAuth(): string
    {
        return base64_encode($this->serverKey . ':');
    }

    public function __construct()
    {
        parent::__construct();

        $this->serverKey = env('midtrans.server_key', 'SB-Mid-server-xxx');
        $this->clientKey = env('midtrans.client_key', 'SB-Mid-client-xxx');
        $this->isProduction = env('midtrans.is_production', false) === 'true' || env('midtrans.is_production', false) === true;
        $this->sandboxUrl = env('midtrans.sandbox_url', 'https://app.sandbox.midtrans.com/snap/v1');
        $this->productionUrl = env('midtrans.production_url', 'https://app.midtrans.com/snap/v1');
        $this->paymentFinishUrl = env('midtrans.payment_finish_url', '/payment/finish');
        $this->paymentUnfinishUrl = env('midtrans.payment_unfinish_url', '/payment/unfinish');
        $this->paymentErrorUrl = env('midtrans.payment_error_url', '/payment/error');
    }
}
