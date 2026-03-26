<?php

class BrevoMailer {
    private $apiKey;
    private $senderEmail;
    private $senderName;

    public function __construct($apiKey, $senderEmail, $senderName = "Society Sync Support") {
        $this->apiKey = $apiKey;
        $this->senderEmail = $senderEmail;
        $this->senderName = $senderName;
    }

    public function send($toEmail, $subject, $htmlContent) {
        $data = [
            "sender" => ["name" => $this->senderName, "email" => $this->senderEmail],
            "to" => [["email" => $toEmail]],
            "subject" => $subject,
            "htmlContent" => $htmlContent
        ];

        $ch = curl_init("https://api.brevo.com/v3/smtp/email");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "api-key: " . $this->apiKey,
            "Content-Type: application/json",
            "Accept: application/json"
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return true;
        } else {
            return $response; // Return error message/response for debugging
        }
    }
}
?>
