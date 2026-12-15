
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
$imageURL = $course['ImageURL'] ?? '';
$imageAlt = $course['ImageAlt'] ?? '';
$level = $course['Level'] ?? '';
$duration = $course['DurationWeeks'] ?? '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['CourseName'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $imageURL = trim($_POST['ImageURL'] ?? '');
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

    // Update database if there are no errors
    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE Courses
             SET CourseName = :name,
                 Description = :description,
                 ImageURL = :image,
                 ImageAlt = :alt,
                 Level = :level,
                 DurationWeeks = :duration
             WHERE CourseID = :id'
        );

        $stmt->execute([
            'name' => $courseName,
            'description' => $description ?: null,
            'image' => $imageURL ?: null,
            'alt' => $imageAlt ?: null,
            'level' => $level ?: null,
            'duration' => $duration !== '' ? (int)$duration : null,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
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

        <form method="POST">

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
                <label for="ImageURL">Image URL</label>
                <input type="text" id="ImageURL" name="ImageURL"
                    value="<?= htmlspecialchars($imageURL) ?>">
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
