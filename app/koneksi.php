<?php

$host = "master";
$port = "5432";
$dbname = "laundry";
$user = "postgres";
$password = "admin123";

$conn = pg_connect(
    "host=$host 
     port=$port 
     dbname=$dbname 
     user=$user 
     password=$password"
);

if (!$conn) {
    die("Koneksi database gagal!");
}

?>