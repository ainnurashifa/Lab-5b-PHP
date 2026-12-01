
<?php
session_start();

// Check user login session
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "Lab_5b");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve users data
$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
</head>
<body>

<h2>Users List</h2>

<p>
    Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
</p>

<p>
    <a href="logout.php">Logout</a>
</p>

<table border="1" cellpadding="10">

    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Access Level</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

    <tr>
        <td>
            <?php echo htmlspecialchars($row['matric']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($row['name']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($row['role']); ?>
        </td>

        <td>
            <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">
                Update
            </a>

            |

            <a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
               onclick="return confirm('Are you sure you want to delete this user?');">
                Delete
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>

<?php
$conn->close();
?>
