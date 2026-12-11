<?php

namespace App\Services\Payment;

/**
 * Daftar metode pembayaran yang ditampilkan di halaman "Pilih Metode Pembayaran".
 */
class PaymentMethods
{
    public const GROUPS = [
        'qris' => 'QRIS',
        'ewallet' => 'E-Wallet',
        'va' => 'Virtual Account Bank',
    ];

    public static function all(): array
    {
        return [
            'qris' => ['group' => 'qris', 'name' => 'QRIS', 'logo' => 'QRIS', 'color' => '#0B2E22', 'desc' => 'Scan pakai e-wallet / m-banking apa pun'],

            'gopay' => ['group' => 'ewallet', 'name' => 'GoPay', 'logo' => 'GoPay', 'color' => '#00AED6', 'desc' => 'Langsung terhubung ke aplikasi Gojek / GoPay', 'app' => 'Gojek'],
            'ovo' => ['group' => 'ewallet', 'name' => 'OVO', 'logo' => 'OVO', 'color' => '#4C3494', 'desc' => 'Bayar lewat aplikasi OVO', 'app' => 'OVO'],
            'dana' => ['group' => 'ewallet', 'name' => 'DANA', 'logo' => 'DANA', 'color' => '#118EEA', 'desc' => 'Bayar lewat aplikasi DANA', 'app' => 'DANA'],
            'shopeepay' => ['group' => 'ewallet', 'name' => 'ShopeePay', 'logo' => 'SPay', 'color' => '#EE4D2D', 'desc' => 'Bayar lewat aplikasi Shopee', 'app' => 'Shopee'],
            'linkaja' => ['group' => 'ewallet', 'name' => 'LinkAja', 'logo' => 'LinkAja', 'color' => '#E82529', 'desc' => 'Bayar lewat aplikasi LinkAja', 'app' => 'LinkAja'],

            'va_bca' => ['group' => 'va', 'bank' => 'bca', 'name' => 'BCA Virtual Account', 'logo' => 'BCA', 'color' => '#0060AF', 'desc' => 'Konfirmasi otomatis', 'bank_name' => 'Bank Central Asia',
                'channels' => ['ATM BCA' => 'Transaksi Lainnya › Transfer › ke Rekening BCA Virtual Account', 'm-BCA' => 'm-Transfer › BCA Virtual Account', 'KlikBCA' => 'Transfer Dana › Transfer ke BCA Virtual Account']],
            'va_bni' => ['group' => 'va', 'bank' => 'bni', 'name' => 'BNI Virtual Account', 'logo' => 'BNI', 'color' => '#F15A23', 'desc' => 'Konfirmasi otomatis', 'bank_name' => 'Bank Negara Indonesia',
                'channels' => ['ATM BNI' => 'Menu Lain › Transfer › Virtual Account Billing', 'BNI Mobile' => 'Transfer › Virtual Account Billing', 'Internet Banking' => 'Transfer › Virtual Account Billing']],
            'va_bri' => ['group' => 'va', 'bank' => 'bri', 'name' => 'BRI Virtual Account', 'logo' => 'BRI', 'color' => '#00529C', 'desc' => 'Konfirmasi otomatis', 'bank_name' => 'Bank Rakyat Indonesia',
                'channels' => ['ATM BRI' => 'Transaksi Lain › Pembayaran › Lainnya › BRIVA', 'BRImo' => 'Pembayaran › BRIVA', 'Internet Banking' => 'Pembayaran › BRIVA']],
            'va_mandiri' => ['group' => 'va', 'bank' => 'mandiri', 'name' => 'Mandiri Virtual Account', 'logo' => 'mandiri', 'color' => '#003D79', 'desc' => 'Konfirmasi otomatis', 'bank_name' => 'Bank Mandiri',
                'channels' => ['ATM Mandiri' => 'Bayar/Beli › Lainnya › Multi Payment', "Livin' by Mandiri" => 'Bayar › Buat Pembayaran Baru › Multipayment', 'Internet Banking' => 'Bayar › Multi Payment']],
            'va_permata' => ['group' => 'va', 'bank' => 'permata', 'name' => 'Permata Virtual Account', 'logo' => 'Permata', 'color' => '#D71920', 'desc' => 'Konfirmasi otomatis', 'bank_name' => 'Bank Permata',
                'channels' => ['ATM Permata' => 'Transaksi Lainnya › Pembayaran › Pembayaran Lainnya › Virtual Account', 'PermataMobile X' => 'Bayar Tagihan › Virtual Account', 'Internet Banking' => 'Pembayaran › Virtual Account']],
            'va_bsi' => ['group' => 'va', 'bank' => 'bsi', 'name' => 'BSI Virtual Account', 'logo' => 'BSI', 'color' => '#00A39D', 'desc' => 'Konfirmasi otomatis', 'bank_name' => 'Bank Syariah Indonesia',
                'channels' => ['ATM BSI' => 'Pembayaran › Virtual Account', 'BSI Mobile' => 'Bayar › Virtual Account', 'Internet Banking' => 'Pembayaran › Virtual Account']],
        ];
    }

    public static function find(?string $key): ?array
    {
        return $key ? (static::all()[$key] ?? null) : null;
    }

    public static function grouped(): array
    {
        $out = [];
        foreach (static::all() as $key => $m) {
            $out[$m['group']][$key] = $m;
        }

        return $out;
    }

    public static function keys(): array
    {
        return array_keys(static::all());
    }
}
