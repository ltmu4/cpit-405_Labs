<?php
/*
 * Name: Lena Turki Al-Malki
 * Student ID: 2306110
 * Course: CPIT-405
 * Lab 11: Ajax (DOM, XML, JSON, PHP)
 */

// ===================== Question 1: store the table data as an array with keys =====================
// Each row of the table is an associative array (key => value)
$students = array(
    array("Name" => "Mohammad", "Total" => 4),
    array("Name" => "Fahad", "Total" => 3.5)
);

// ===================== Question 2: translate the table into JSON =====================
// tell the browser that the response is JSON
header("Content-Type: application/json");

// json_encode converts the PHP array into a JSON string
echo json_encode($students);
?>