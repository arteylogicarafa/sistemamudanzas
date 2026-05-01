<?php
/**
 * PHPMailer - PHP email creation and transport class.
 * Versión simplificada para uso con SMTP
 */

class PHPMailer {
    public $Host = '';
    public $Port = 587;
    public $SMTPAuth = true;
    public $Username = '';
    public $Password = '';
    public $SMTPSecure = 'tls';
    public $From = '';
    public $FromName = '';
    public $Subject = '';
    public $Body = '';
    public $AltBody = '';
    public $CharSet = 'UTF-8';
    
    private $to = array();
    private $smtp_conn;
    private $error = '';
    
    public function addAddress($address, $name = '') {
        $this->to[] = array('email' => $address, 'name' => $name);
    }
    
    public function send() {
        // Conectar al servidor SMTP
        $this->smtp_conn = @fsockopen($this->Host, $this->Port, $errno, $errstr, 30);
        
        if (!$this->smtp_conn) {
            $this->error = "No se pudo conectar al servidor SMTP: $errstr ($errno)";
            return false;
        }
        
        // Leer respuesta inicial
        $response = fgets($this->smtp_conn, 515);
        if (substr($response, 0, 3) != '220') {
            $this->error = "Error en conexión SMTP: $response";
            return false;
        }
        
        // EHLO
        fputs($this->smtp_conn, "EHLO " . $_SERVER['SERVER_NAME'] . "\r\n");
        $response = fgets($this->smtp_conn, 515);
        
        // STARTTLS si es necesario
        if ($this->SMTPSecure == 'tls') {
            fputs($this->smtp_conn, "STARTTLS\r\n");
            $response = fgets($this->smtp_conn, 515);
            
            if (substr($response, 0, 3) == '220') {
                if (!stream_socket_enable_crypto($this->smtp_conn, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    $this->error = "No se pudo iniciar TLS";
                    return false;
                }
                // EHLO de nuevo después de TLS
                fputs($this->smtp_conn, "EHLO " . $_SERVER['SERVER_NAME'] . "\r\n");
                $response = fgets($this->smtp_conn, 515);
            }
        }
        
        // AUTH LOGIN
        if ($this->SMTPAuth) {
            fputs($this->smtp_conn, "AUTH LOGIN\r\n");
            $response = fgets($this->smtp_conn, 515);
            
            fputs($this->smtp_conn, base64_encode($this->Username) . "\r\n");
            $response = fgets($this->smtp_conn, 515);
            
            fputs($this->smtp_conn, base64_encode($this->Password) . "\r\n");
            $response = fgets($this->smtp_conn, 515);
            
            if (substr($response, 0, 3) != '235') {
                $this->error = "Error de autenticación SMTP. Verifica usuario y contraseña.";
                return false;
            }
        }
        
        // MAIL FROM
        fputs($this->smtp_conn, "MAIL FROM: <{$this->From}>\r\n");
        $response = fgets($this->smtp_conn, 515);
        
        // RCPT TO
        foreach ($this->to as $recipient) {
            fputs($this->smtp_conn, "RCPT TO: <{$recipient['email']}>\r\n");
            $response = fgets($this->smtp_conn, 515);
        }
        
        // DATA
        fputs($this->smtp_conn, "DATA\r\n");
        $response = fgets($this->smtp_conn, 515);
        
        // Headers y cuerpo del mensaje
        $message = "From: {$this->FromName} <{$this->From}>\r\n";
        $message .= "To: {$this->to[0]['email']}\r\n";
        $message .= "Subject: {$this->Subject}\r\n";
        $message .= "Content-Type: text/plain; charset={$this->CharSet}\r\n";
        $message .= "\r\n";
        $message .= $this->Body . "\r\n";
        $message .= ".\r\n";
        
        fputs($this->smtp_conn, $message);
        $response = fgets($this->smtp_conn, 515);
        
        if (substr($response, 0, 3) != '250') {
            $this->error = "Error al enviar mensaje: $response";
            return false;
        }
        
        // QUIT
        fputs($this->smtp_conn, "QUIT\r\n");
        fclose($this->smtp_conn);
        
        return true;
    }
    
    public function getError() {
        return $this->error;
    }
}
?>
