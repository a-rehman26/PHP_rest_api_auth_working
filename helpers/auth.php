<?php
require "jwt.php";

$JWT_SECRET = "CHANGE_THIS_SECRET_KEY";

function authUser($conn)
{
    global $JWT_SECRET;

    $headers = getallheaders();

    if (!isset($headers["Authorization"])) return false;

    $token = trim(str_replace("Bearer", "", $headers["Authorization"]));

    $data = verifyJWT($token, $JWT_SECRET);

    if (!$data) return false;

    $stmt = mysqli_prepare($conn, "SELECT id, username FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $data["id"]);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}
