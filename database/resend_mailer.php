<?php

class ResendMailer {
    private $apiKey;
    private $senderEmail;
    private $senderName;

    public function __construct($apiKey, $senderEmail, $senderName = "Society Sync Support") {
        $this->apiKey = trim($apiKey);
        $this->senderEmail = trim($senderEmail);
        $this->senderName = $senderName;
    }

    public function send($toEmail, $subject, $htmlContent) {
        $data = [
            "from" => "$this->senderName <$this->senderEmail>",
            "to" => [$toEmail],
            "subject" => $subject,
            "html" => $htmlContent
        ];

        $ch = curl_init("https://api.resend.com/emails");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . $this->apiKey,
            "Content-Type: application/json"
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
