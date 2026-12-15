<?php
// Copy this file to config.php and enter your own local database settings.
const DB_SERVER = 'localhost';
const DB_USERNAME = 'your_database_user';
const DB_PASSWORD = 'your_database_password';
const DB_NAME = 'your_database_name';

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn === false) {
    die('ERROR: Could not connect. ' . mysqli_connect_error());
}
