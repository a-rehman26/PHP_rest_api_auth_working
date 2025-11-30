<?php
header("Content-Type: application/json");

require "../config/db.php";
require "../helpers/jwt.php";

$JWT_SECRET = "CHANGE_THIS_SECRET_KEY";

$data = json_decode(file_get_contents("php://input"), true);

$refreshToken = $data["refresh"];

$payload = verifyJWT($refreshToken, $JWT_SECRET);

if (!$payload) {
    echo json_encode(["error" => "Invalid refresh token"]);
    exit;
}

$newAccess = createJWT([
    "id" => $payload["id"],
    "exp" => time() + 900
], $JWT_SECRET);

echo json_encode(["access_token" => $newAccess]);
