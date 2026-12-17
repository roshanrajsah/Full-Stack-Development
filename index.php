<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
if (!in_array($filter, $allowedLevels, true)) {
    $filter = '';
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses c';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.CourseName, c.Level, c.CourseImage'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <h1>Courses</h1>
        <p><a href="add.php">Add Course</a></p>

        <form method="get" action="index.php">
            <input
                type="search"
                name="q"
                placeholder="Search"
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="filter">
                <option value="">All</option>
                <?php foreach ($allowedLevels as $option): ?>
                    <option
                        value="<?= htmlspecialchars($option) ?>"
                        <?= $filter === $option ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($option) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <?php if (!$rows): ?>
            <p>No records found.</p>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <article class="card">
                    <?php if (!empty($row['CourseImage'])): ?>
                        <img
                            src="uploads/<?= htmlspecialchars(basename($row['CourseImage'])) ?>"
                            alt="<?= htmlspecialchars($row['CourseName']) ?>"
                        >
                    <?php endif; ?>
                    <h2><?= htmlspecialchars($row['CourseName']) ?></h2>
                    <p><?= htmlspecialchars($row['Level']) ?></p>
                    <p>
                        <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                    </p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>

        <nav class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                $linkParams = ['page' => $i];
                if ($search !== '') {
                    $linkParams['q'] = $search;
                }
                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }
                $url = 'index.php?' . http_build_query($linkParams);
                ?>
                <a href="<?= htmlspecialchars($url) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    </main>
</body>

</html>