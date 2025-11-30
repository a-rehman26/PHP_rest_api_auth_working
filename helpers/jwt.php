<?php

function base64UrlEncode($text)
{
    return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($text));
}

function base64UrlDecode($text)
{
    return base64_decode(str_replace(['-', '_'], ['+', '/'], $text));
}

function createJWT($payload, $secret)
{
    $header = base64UrlEncode(json_encode(["alg" => "HS256", "typ" => "JWT"]));

    $payload = base64UrlEncode(json_encode($payload));

    $signature = hash_hmac("sha256", "$header.$payload", $secret, true);

    return "$header.$payload." . base64UrlEncode($signature);
}

function verifyJWT($jwt, $secret)
{
    $parts = explode(".", $jwt);

    if (count($parts) !== 3) return false;

    [$header, $payload, $signature] = $parts;

    $expected = base64UrlEncode(hash_hmac("sha256", "$header.$payload", $secret, true));

    if ($signature !== $expected) return false;

    $data = json_decode(base64UrlDecode($payload), true);

    if ($data["exp"] < time()) return false;

    return $data;
}
