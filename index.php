<?php include 'db.php'; ?>

<?php
// Variables
$update = false;
$id = $name = $enroll = $mobile = $course = $previouscourse = "";
$errors = [];

// CREATE
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $enroll = $_POST['enroll'];
    $mobile = $_POST['mobile'];
    $course = $_POST['course'];
    $previouscourse = $_POST['previouscourse'];

    if (!preg_match('/^\d{12}$/', $enroll)) {
        $errors[] = "Enroll number must be exactly 12 digits.";
    }
    if (!preg_match('/^\d{10}$/', $mobile)) {
        $errors[] = "Mobile number must be exactly 10 digits.";
    }

    if (empty($errors)) {
        $conn->query("INSERT INTO students (name, enroll, mobile, course, previouscourse) 
                      VALUES ('$name', '$enroll', '$mobile', '$course', '$previouscourse')");
        header("Location: index.php");
        exit();
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: index.php");
    exit();
}

// EDIT
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $row = $result->fetch_assoc();
    $name = $row['name'];
    $enroll = $row['enroll'];
    $mobile = $row['mobile'];
    $course = $row['course'];
    $previouscourse = $row['previouscourse'];
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $enroll = $_POST['enroll'];
    $mobile = $_POST['mobile'];
    $course = $_POST['course'];
    $previouscourse = $_POST['previouscourse'];

    if (!preg_match('/^\d{12}$/', $enroll)) {
        $errors[] = "Enroll number must be exactly 12 digits.";
    }
    if (!preg_match('/^\d{10}$/', $mobile)) {
        $errors[] = "Mobile number must be exactly 10 digits.";
    }

    if (empty($errors)) {
        $conn->query("UPDATE students SET name='$name', enroll='$enroll', mobile='$mobile', 
                      course='$course', previouscourse='$previouscourse' WHERE id=$id");
        header("Location: index.php");
        exit();
    }
}

// Search & Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$offset = ($page - 1) * $limit;
$search = $_GET['search'] ?? '';
$where = "";

if (!empty($search)) {
    $searchEscaped = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$searchEscaped%' OR enroll LIKE '%$searchEscaped%' 
              OR mobile LIKE '%$searchEscaped%' OR course LIKE '%$searchEscaped%' 
              OR previouscourse LIKE '%$searchEscaped%'";
}

// Total records
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM students $where");
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Current page records
$result = $conn->query("SELECT * FROM students $where ORDER BY id DESC LIMIT $limit OFFSET $offset");

function highlight($text, $term) {
    if ($term == '') return htmlspecialchars($text);
    return preg_replace("/(" . preg_quote($term) . ")/i", "<mark>$1</mark>", htmlspecialchars($text));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student CRUD App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #2193b0, #6dd5ed);
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .table th, .table td {
            vertical-align: middle;
        }
        mark {
            background: #ffeb3b;
            padding: 2px 4px;
            border-radius: 3px;
        }
        .btn-warning {
            background: #ffc107;
            border: none;
        }
        .btn-danger {
            background: #dc3545;
            border: none;
        }
        h2 {
            color: white;
            text-shadow: 1px 1px 2px black;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Student CRUD Application</h2>

    <!-- Error messages -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= $err ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <?= $update ? "Update Student" : "Add Student" ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="id" value="<?= $id ?>">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?= $name ?>" required>
                </div>
                <div class="mb-3">
                    <label>Enroll (12 digits)</label>
                    <input type="text" name="enroll" class="form-control" value="<?= $enroll ?>" pattern="\d{12}" title="Enroll number must be 12 digits" required>
                </div>
                <div class="mb-3">
                    <label>Mobile (10 digits)</label>
                    <input type="text" name="mobile" class="form-control" value="<?= $mobile ?>" pattern="\d{10}" required>
                </div>
                <div class="mb-3">
                    <label>Course</label>
                    <input type="text" name="course" class="form-control" value="<?= $course ?>" required>
                </div>
                <div class="mb-3">
                    <label>Previous Course</label>
                    <input type="text" name="previouscourse" class="form-control" value="<?= $previouscourse ?>" required>
                </div>
                <div class="d-grid">
                    <?php if ($update): ?>
                        <button type="submit" name="update" class="btn btn-warning">Update</button>
                    <?php else: ?>
                        <button type="submit" name="save" class="btn btn-primary">Save</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Search -->
    <form class="mb-4" method="GET">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-outline-light bg-primary text-white">Search</button>
        </div>
    </form>

    <!-- Student Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Enroll</th>
                <th>Mobile</th>
                <th>Course</th>
                <th>Previous Course</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= highlight($row['name'], $search) ?></td>
                    <td><?= highlight($row['enroll'], $search) ?></td>
                    <td><?= highlight($row['mobile'], $search) ?></td>
                    <td><?= highlight($row['course'], $search) ?></td>
                    <td><?= highlight($row['previouscourse'], $search) ?></td>
                    <td>
                        <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏ Edit</a>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student?')">🗑 Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
</body>
</html>
