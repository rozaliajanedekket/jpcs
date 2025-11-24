<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Management</title>
    <style>
        body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 20px;
        background: #81ffabff;
        color: #333;
        }

        h1, h2, p {
            text-align: center;
            color: #2c3e50;
        }

        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 90%;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px 15px;
            text-align: left;
        }

        th {
            background: #7a7a7aff;
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #9bffbcff;
            transition: background 0.3s ease;
        }

        .message {
            text-align: center;
            padding: 12px;
            margin: 15px auto;
            width: 60%;
            border-radius: 6px;
            font-weight: 500;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border-left: 6px solid #28a745;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 6px solid #f44336;
        }

        .btn {
            padding: 8px 14px;
            margin: 2px;
            cursor: pointer;
            border-radius: 4px;
            border: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background-color: #f44336;
        }

        .btn-edit {
            background-color: #f39c12;
            color: white;
        }

        .btn-edit:hover {
            background-color: #d35400;
        }

        .search-box {
            text-align: center;
            margin: 20px;
        }

        input[type="text"], input[type="date"], input[type="email"], input[type="submit"] {
            padding: 10px;
            margin: 6px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input[type="text"], input[type="email"] {
            width: 280px;
        }

        input[type="submit"] {
            background: #03df8aff;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #03df8aff;
        }

    </style>
</head>
<body>
    <h1>Student Information Management</h1>
    
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='message success'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    if (isset($_SESSION['error'])) {
        echo "<div class='message error'>" . $_SESSION['error'] . "</div>";
        unset($_SESSION['error']);
    }
    ?>

    <h2>Add New Student</h2>
    <form action="process.php" method="post">
        <table border="1">
            <tr>
                <td><strong>Name:</strong></td>
                <td><input type="text" name="name" placeholder="Enter Full Name" required></td>
            </tr>
            <tr>
                <td><strong>Birthdate:</strong></td>
                <td><input type="date" name="bday" required></td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td><input type="email" name="email" placeholder="Enter Email Address" required></td>
            </tr>
            <tr>
                <td><strong>CP Number:</strong></td>
                <td><input type="text" name="cpnum" placeholder="Enter Contact Number" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input class="btn" onclick="return confirm('Are you sure you want to add this student?')" 
                           type="submit" name="submit_student" value="Add Student">
                </td>
            </tr>
        </table>
    </form>

    <div class="search-box">
        <h2>Search Students</h2>
        <form method="post" action="">
            <input type="text" name="search" placeholder="Search by name, email, or contact number" 
                   value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
            <input type="submit" name="submit_search_student" value="Search">
            <input type="submit" name="clear_search_student" value="Clear">
        </form>
    </div>

    <h2>List of Students</h2>
    <?php 
    include_once 'connect.php';

    if (isset($_POST['submit_search_student']) && !empty($_POST['search'])) {
        $search = $conn->real_escape_string($_POST['search']);
        $sql = "SELECT * FROM studinfo
                WHERE name LIKE '%$search%'
                OR email LIKE '%$search%'
                OR cpnumber LIKE '%$search%'
                ORDER BY name ASC";
    } else {
        $sql = "SELECT * FROM studinfo ORDER BY name ASC";
    }

    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Birthdate</th>
            <th>Email</th>
            <th>CP Number</th>
            <th>Actions</th>
        </tr>";
        
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . htmlspecialchars($row['name']) . "</td>     
            <td>" . htmlspecialchars($row['birthdate']) . "</td>  
            <td>" . htmlspecialchars($row['email']) . "</td>  
            <td>" . htmlspecialchars($row['cpnumber']) . "</td>
            <td>
                <form method='post' action='update_student.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row['id'] . "' />
                    <input type='submit' class='btn btn-edit' value='Edit' />
                </form>
                
                <form method='post' action='process.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row['id'] . "' />
                    <input type='submit' style='background: #f44336' class='btn btn-delete' name='submit_delete_student' value='Delete' 
                        onclick='return confirm(\"Are you sure you want to delete " . htmlspecialchars($row['name']) . "?\")' />
                </form>
            </td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No students found.</p>";
    }
    
    $conn->close();
    ?>
</body>
</html>