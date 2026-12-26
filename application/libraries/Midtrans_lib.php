
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Midtrans_lib
{
    public function __construct()
    {
        $CI =& get_instance();

        // Memuat konfigurasi Midtrans
        $CI->config->load('midtrans', TRUE);
        $config = $CI->config->item('midtrans');

        // Memastikan key tersedia
        if (
            empty($config['midtrans_server_key']) ||
            empty($config['midtrans_client_key'])
        ) {
            log_message('error', 'Midtrans API Key belum dikonfigurasi.');
            show_error('Konfigurasi pembayaran Midtrans belum lengkap.', 500);
        }

        // Mengatur kredensial Midtrans
        \Midtrans\Config::$serverKey = $config['midtrans_server_key'];
        \Midtrans\Config::$clientKey = $config['midtrans_client_key'];

        // Mengatur mode Sandbox / Production
        \Midtrans\Config::$isProduction =
            (bool) $config['midtrans_is_production'];

        \Midtrans\Config::$isSanitized =
            (bool) $config['midtrans_is_sanitized'];

        \Midtrans\Config::$is3ds =
            (bool) $config['midtrans_is_3ds'];
    }
}
