<?php

require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT CourseImage FROM courses WHERE id = :id");
$stmt->execute([':id' => $id]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether the course exists
if (!$course) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM courses WHERE id = :id");
$stmt->execute([':id' => $id]);

// Delete the uploaded image
if (!empty($course['CourseImage'])) {

    $imageName = basename($course['CourseImage']);
    $imagePath = __DIR__ . '/uploads/' . $imageName;

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

header('Location: index.php');
exit;

?>