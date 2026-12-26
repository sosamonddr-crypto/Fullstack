<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

// What the visitor typed or chose (from the address bar)
$search = trim($_GET['q'] ?? '');
$courseId = trim($_GET['course'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// Build the WHERE part from fixed SQL text only
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($courseId !== '') {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resources r
             INNER JOIN Courses c ON r.CourseID = c.CourseID';

// Count the matching rows, using the SAME FROM, JOIN and WHERE
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.URL, r.ThumbnailFile,
               c.CourseName, c.Description, c.Level, c.DurationWeeks'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// The courses for the filter dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Courses ORDER BY CourseName'
)->fetchAll();

echo $blade->run('home', [
    'resources'  => $resources,
    'courses'    => $courses,
    'search'     => $search,
    'courseId'   => $courseId,
    'totalPages' => $totalPages,
]);