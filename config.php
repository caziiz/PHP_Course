<?php
$conn = new mysqli("localhost", "root", "", "student_practice");

if ($conn->connect_error) {
    die(json_encode(["status" => false, "message" => "Connection failed"]));
}