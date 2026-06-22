<?php

namespace app\components;

class JwtHelper
{
    private static $secret = "SMART_QUEUE_SECRET";

    public static function base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public static function generateToken($user)
    {
        $header = self::base64url_encode(json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT'
        ]));

        $payload = self::base64url_encode(json_encode([
            'user_id' => $user->id,
            'role' => $user->role,
            'time' => time()
        ]));

        $signature = self::base64url_encode(
            hash_hmac('sha256', "$header.$payload", self::$secret, true)
        );

        return "$header.$payload.$signature";
    }
}