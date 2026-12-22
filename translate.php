<?php
// Tribal Language Translator - backend (PHP + MySQL)
// Runs on XAMPP / WAMP. Receives text from index.html and returns the translation.

$host = "localhost";
$user = "root";
$pass = "";
$db   = "tribal_translator";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed");
}
$conn->set_charset("utf8mb4");

$text = isset($_POST["text"]) ? trim($_POST["text"]) : "";
$from = isset($_POST["from_lang"]) ? $_POST["from_lang"] : "";
$to   = isset($_POST["to_lang"]) ? $_POST["to_lang"] : "";

if ($text === "") {
    echo "Enter text first!";
    exit;
}

// Remove punctuation and make lowercase so "Good morning!" matches "good morning"
$clean = strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $text));

// Prepared statement keeps the query safe from SQL injection
$sql = "SELECT translated_text FROM translations
        WHERE from_lang = ? AND to_lang = ? AND LOWER(source_text) = ?
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $from, $to, $clean);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo $row["translated_text"];
} else {
    echo "Translation not available yet for this phrase.";
}

$stmt->close();
$conn->close();
?>
