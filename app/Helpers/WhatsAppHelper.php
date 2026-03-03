<?php

namespace App\Helpers;

class WhatsAppHelper
{
    public static function generateCheckoutUrl(array $cart, array $customer): string
    {
        $phone = config('shop.whatsapp_number', '6281234567890');
        $message = self::buildMessage($cart, $customer);
        
        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }

    public static function buildMessage(array $cart, array $customer): string
    {
        $lines = [];
        $lines[] = "Halo Admin, saya mau order:\n";
        
        $total = 0;
        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['qty'];
            $total += $subtotal;
            $lines[] = "• " . $item['name'] . " x" . $item['qty'] . " — Rp " . number_format($subtotal, 0, ',', '.');
        }
        
        $lines[] = "\n*Total: Rp " . number_format($total, 0, ',', '.') . "*";
        $lines[] = "\n---";
        $lines[] = "*Nama:* " . $customer['name'];
        $lines[] = "*No. WA:* " . $customer['phone'];
        $lines[] = "*Alamat:* " . $customer['address'];
        
        if (!empty($customer['notes'])) {
            $lines[] = "*Catatan:* " . $customer['notes'];
        }
        
        $lines[] = "\nTerima kasih! 🙏";
        
        return implode("\n", $lines);
    }

    public static function formatRupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
