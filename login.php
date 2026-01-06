<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST['student_id'];
    $password   = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT name, password FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        // ✅ VARIABLE NAMES MUST MATCH
        $stmt->bind_result($name, $hashed_password);
        $stmt->fetch();

        // ✅ DEBUG CHECK (TEMPORARY)
        // var_dump($hashed_password); exit;

        if (!empty($hashed_password) && password_verify($password, $hashed_password)) {

            $_SESSION['logged_in'] = true;
            $_SESSION['name'] = $name;

            header("Location: dashboard.php");
            exit();

        } else {
            echo "<p style='color:red;'>Incorrect password</p>";
        }

    } else {
        echo "<p style='color:red;'>Student ID not found</p>";
    }
}
?>
