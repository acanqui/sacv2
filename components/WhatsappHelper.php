<?php

namespace app\components;

use Yii;

class WhatsappHelper
{
    /**
     * Envía un mensaje de texto por WhatsApp usando el contenedor WAHA local.
     *
     * @param string $celular Número del destinatario (ej. 77795056 o 59177795056)
     * @param string $mensaje Texto con formato WhatsApp (*negrita*, _cursiva_, \n)
     * @return bool True si se envió correctamente, False si falló
     */
    public static function enviarMensaje($celular, $mensaje)
    {
        if (empty($celular)) {
            return false;
        }

        // Limpiar caracteres no numéricos y añadir código de Bolivia (591) si tiene 8 dígitos
        $numero = preg_replace('/[^0-9]/', '', $celular);
        if (strlen($numero) === 8) {
            $numero = '591' . $numero;
        }

        $url     = Yii::$app->params['wahaUrl'];
        $apiKey  = Yii::$app->params['wahaApiKey'];
        $session = Yii::$app->params['wahaSession'];

        $payload = [
            'chatId'  => $numero . '@c.us',
            'text'    => $mensaje,
            'session' => $session,
        ];

        try {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'X-Api-Key: ' . $apiKey,
            ]);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Máximo 5 segundos de espera

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200 || $httpCode === 201) {
                return true;
            }

            Yii::error("Error WAHA ({$httpCode}): " . $response, 'whatsapp');
            return false;

        } catch (\Exception $e) {
            Yii::error("Excepción al enviar WhatsApp: " . $e->getMessage(), 'whatsapp');
            return false;
        }
    }
}