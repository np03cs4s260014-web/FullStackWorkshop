<?php
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid course ID");
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $length = trim($_POST['length'] ?? '');

    if ($title === '' || strlen($title) > 150 ||
        $description === '' || $level === '' ||
        !ctype_digit($length) || (int)$length < 1) {

        $error = "Please enter valid course details.";

    } else {

        // Keep the existing image if no new image is selected
        $imageFile = $course['CourseImage'];
        $imagePath = null;

        $file = $_FILES['file'] ?? null;

        if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

            $maxSize = 2 * 1024 * 1024;

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if ($file['error'] !== UPLOAD_ERR_OK) {

                $error = "Image upload failed. Please try again.";

            } elseif ($file['size'] > $maxSize) {

                $error = "Image must be under 2 MB.";

            } elseif (!is_uploaded_file($file['tmp_name'])) {

                $error = "Invalid uploaded file.";

            } else {

                // Detect actual MIME type
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                // Check allowed MIME types
                if (!isset($allowed[$mime])) {

                    $error = "Only JPG, PNG or WEBP images are allowed.";

                } else {

                    $uploadDir = __DIR__ . '/uploads/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    // Generate a random image filename
                    $imageFile = bin2hex(random_bytes(16)) .
                                 '.' . $allowed[$mime];

                    $imagePath = $uploadDir . $imageFile;

                    if (!move_uploaded_file(
                        $file['tmp_name'],
                        $imagePath
                    )) {

                        $error = "Could not save the new image.";
                        $imagePath = null;
                        $imageFile = $course['CourseImage'];
                    }
                }
            }
        }

        if ($error === "") {

            try {

                $sql = "UPDATE courses
                        SET title = ?,
                            description = ?,
                            level = ?,
                            length = ?,
                            CourseImage = ?
                        WHERE id = ?";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $title,
                    $description,
                    $level,
                    (int)$length,
                    $imageFile,
                    $id
                ]);

                // Delete old image after successful update
                if ($imagePath !== null &&
                    !empty($course['CourseImage'])) {

                    $oldPath = __DIR__ . '/uploads/' .
                               basename($course['CourseImage']);

                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                header("Location: index.php");
                exit;

            } catch (PDOException $e) {

                // Remove newly uploaded image if database update fails
                if ($imagePath !== null && is_file($imagePath)) {
                    unlink($imagePath);
                }

                error_log($e->getMessage());
                $error = "Could not update course.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<h1>Edit Course</h1>

<?php if ($error !== ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Course Title</label>
    <input type="text" name="title"
        value="<?= htmlspecialchars($course['title']) ?>" required>

    <label>Description</label>
    <textarea name="description" required><?= htmlspecialchars($course['description']) ?></textarea>

    <label>Level</label>
    <input type="text" name="level"
        value="<?= htmlspecialchars($course['level']) ?>" required>

    <label>Length</label>
    <input type="number" name="length" min="1"
        value="<?= htmlspecialchars($course['length']) ?>" required>

    <label>Current Image</label>

    <?php if (!empty($course['CourseImage'])): ?>

        <img src="uploads/<?= htmlspecialchars($course['CourseImage']) ?>"
             width="150" alt="Current course image">

    <?php else: ?>

        <p>No image uploaded.</p>

    <?php endif; ?>

    <br><br>

    <label for="file">Upload New Image (JPG, PNG or WEBP, maximum 2 MB)</label>

    <input type="file" id="file" name="file"
        accept="image/jpeg,image/png,image/webp">

    <br><br>

    <button type="submit">Update Course</button>

</form>

<br>

<a href="index.php">Back to Courses</a>

</body>
</html>