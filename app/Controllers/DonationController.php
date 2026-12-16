<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Settings;

final class DonationController extends Controller
{
    public function index(Request $request): string
    {
        $meta = $this->meta(
            'حمایت از مرکز عاطفه',
            'راه‌های حمایت از مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان؛ کمک نقدی، کمک غیرنقدی و بازدید حضوری.',
            'donation'
        );

        $cardNumber = (string) Settings::get('donation_card_number', '');
        $isPlaceholder = str_contains($cardNumber, 'در انتظار') || $cardNumber === '';

        return $this->view('pages/donation', [
            'meta' => $meta,
            'intro' => (string) Settings::get('donation_intro', ''),
            'bank' => (string) Settings::get('donation_bank', ''),
            'cardNumber' => $cardNumber,
            'cardHolder' => (string) Settings::get('donation_card_holder', ''),
            'account' => (string) Settings::get('donation_account', ''),
            'note' => (string) Settings::get('donation_note', ''),
            'isPlaceholder' => $isPlaceholder,
            'items' => Settings::get('donation_items_json', []) ?: [],
            'coordinationNotice' => (string) Settings::get('donation_coordination_notice', ''),
            'introNotice' => (string) Settings::get('donation_intro_notice', ''),
            'visitNote' => (string) Settings::get('donation_visit_note', ''),
            'address' => (string) Settings::get('contact_address', ''),
            'phone1' => (string) Settings::get('contact_phone1', ''),
            'phone2' => (string) Settings::get('contact_phone2', ''),
            'mapQuery' => (string) Settings::get('contact_map_query', ''),
        ]);
    }
}
