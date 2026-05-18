<?php
/**
 * WhatsApp Notification Service
 * Menggunakan Fonnte sebagai gateway WA.
 * 
 * Cara pakai:
 * 1. Daftar di https://fonnte.com
 * 2. Dapatkan token device dari dashboard Fonnte
 * 3. Isi WA_TOKEN di app/config/config.php
 * 4. Ubah WA_ENABLED menjadi true di config.php
 */
class WhatsappService {

    /**
     * Kirim pesan WhatsApp ke satu nomor.
     * 
     * @param string $phone Nomor HP tujuan (format: 08xxx atau 628xxx)
     * @param string $message Isi pesan
     * @return bool true jika berhasil, false jika gagal atau WA_ENABLED = false
     */
    public static function send($phone, $message) {
        // Jika WA belum diaktifkan (token belum diisi), skip tanpa error
        if (!defined('WA_ENABLED') || !WA_ENABLED) {
            return false;
        }

        // Normalisasi nomor: hilangkan tanda +, spasi, strip
        $phone = preg_replace('/[^0-9]/', '', $phone);
        // Ubah awalan 0 menjadi 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        $gateway = defined('WA_GATEWAY') ? WA_GATEWAY : 'fonnte';

        switch ($gateway) {
            case 'fonnte':
                return self::sendViaFonnte($phone, $message);
            default:
                return false;
        }
    }

    /**
     * Driver untuk Fonnte API
     */
    private static function sendViaFonnte($phone, $message) {
        $token = WA_TOKEN;
        $url   = 'https://api.fonnte.com/send';

        $data = [
            'target'  => $phone,
            'message' => $message,
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: ' . $token,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200) {
            $result = json_decode($response, true);
            return isset($result['status']) && $result['status'] === true;
        }
        return false;
    }

    // =========================================================
    //  TEMPLATE PESAN
    // =========================================================

    /**
     * Kirim notifikasi pembayaran lunas
     */
    public static function sendPaymentSuccess($phone, $customerName, $invoiceNumber, $amount, $billingMonth) {
        $bulan = self::indonesianMonth(date('n', strtotime($billingMonth . '-01')));
        $tahun = date('Y', strtotime($billingMonth . '-01'));
        $nominal = 'Rp ' . number_format($amount, 0, ',', '.');

        $message = "✅ *Pembayaran Berhasil!*\n\n"
                 . "Halo *{$customerName}*,\n"
                 . "Kami telah menerima pembayaran tagihan internet Anda.\n\n"
                 . "📋 *Detail Pembayaran:*\n"
                 . "No. Invoice : {$invoiceNumber}\n"
                 . "Periode     : {$bulan} {$tahun}\n"
                 . "Nominal     : {$nominal}\n\n"
                 . "🌐 Internet Anda sudah *aktif kembali*.\n"
                 . "Terima kasih telah membayar tepat waktu!\n\n"
                 . "_" . SITENAME . "_";

        return self::send($phone, $message);
    }

    /**
     * Kirim notifikasi tagihan baru
     */
    public static function sendNewInvoice($phone, $customerName, $invoiceNumber, $amount, $billingMonth, $dueDate) {
        $bulan = self::indonesianMonth(date('n', strtotime($billingMonth . '-01')));
        $tahun = date('Y', strtotime($billingMonth . '-01'));
        $nominal = 'Rp ' . number_format($amount, 0, ',', '.');
        $jatuhTempo = date('d F Y', strtotime($dueDate));

        $message = "📄 *Tagihan Internet Baru*\n\n"
                 . "Halo *{$customerName}*,\n"
                 . "Tagihan internet Anda untuk bulan *{$bulan} {$tahun}* telah terbit.\n\n"
                 . "💰 Nominal   : {$nominal}\n"
                 . "📅 Jatuh Tempo : {$jatuhTempo}\n"
                 . "🔢 No. Invoice : {$invoiceNumber}\n\n"
                 . "Silakan lakukan pembayaran sebelum tanggal jatuh tempo untuk menghindari pemutusan layanan.\n\n"
                 . "_" . SITENAME . "_";

        return self::send($phone, $message);
    }

    /**
     * Kirim notifikasi pengingat jatuh tempo (H-3)
     */
    public static function sendPaymentReminder($phone, $customerName, $amount, $dueDate) {
        $nominal = 'Rp ' . number_format($amount, 0, ',', '.');
        $jatuhTempo = date('d F Y', strtotime($dueDate));

        $message = "⏰ *Pengingat Tagihan*\n\n"
                 . "Halo *{$customerName}*,\n"
                 . "Tagihan internet Anda sebesar *{$nominal}* akan jatuh tempo pada *{$jatuhTempo}*.\n\n"
                 . "Segera lakukan pembayaran agar internet Anda tetap aktif.\n\n"
                 . "_" . SITENAME . "_";

        return self::send($phone, $message);
    }

    /**
     * Kirim notifikasi akun diisolir
     */
    public static function sendIsolated($phone, $customerName) {
        $message = "⛔ *Layanan Internet Dinonaktifkan*\n\n"
                 . "Halo *{$customerName}*,\n"
                 . "Layanan internet Anda telah kami *nonaktifkan sementara* karena terdapat tagihan yang belum dibayar.\n\n"
                 . "Segera lakukan pembayaran untuk mengaktifkan kembali layanan Anda.\n\n"
                 . "Jika ada pertanyaan, silakan hubungi kami.\n\n"
                 . "_" . SITENAME . "_";

        return self::send($phone, $message);
    }

    /**
     * Helper: nama bulan dalam Bahasa Indonesia
     */
    private static function indonesianMonth($monthNumber) {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April',   5 => 'Mei',       6 => 'Juni',
            7 => 'Juli',    8 => 'Agustus',   9 => 'September',
            10 => 'Oktober',11 => 'November', 12 => 'Desember'
        ];
        return $months[$monthNumber] ?? '';
    }
}
