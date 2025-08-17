<?php
session_start();
include "student_connection.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: user.php");
    exit();
}

$student_id = $_SESSION["student_id"];
$student = mysqli_fetch_assoc(mysqli_query($link, "SELECT * FROM students WHERE student_id = $student_id"));

// Handle Update Details
if (isset($_POST["update_details"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    
    $stmt = mysqli_prepare($link, "UPDATE students SET name = ?, email = ? WHERE student_id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $student_id);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Details updated successfully');</script>";
        // Refresh student data
        $student = mysqli_fetch_assoc(mysqli_query($link, "SELECT * FROM students WHERE student_id = $student_id"));
    } else {
        echo "<script>alert('Failed to update details');</script>";
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - LMS</title>
    <style>
        body { 
            font-family: sans-serif; 
            margin: 20px; 
            background-color: #f4f4f4; 
        }
        .dashboard { 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        .section { 
            background-color: #fff; 
            padding: 20px; 
            margin-bottom: 20px; 
            border-radius: 5px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        }
        h1, h2 { 
            color: #333; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        th, td { 
            padding: 10px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        th { 
            background-color: #4CAF50; 
            color: white; 
        }
        tr:hover { 
            background-color: #f5f5f5; 
        }
        .logout { 
            text-align: center; 
            margin-top: 20px; 
        }
        button, input[type="submit"] { 
            background-color: #4CAF50; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        button:hover, input[type="submit"]:hover { 
            background-color: #45a049; 
        }
        input[type="text"], input[type="email"] { 
            padding: 8px; 
            margin: 5px 0; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            width: 100%; 
            box-sizing: border-box; 
        }
        .search-container { 
            position: relative; 
            display: inline-block; 
            margin-bottom: 10px; 
        }
        .search-icon { 
            position: absolute; 
            right: 10px; 
            top: 50%; 
            transform: translateY(-50%); 
            cursor: pointer; 
        }
        #bookList { 
            display: none; 
            position: absolute; 
            background-color: white; 
            border: 1px solid #ddd; 
            width: 100%; 
            max-height: 200px; 
            overflow-y: auto; 
            z-index: 1000; 
        }
        #bookList option { 
            padding: 5px; 
            cursor: pointer; 
        }
        #bookList option:hover { 
            background-color: #f0f0f0; 
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1>Welcome, <?php echo htmlspecialchars($student['name']); ?>!</h1>

        <!-- Student Details -->
        <div class="section">
            <h2>Your Details</h2>
            <form method="POST">
                <table>
                    <tr><th>Student ID</th><td><?php echo $student['student_id']; ?></td></tr>
                    <tr><th>Name</th><td><input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required></td></tr>
                    <tr><th>Email</th><td><input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required></td></tr>
                </table>
                <input type="submit" name="update_details" value="Update">
            </form>
        </div>

        <!-- Available Books -->
        <div class="section">
            <h2>Available Books</h2>
            <div class="search-container">
                <input type="text" id="bookSearchInput" placeholder="Search by ISBN or Title">
                <span class="search-icon">🔍</span>
                <select id="bookList" size="5"></select>
            </div>
            <table id="booksTable">
                <tr><th>Book ID</th><th>Title</th><th>Author</th><th>ISBN</th></tr>
                <?php
                $result = mysqli_query($link, "SELECT * FROM books");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr><td>{$row['book_id']}</td><td>{$row['title']}</td><td>{$row['author']}</td><td>{$row['isbn']}</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No books available</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Issued Books -->
        <div class="section">
            <h2>Your Issued Books</h2>
            <table>
                <tr><th>Issue ID</th><th>Book Title</th><th>ISBN</th><th>Issue Date</th></tr>
                <?php
                $result = mysqli_query($link, "SELECT ib.issue_id, b.title, ib.isbn, ib.issue_date 
                    FROM issued_books ib 
                    JOIN books b ON ib.book_id = b.book_id 
                    WHERE ib.student_id = $student_id AND ib.return_date IS NULL");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr><td>{$row['issue_id']}</td><td>{$row['title']}</td><td>{$row['isbn']}</td><td>{$row['issue_date']}</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No books currently issued</td></tr>";
                }
                ?>
            </table>
        </div>

        <div class="logout">
            <a href="student_logout.php"><button>Logout</button></a>
        </div>
    </div>

    <script>
        // Search functionality for Available Books
        const bookSearchInput = document.getElementById('bookSearchInput');
        const bookList = document.getElementById('bookList');
        const booksTable = document.getElementById('booksTable');
        let books = [];

        // Fetch books data
        <?php
        $result = mysqli_query($link, "SELECT book_id, title, author, isbn FROM books");
        $books_array = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $books_array[] = [
                'book_id' => $row['book_id'],
                'title' => $row['title'],
                'author' => $row['author'],
                'isbn' => $row['isbn']
            ];
        }
        echo "books = " . json_encode($books_array) . ";";
        ?>

        bookSearchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            bookList.style.display = 'block';
            bookList.innerHTML = '';

            const filteredBooks = books.filter(book => 
                book.isbn.toLowerCase().includes(searchTerm) || 
                book.title.toLowerCase().includes(searchTerm)
            );

            filteredBooks.forEach(book => {
                const option = document.createElement('option');
                option.value = book.isbn;
                option.textContent = `${book.title} (ISBN: ${book.isbn})`;
                bookList.appendChild(option);
            });

            let tableHTML = '<tr><th>Book ID</th><th>Title</th><th>Author</th><th>ISBN</th></tr>';
            if (filteredBooks.length > 0) {
                filteredBooks.forEach(book => {
                    tableHTML += `<tr><td>${book.book_id}</td><td>${book.title}</td><td>${book.author}</td><td>${book.isbn}</td></tr>`;
                });
            } else {
                tableHTML += '<tr><td colspan="4">No books found</td></tr>';
            }
            booksTable.innerHTML = tableHTML;

            if (filteredBooks.length === 0 || searchTerm === '') {
                bookList.style.display = 'none';
                tableHTML = '<tr><th>Book ID</th><th>Title</th><th>Author</th><th>ISBN</th></tr>';
                if (books.length > 0) {
                    books.forEach(book => {
                        tableHTML += `<tr><td>${book.book_id}</td><td>${book.title}</td><td>${book.author}</td><td>${book.isbn}</td></tr>`;
                    });
                } else {
                    tableHTML += '<tr><td colspan="4">No books available</td></tr>';
                }
                booksTable.innerHTML = tableHTML;
            }
        });

        // Hide dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!bookSearchInput.contains(e.target) && !bookList.contains(e.target)) {
                bookList.style.display = 'none';
            }
        });
    </script>
</body>
</html>