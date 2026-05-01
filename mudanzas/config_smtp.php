<?php
/**
 * Configuración SMTP para Banahosting
 * 
 * IMPORTANTE: Completa estos datos con tu información real
 */

return [
    // Servidor SMTP de Banahosting
    'host' => 'mail.portesymudanzassaura.com',
    'port' => 465,
    'encryption' => 'ssl', // ssl para puerto 465
    
    // Credenciales de la cuenta de email
    'username' => 'noreply@portesymudanzassaura.com',
    'password' => 'fsNXFh7%+-lt', // ← CAMBIA ESTO
    
    // Email de destino (donde llegarán los formularios)
    'email_destino' => 'info@portesymudanzassaura.com',
    
    // Datos del remitente
    'from_email' => 'noreply@portesymudanzassaura.com',
    'from_name' => 'Web Portes y Mudanzas Saura'
];
?>