<?php
declare(strict_types=1);

final class Validator
{
    public static function sanitizeText(?string $value, int $maxLength = 500): string
    {
        $clean = trim(strip_tags((string) $value));
        $clean = preg_replace('/\s+/u', ' ', $clean) ?? $clean;
        if (mb_strlen($clean) > $maxLength) {
            $clean = mb_substr($clean, 0, $maxLength);
        }
        return $clean;
    }

    public static function sanitizeMultiline(?string $value, int $maxLength = 3000): string
    {
        $clean = trim(strip_tags((string) $value));
        if (mb_strlen($clean) > $maxLength) {
            $clean = mb_substr($clean, 0, $maxLength);
        }
        return $clean;
    }

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 10) {
            return '+91' . $digits;
        }
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return '+' . $digits;
        }
        if (strlen($digits) >= 10 && strlen($digits) <= 15) {
            return '+' . $digits;
        }
        return '';
    }

    public static function isValidDate(?string $date): bool
    {
        if ($date === null || $date === '') {
            return false;
        }
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? $text;
        $text = trim($text, '-');
        return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
    }

    public static function validateEnquiry(array $input): array
    {
        $errors = [];

        $name = self::sanitizeText($input['name'] ?? '', 140);
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Please enter your full name.';
        }

        $phone = self::normalizePhone((string) ($input['phone'] ?? ''));
        if ($phone === '') {
            $errors['phone'] = 'Please enter a valid 10-digit Indian or international phone/WhatsApp number.';
        }

        $email = trim((string) ($input['email'] ?? ''));
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address or leave it blank.';
        }

        $checkIn = trim((string) ($input['check_in'] ?? ''));
        $checkOut = trim((string) ($input['check_out'] ?? ''));
        $today = date('Y-m-d');

        if ($checkIn !== '') {
            if (!self::isValidDate($checkIn)) {
                $errors['check_in'] = 'Check-in date is invalid.';
            } elseif ($checkIn < $today) {
                $errors['check_in'] = 'Check-in date cannot be in the past.';
            }
        }

        if ($checkOut !== '') {
            if (!self::isValidDate($checkOut)) {
                $errors['check_out'] = 'Check-out date is invalid.';
            } elseif ($checkIn !== '' && self::isValidDate($checkIn) && $checkOut <= $checkIn) {
                $errors['check_out'] = 'Check-out date must be after the check-in date.';
            }
        }

        $adults = max(1, min(30, (int) ($input['adults'] ?? 2)));
        $children = max(0, min(20, (int) ($input['children'] ?? 0)));
        $serviceType = self::sanitizeText($input['service_type'] ?? 'Homestay', 120);
        $packageName = self::sanitizeText($input['package_name'] ?? '', 200);
        $message = self::sanitizeMultiline($input['message'] ?? '', 2000);

        if (mb_strlen($message) < 5) {
            $errors['message'] = 'Please share a brief note about your dates or requirements.';
        }

        $consent = !empty($input['consent']);
        if (!$consent) {
            $errors['consent'] = 'Please accept the privacy consent so we can contact you regarding your enquiry.';
        }

        return [
            'errors' => $errors,
            'data' => [
                'name' => $name,
                'phone' => $phone,
                'email' => $email !== '' ? $email : null,
                'check_in' => $checkIn !== '' ? $checkIn : null,
                'check_out' => $checkOut !== '' ? $checkOut : null,
                'adults' => $adults,
                'children' => $children,
                'service_type' => $serviceType !== '' ? $serviceType : 'Homestay',
                'package_name' => $packageName !== '' ? $packageName : null,
                'message' => $message,
                'consent_accepted' => $consent ? 1 : 0,
            ],
        ];
    }
}
