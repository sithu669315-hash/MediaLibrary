<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * API: Media Suggestion endpoint
 */
class ApiSuggestController
{
    private FormatService $formatService;

    public function __construct(FormatService $formatService)
    {
        $this->formatService = $formatService;
    }

    /**
     * POST /api-suggest
     */
    public function store(): void
    {
        header('Content-Type: application/json');

        try {
            // Only allow POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);

                echo json_encode([
                    'success' => false,
                    'message' => 'Method not allowed'
                ]);
                return;
            }

            // Get input (JSON or form-data)
            $input = $this->getInput();

            // Process request
            $result = $this->process($input);

            // Validation error
            if (!empty($result['error'])) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => $result['error']
                ]);
                return;
            }

            // Success
            http_response_code(200);

            echo json_encode([
                'success' => true,
                'message' => 'Suggestion sent successfully'
            ]);

        } catch (Exception $e) {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Core logic (validation + email)
     */
    private function process(array $data): array
    {
        // Sanitize input
        $data = [
            'name'     => trim($data['name'] ?? ''),
            'email'    => trim($data['email'] ?? ''),
            'category' => trim($data['category'] ?? ''),
            'title'    => trim($data['title'] ?? ''),
            'format'   => trim($data['format'] ?? ''),
            'genre'    => trim($data['genre'] ?? ''),
            'year'     => trim($data['year'] ?? ''),
            'details'  => trim($data['details'] ?? ''),
        ];

        // Required validation
        if (empty($data['name']) ||
            empty($data['email']) ||
            empty($data['category']) ||
            empty($data['title'])) {

            return ['error' => 'Name, Email, Category and Title are required'];
        }

        // Honeypot spam check
        if (!empty($data['address'] ?? null)) {
            return ['error' => 'Spam detected'];
        }

        // Email validation
        if (!PHPMailer::validateAddress($data['email'])) {
            return ['error' => 'Invalid email address'];
        }

        // Send email
        $this->sendEmail($data);

        return ['success' => true];
    }

    /**
     * Email sending logic
     */
    private function sendEmail(array $data): void
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'];
        $mail->Port       = $_ENV['MAIL_PORT'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->SMTPAuth   = true;

        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];

        $mail->setFrom($_ENV['MAIL_FROM_EMAIL'], $_ENV['MAIL_FROM_NAME']);
        $mail->addReplyTo($data['email'], $data['name']);
        $mail->addAddress($_ENV['MAIL_FROM_EMAIL']);

        $mail->Subject = 'Library Suggestion from: ' . $data['name'];

        $mail->Body =
            "Name: {$data['name']}\n" .
            "Email: {$data['email']}\n\n" .
            "Category: {$data['category']}\n" .
            "Title: {$data['title']}\n" .
            "Format: {$data['format']}\n" .
            "Genre: {$data['genre']}\n" .
            "Year: {$data['year']}\n" .
            "Details:\n{$data['details']}\n";

        $mail->send();
    }

    /**
     * Accept JSON or form-data
     */
    private function getInput(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (strpos($contentType, 'application/json') !== false) {
            $json = file_get_contents("php://input");
            return json_decode($json, true) ?? [];
        }

        return $_POST;
    }
}