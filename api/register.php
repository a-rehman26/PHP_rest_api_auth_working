<?php
header("Content-Type: application/json");
require "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data["username"];
$password = password_hash($data["password"], PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $username, $password);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status" => "ok", "message" => "User registered successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Username taken"]);
}
