<?php
header("Content-Type: application/json");
require "../config/db.php";
require "../helpers/auth.php";

$user = authUser($conn);
if (!$user) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

echo json_encode([
    "status" => "ok",
    "message" => "Profile loaded",
    "profile_id" => $user["id"],
    "username" => $user["username"]
]);
