<?php
function GET_DATABASE() {
    $database = new mysqli("localhost", "root", "", "blog");
    mysqli_set_charset($database, "utf8mb4");
    return $database;
}