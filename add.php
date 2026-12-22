<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';
$description = '';
$level = '';
$length = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $length = trim($_POST['length'] ?? '');

    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    // Maximum file size: 2 MB
    $maxSize = 2 * 1024 * 1024;

    // Allowed MIME types and their extensions
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } elseif (!is_uploaded_file($file['tmp_name'])) {
            $errors[] = 'Invalid uploaded file.';

        } else {

            // Detect the actual MIME type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            // Check whether the MIME type is allowed
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save image if validation passes
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, level, length, CourseImage)
                 VALUES (:title, :description, :level, :length, :image)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'length' => $length,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Add New Course</h1>

<?php if ($errors): ?>
    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <label>Course Title</label>
    <input type="text" name="title"
        value="<?= htmlspecialchars($title) ?>" required>

    <label>Description</label>
    <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

    <label>Level</label>
    <input type="text" name="level"
        value="<?= htmlspecialchars($level) ?>">

    <label>Length</label>
    <input type="text" name="length"
        value="<?= htmlspecialchars($length) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
        accept="image/jpeg,image/png,image/webp">

    <button type="submit">Add Course</button>

</form>

<a href="index.php">Back to Courses</a>

</body>
</html>