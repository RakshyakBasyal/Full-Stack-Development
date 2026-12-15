
<?php
require __DIR__ . '/connect.php';

$errors = [];

$courseName = '';
$description = '';
$imageAlt = '';
$level = '';
$duration = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $courseName = trim($_POST['courseName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageAlt = trim($_POST['imageAlt'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    // Validate course name
    if ($courseName === '') {
        $errors[] = 'Course name is required.';
    } elseif (mb_strlen($courseName) > 150) {
        $errors[] = 'Course name cannot exceed 150 characters.';
    }

    // Validate level
    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

    if ($level !== '' && !in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Validate duration
    if ($duration !== '') {
        if (!ctype_digit($duration) || (int)$duration < 1) {
            $errors[] = 'Duration must be a whole number greater than 0.';
        }
    }

    // Workshop: Secure image upload
    $maxSize = 2 * 1024 * 1024; // 2 MB

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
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

        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Move uploaded image
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;
        }
    }

    // Save course in database
    if (!$errors) {

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                (CourseName, Description, ImageURL, ImageAlt, Level, DurationWeeks)
                VALUES
                (:name, :description, :image, :alt, :level, :duration)'
            );

            $stmt->execute([
                'name' => $courseName,
                'description' => $description ?: null,
                'image' => $imageFile,
                'alt' => $imageAlt ?: null,
                'level' => $level ?: null,
                'duration' => $duration !== '' ? (int)$duration : null
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove uploaded image if database operation fails
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | GyanYatra</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="add-course-container">

        <h2>Add New Course</h2>

        <?php if ($errors): ?>
            <ul class="add-course-errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="add-course-group">
                <label for="courseName">Course Name</label>
                <input
                    type="text"
                    id="courseName"
                    name="courseName"
                    value="<?= htmlspecialchars($courseName) ?>"
                    required>
            </div>

            <div class="add-course-group">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="add-course-group">
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input
                    type="file"
                    id="file"
                    name="file"
                    accept="image/jpeg,image/png,image/webp">
            </div>

            <div class="add-course-group">
                <label for="imageAlt">Image Alt Text</label>
                <input
                    type="text"
                    id="imageAlt"
                    name="imageAlt"
                    value="<?= htmlspecialchars($imageAlt) ?>">
            </div>

            <div class="add-course-group">
                <label for="level">Course Level</label>
                <select id="level" name="level">
                    <option value="">Select Level</option>
                    <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                    <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                    <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                </select>
            </div>

            <div class="add-course-group">
                <label for="duration">Duration (Weeks)</label>
                <input
                    type="number"
                    id="duration"
                    name="duration"
                    min="1"
                    value="<?= htmlspecialchars($duration) ?>">
            </div>

            <button type="submit">Add Course</button>

        </form>

        <p class="add-course-back">
            <a href="index.php">← Back to Courses</a>
        </p>

    </div>

</body>
</html>
