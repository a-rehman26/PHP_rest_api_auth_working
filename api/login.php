<?php
header("Content-Type: application/json");

require "../config/db.php";
require "../helpers/jwt.php";

$JWT_SECRET = "CHANGE_THIS_SECRET_KEY";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data["username"];
$password = $data["password"];

$stmt = mysqli_prepare($conn, "SELECT id, password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user["password"])) {
    echo json_encode(["error" => "Invalid credentials"]);
    exit;
}

$access = createJWT([
    "id" => $user["id"],
    "exp" => time() + 900 // 15 mins
], $JWT_SECRET);

$refresh = createJWT([
    "id" => $user["id"],
    "exp" => time() + (7 * 24 * 60 * 60) // 7 days
], $JWT_SECRET);

echo json_encode([
    "access_token" => $access,
    "refresh_token" => $refresh
]);
