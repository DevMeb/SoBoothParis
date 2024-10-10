<?php

namespace App\Services;

use App\Exceptions\ExpiredTokenException;
use App\Exceptions\InvalidTokenException;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    public static function generate()
    {
        $payload = [
            'iss' => "http://ton-site.com", // L'émetteur du token
            'aud' => "http://ton-site.com", // Le public du token
            'iat' => time(), // Heure de génération
            'exp' => time() + 3600, // Expiration (1 heure)
        ];

        $jwt = JWT::encode($payload, env('JWT_SECRET'), 'HS256'); // Utilise une clé secrète
        return $jwt;
    }

    public static function verify(string $BearerToken)
    {
        try {

            if (!$BearerToken || strpos($BearerToken, 'Bearer ') !== 0) {
                throw new InvalidTokenException('Le token est manquant ou mal formé.');
            }

            $jwt = substr($BearerToken, 7);

            $decoded = JWT::decode($jwt, new Key(env('JWT_SECRET'), 'HS256'));

            return $decoded;
        } catch (ExpiredException $e) {
            throw new ExpiredTokenException();
        } catch (\Exception $e) {
            throw new InvalidTokenException();
        }
    }
    
}
