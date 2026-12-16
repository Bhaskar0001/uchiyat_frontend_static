<?php
declare(strict_types=1);

final class EnquiryController
{
    public function __construct(
        private PDO $pdo,
        private SiteRepository $repo
    ) {}

    public function submit(): void
    {
        Security::startSession();
        $returnTo = Security::safeRedirectUrl((string) ($_POST['return_to'] ?? '/contact'), '/contact');

        // Honeypot check
        if (!empty($_POST['website_url'])) {
            $_SESSION['enquiry_flash'] = [
                'type' => 'success',
                'message' => 'Thank you. Your enquiry has been received.',
            ];
            header('Location: ' . $returnTo . '#enquiry');
            exit;
        }

        if (!Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
            $_SESSION['enquiry_flash'] = [
                'type' => 'error',
                'message' => 'Your session expired. Please refresh the page and submit your enquiry again.',
                'old' => $_POST,
            ];
            header('Location: ' . $returnTo . '#enquiry');
            exit;
        }

        if (!Security::checkRateLimit('enquiry_submit', 5, 600)) {
            $_SESSION['enquiry_flash'] = [
                'type' => 'error',
                'message' => 'You have submitted several enquiries recently. Please wait a few minutes or message us directly on WhatsApp.',
                'old' => $_POST,
            ];
            header('Location: ' . $returnTo . '#enquiry');
            exit;
        }

        $result = Validator::validateEnquiry($_POST);
        if (!empty($result['errors'])) {
            $_SESSION['enquiry_flash'] = [
                'type' => 'error',
                'message' => 'Please review the highlighted fields below.',
                'errors' => $result['errors'],
                'old' => $_POST,
            ];
            header('Location: ' . $returnTo . '#enquiry');
            exit;
        }

        $d = $result['data'];
        $ref = 'UCH-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $stmt = $this->pdo->prepare(
            'INSERT INTO enquiries (reference_code, name, phone, email, check_in, check_out, adults, children, service_type, package_name, message, consent_accepted, status, source_page, ip_hash)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $ref,
            $d['name'],
            $d['phone'],
            $d['email'],
            $d['check_in'],
            $d['check_out'],
            $d['adults'],
            $d['children'],
            $d['service_type'],
            $d['package_name'],
            $d['message'],
            $d['consent_accepted'],
            'New',
            Validator::sanitizeText((string) ($_POST['source_page'] ?? '/contact'), 200),
            Security::ipHash(),
        ]);

        $settings = $this->repo->getSettings();
        $waNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '917906681573') ?: '917906681573';
        $waText = "Namaste UCHIYAT! Enquiry Ref: {$ref}\nName: {$d['name']}\nService: {$d['service_type']}\nDates: "
            . ($d['check_in'] ?? 'Flexible') . ' to ' . ($d['check_out'] ?? 'Flexible')
            . "\nGuests: {$d['adults']} adults, {$d['children']} children";
        $waUrl = 'https://wa.me/' . $waNum . '?text=' . rawurlencode($waText);

        $_SESSION['enquiry_flash'] = [
            'type' => 'success',
            'reference' => $ref,
            'whatsapp_url' => $waUrl,
            'message' => "Enquiry received (Reference: {$ref}). Please note: this is an enquiry only—your booking is confirmed only after the host confirms manually.",
        ];

        header('Location: ' . $returnTo . '#enquiry');
        exit;
    }
}
