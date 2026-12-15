
<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid course ID.');
}

// Fetch the selected course
$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

// Delete only after confirmation through POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $stmt = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        // Delete the uploaded image after database deletion
        if (!empty($course['ImageURL'])) {

            $path = __DIR__ . '/uploads/' . basename($course['ImageURL']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        exit('Unable to delete this course. It may be linked to other records.');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | GyanYatra</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="add-course-container">

        <h2>Delete Course</h2>

        <p>
            Are you sure you want to delete
            <strong><?= htmlspecialchars($course['CourseName']) ?></strong>?
        </p>

        <p>This action cannot be undone.</p>

        <form method="POST">

            <button type="submit">Yes, Delete</button>

            <a href="index.php">Cancel</a>

        </form>

    </div>

</body>
</html>
