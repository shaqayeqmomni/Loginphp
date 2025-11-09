<?php
$password = $_POST["password"];
$username = $_POST["username"];

if ($username == "momeni" && $password == "708090") {
    echo "OK";
} else {
    header("location: login.php?status=error");
}