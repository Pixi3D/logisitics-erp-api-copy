<?php

/**
 * Send an SMS via the MAXXtext API.
 *
 * @param  string  $mobile   Recipient mobile number (09xxxxxxxxx or 63xxxxxxxxx)
 * @param  string  $message  Message body (plain text, will be URL-encoded)
 * @param  bool    $debug    When true, sets blackhole=1 (no actual send, no cost)
 * @return array|false       Decoded API response array, or false on cURL failure
 */
function send_sms($payload)
{
    $ch = curl_init('https://svr36.synermaxx.asia/api/sendmsg.php');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'appkey: bWVkZXRoaXhhcGk6NDlkYjVjODI3NTc5NDlhYmZlYWRjY2FjOTkxZDk2ZjA=',
        ],
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($error || $response === false) {
        log_message('error', 'send_sms cURL error: ' . $error);
        return false;
    }

    return json_decode($response, true);
}
