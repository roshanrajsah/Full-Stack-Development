<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Level, CourseImage
     FROM Courses
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$courseName = $record['CourseName'];
$level = $record['Level'];
$errors = [];
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

$maxSize = 2 * 1024 * 1024;
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name'] ?? '');
    $level = $_POST['level'] ?? 'Beginner';

    if ($courseName === '' || mb_strlen($courseName) > 150) {
        $errors[] = 'Course name is required and must be 150 characters or fewer.';
    }

    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please choose a valid level.';
    }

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
            $update = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :course_name,
                     Level = :level,
                     CourseImage = COALESCE(:course_image, CourseImage)
                 WHERE CourseID = :id'
            );
            $update->execute([
                'course_name' => $courseName,
                'level' => $level,
                'course_image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <h1>Edit Course</h1>
        <p><a href="index.php">Back to Courses</a></p>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label for="course_name">Course Name</label>
            <input
                type="text"
                id="course_name"
                name="course_name"
                value="<?= htmlspecialchars($courseName) ?>"
            >

            <label for="level">Level</label>
            <select id="level" name="level">
                <?php foreach ($allowedLevels as $option): ?>
                    <option
                        value="<?= htmlspecialchars($option) ?>"
                        <?= $level === $option ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($option) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit">Save changes</button>
        </form>
    </main>
</body>

</html>