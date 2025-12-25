<?php

function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    return array_map('trim', explode(',', $string));
}

function saveStudent($name, $email, $skillsArray, $fileName) {
    $data = $name . '|' . $email . '|' . implode(',', $skillsArray) . '|' . $fileName . "\n";
    file_put_contents('students.txt', $data, FILE_APPEND);
}

function uploadPortfolioFile($file) {
    $allowed = ['image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024;

    if (!in_array($file['type'], $allowed)) {
        throw new Exception('Only JPG and PNG allowed');
    }

    if ($file['size'] > $maxSize) {
        throw new Exception('File must be under 2MB');
    }

    if (!is_dir('uploads')) {
        mkdir('uploads');
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = 'portfolio_' . time() . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], 'uploads/' . $newName)) {
        throw new Exception('Upload failed');
    }

    return $newName;
}

$page = $_GET['page'] ?? 'home';

?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Portfolio Manager</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; margin:0; }
        h2 { background:#2c3e50; color:#fff; padding:15px; margin:0; }
        a { margin-right:10px; color:#2980b9; font-weight:bold; }
        .container { padding:20px; }
        form { background:#fff; padding:20px; width:350px; box-shadow:0 0 10px #ccc; }
        input, button { width:100%; padding:8px; margin-top:5px; }
        button { background:#27ae60; color:#fff; border:none; cursor:pointer; }
        img { margin-top:10px; border-radius:5px; }
        hr { margin:20px 0; }
    </style>
</head>
<body>
<h2>Student Portfolio Manager</h2>
<div class="container">
<a href="?page=home">Home</a>
<a href="?page=add">Add Student</a>
<a href="?page=view">View Students</a>
<hr>

<?php

if ($page == 'home') {
    echo '<h3>Welcome</h3>';
    echo '<p>Manage student profiles and portfolio images.</p>';
}

elseif ($page == 'add') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $name = formatName($_POST['name']);
            $email = $_POST['email'];
            $skills = cleanSkills($_POST['skills']);
            $fileName = uploadPortfolioFile($_FILES['portfolio']);

            if (!validateEmail($email)) {
                throw new Exception('Invalid email');
            }

            saveStudent($name, $email, $skills, $fileName);
            echo '<p style="color:green">Student saved successfully</p>';
        } catch (Exception $e) {
            echo '<p style="color:red">' . $e->getMessage() . '</p>';
        }
    }
?>

<form method="post" enctype="multipart/form-data">
    Name:
    <input type="text" name="name" required>
    Email:
    <input type="email" name="email" required>
    Skills (comma separated):
    <input type="text" name="skills" required>
    Upload Portfolio Image:
    <input type="file" name="portfolio" required>
    <button type="submit">Save Student</button>
</form>

<?php }
elseif ($page == 'view') {
    echo '<h3>Student List</h3>';

    if (file_exists('students.txt')) {
        $students = file('students.txt');
        foreach ($students as $s) {
            list($name, $email, $skills, $image) = explode('|', trim($s));
            echo '<div style="background:#fff;padding:15px;margin-bottom:10px">';
            echo '<b>Name:</b> ' . $name . '<br>';
            echo '<b>Email:</b> ' . $email . '<br>';
            echo '<b>Skills:</b> ' . $skills . '<br>';
            echo '<img src="uploads/' . $image . '" width="120">';
            echo '</div>';
        }
    } else {
        echo '<p>No students found</p>';
    }
}
?>
</div>
<hr>
<p style="text-align:center">&copy; 2025 Student Portfolio Manager</p>
</body>
</html>
