<?php
require __DIR__ . '/connect.php';

$errors = [];

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid course ID.');
}

// Fetch existing course
$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

// Load existing values
$courseName = $course['CourseName'];
$description = $course['Description'] ?? '';
$imageAlt = $course['ImageAlt'] ?? '';
$level = $course['Level'] ?? '';
$duration = $course['DurationWeeks'] ?? '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['CourseName'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $imageAlt = trim($_POST['ImageAlt'] ?? '');
    $level = $_POST['Level'] ?? '';
    $duration = trim($_POST['DurationWeeks'] ?? '');

    // Validation
    if ($courseName === '' || mb_strlen($courseName) > 150) {
        $errors[] = 'Course name is required and must fit the course name column.';
    }

    if (mb_strlen($imageAlt) > 255) {
        $errors[] = 'Image alt text must not exceed 255 characters.';
    }

    if ($level !== '' && !in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Please select a valid course level.';
    }

    if ($duration !== '' && filter_var($duration, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Duration must be a whole number.';
    } elseif ($duration !== '' && (int)$duration < 1) {
        $errors[] = 'Duration must be at least 1 week.';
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

    // Update database if there are no errors
    if (!$errors) {

        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :name,
                     Description = :description,
                     ImageURL = COALESCE(:image, ImageURL),
                     ImageAlt = :alt,
                     Level = :level,
                     DurationWeeks = :duration
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'name' => $courseName,
                'description' => $description ?: null,
                'image' => $imageFile,
                'alt' => $imageAlt ?: null,
                'level' => $level ?: null,
                'duration' => $duration !== '' ? (int)$duration : null,
                'id' => $id
            ]);

            // Delete old image after successful update
            if ($imageFile !== null && !empty($course['ImageURL'])) {

                $oldPath = __DIR__ . '/uploads/' . basename($course['ImageURL']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {

            // Remove newly uploaded image if database update fails
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | GyanYatra</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="add-course-container">

        <h2>Edit Course</h2>

        <?php if ($errors): ?>
            <ul class="add-course-errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="add-course-group">
                <label for="CourseName">Course Name</label>
                <input type="text" id="CourseName" name="CourseName"
                    value="<?= htmlspecialchars($courseName) ?>" required>
            </div>

            <div class="add-course-group">
                <label for="Description">Description</label>
                <textarea id="Description" name="Description"><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="add-course-group">

                <label>Current Image</label>

                <?php if (!empty($course['ImageURL'])): ?>

                    <?php
                    $currentImage = str_starts_with($course['ImageURL'], 'http://')
                        || str_starts_with($course['ImageURL'], 'https://')
                        ? $course['ImageURL']
                        : 'uploads/' . basename($course['ImageURL']);
                    ?>

                    <img
                        src="<?= htmlspecialchars($currentImage) ?>"
                        alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>"
                        style="width: 200px; height: auto; display: block; margin-bottom: 10px;">

                <?php else: ?>

                    <p>No image uploaded yet.</p>

                <?php endif; ?>

            </div>

            <div class="add-course-group">

                <label for="file">Replace Image (JPG, PNG or WEBP, maximum 2 MB)</label>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept="image/jpeg,image/png,image/webp">

                <small>Leave this empty to keep the current image.</small>

            </div>

            <div class="add-course-group">
                <label for="ImageAlt">Image Alt Text</label>
                <input type="text" id="ImageAlt" name="ImageAlt"
                    value="<?= htmlspecialchars($imageAlt) ?>">
            </div>

            <div class="add-course-group">
                <label for="Level">Course Level</label>
                <select id="Level" name="Level">
                    <option value="">Select Level</option>
                    <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                    <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                    <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                </select>
            </div>

            <div class="add-course-group">
                <label for="DurationWeeks">Duration (Weeks)</label>
                <input type="number" id="DurationWeeks" name="DurationWeeks"
                    min="1"
                    value="<?= htmlspecialchars((string)$duration) ?>">
            </div>

            <button type="submit">Save Changes</button>

        </form>

        <p class="add-course-back">
            <a href="index.php">← Back to Courses</a>
        </p>

    </div>

</body>

</html>