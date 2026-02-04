<?php
use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;

class JWT
{

    private static $key = "boomslang_e8faff6d364a46a34b92931d48033082a64d9dd7fc04ce80a077f65f22d7bc77";
    private static $algorithm = 'HS256';

    public static function generateFixedToken()
    {
        $payload = [
            'iat' => time(),
            'exp' => time() + (365 * 24 * 60 * 60 * 10),
            'data' => [
                'app' => 'boomslang',
                'version' => '1.0',
                'authorized' => true
            ]
        ];

        return FirebaseJWT::encode($payload, self::$key, self::$algorithm);

    }

    public static function validate($token)
    {
        try {
            $decoded = FirebaseJWT::decode($token, new Key(self::$key, self::$algorithm));
            return (array) $decoded->data;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function getTokenFromHeader()
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            return null;
        }

        if (preg_match('/Bearer\s+(.*)$/i', $headers['Authorization'], $matches)) {
            return $matches[1];
        }

        return null;
    }

    public static function verify()
    {
        $token = self::getTokenFromHeader();

        if (!$token) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Token não fornecido'
            ]);
            exit;
        }

        $data = self::validate($token);

        if (!$data) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Token inválido ou expirado'
            ]);
            exit;
        }

        return $data;


    }
}

?>