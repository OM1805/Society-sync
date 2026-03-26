<?php

class SmtpMailer {
    private $host;
    private $port;
    private $username;
    private $password;
    private $error;

    public function __construct($host, $port, $username, $password) {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
    }

    public function send($to, $subject, $message, $fromName = 'Society Sync') {
        $header = "To: $to\r\n";
        $header .= "From: $fromName <$this->username>\r\n";
        $header .= "Subject: $subject\r\n";
        $header .= "Content-Type: text/plain; charset=utf-8\r\n\r\n";
        $content = $message;

        $smtp = @fsockopen("ssl://" . $this->host, $this->port, $errno, $errstr, 30);
        if (!$smtp) {
            $this->error = "Connection failed: $errstr ($errno)";
            return false;
        }

        $this->getResponse($smtp); // 220

        fwrite($smtp, "EHLO " . $this->host . "\r\n");
        $this->getResponse($smtp); // 250

        fwrite($smtp, "AUTH LOGIN\r\n");
        $this->getResponse($smtp); // 334

        fwrite($smtp, base64_encode($this->username) . "\r\n");
        $this->getResponse($smtp); // 334

        fwrite($smtp, base64_encode($this->password) . "\r\n");
        $this->getResponse($smtp); // 235

        fwrite($smtp, "MAIL FROM: <$this->username>\r\n");
        $this->getResponse($smtp); // 250

        fwrite($smtp, "RCPT TO: <$to>\r\n");
        $this->getResponse($smtp); // 250

        fwrite($smtp, "DATA\r\n");
        $this->getResponse($smtp); // 354

        fwrite($smtp, $header . $content . "\r\n.\r\n");
        $this->getResponse($smtp); // 250

        fwrite($smtp, "QUIT\r\n");
        fclose($smtp);

        return true;
    }

    private function getResponse($smtp) {
        $data = "";
        while ($str = fgets($smtp, 515)) {
            $data .= $str;
            if (substr($str, 3, 1) == " ") break;
        }
        return $data;
    }

    public function getError() {
        return $this->error;
    }
}
?>
