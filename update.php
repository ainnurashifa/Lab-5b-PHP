
<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "Lab_5b");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$matric = $_GET['matric'];

$stmt = $conn->prepare("SELECT * FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found!");
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare(
        "UPDATE users SET name = ?, role = ? WHERE matric = ?"
    );
    $stmt->bind_param("sss", $name, $role, $matric);

    if ($stmt->execute()) {
        header("Location: display.php");
        exit();
    } else {
        echo "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    Matric:
    <input type="text"
           value="<?php echo htmlspecialchars($user['matric']); ?>"
           disabled>
    <br><br>

    Name:
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           required>
    <br><br>

    Access Level:
    <select name="role">
        <option value="student"
        <?php if ($user['role'] == 'student') echo 'selected'; ?>>
            Student
        </option>

        <option value="lecturer"
        <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>
            Lecturer
        </option>
    </select>
    <br><br>

    <button type="submit" name="update">Update</button>

</form>

</body>
</html>
