<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM feedback WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}

$search = "";
$sql = "SELECT * FROM feedback";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $sql .= " WHERE id='$search' OR name LIKE '%$search%'";
}

$sql .= " ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset & base */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background: #f0f4f8;
            color: #333;
        }

        /* Header bar */
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            animation: slideDown 0.6s ease-out;
        }

        .header h2 {
            margin: 0;
            font-size: 1.8rem;
            letter-spacing: 1px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }

        @keyframes slideDown {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .logout {
            background: #ff4d4d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(255,0,0,0.3);
        }

        .logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255,0,0,0.4);
        }

        /* Container */
        .container {
            padding: 20px;
            max-width: 95%;
            margin: 20px auto;
        }

        /* Search bar */
        form input[type="text"] {
            padding: 10px 15px;
            width: 70%;
            border-radius: 25px;
            border: 1px solid #ccc;
            outline: none;
            transition: all 0.3s ease;
        }

        form input[type="text"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 8px rgba(102, 126, 234, 0.4);
        }

        .search-btn {
            padding: 10px 20px;
            border: none;
            background: #667eea;
            color: white;
            border-radius: 25px;
            cursor: pointer;
            margin-left: 5px;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: #5a6dd8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-size: 1rem;
        }

        tr:nth-child(even) { background: #f4f6f9; }
        tr:nth-child(odd) { background: #ffffff; }
        tr:hover { background: #e1e7ff; transition: all 0.3s ease; }

        td button {
            padding: 6px 12px;
            border: none;
            border-radius: 20px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .delete {
            background: #ff4d4d;
            box-shadow: 0 2px 5px rgba(255,0,0,0.3);
        }

        .delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255,0,0,0.5);
        }

        /* Responsive */
        @media (max-width: 600px) {
            .header h2 { font-size: 1.4rem; }
            form input[type="text"] { width: 60%; font-size: 0.9rem; }
            .search-btn { padding: 8px 15px; font-size: 0.9rem; }
            th, td { font-size: 0.85rem; padding: 8px 10px; }
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    <a href="logout.php"><button class="logout">Logout</button></a>
</div>

<div class="container">

    <form method="GET">
        <input type="text" name="search" placeholder="Search by ID or Name" value="<?= htmlspecialchars($search); ?>">
        <button class="search-btn">Search</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Rating</th>
            <th>Feedback</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td>⭐ <?= $row['rating']; ?></td>
            <td><?= $row['feedback']; ?></td>
            <td>
                <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this record?')">
                    <button class="delete">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>