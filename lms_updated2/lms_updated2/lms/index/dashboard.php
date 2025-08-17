<?php
session_start();
include "connection.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin.php");
    exit();
}

// Handle Add Book
if (isset($_POST["add_book"])) {
    $title = $_POST["title"];
    $author = $_POST["author"];
    $isbn = $_POST["isbn"];
    $stmt = mysqli_prepare($link, "INSERT INTO books (title, author, isbn) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $title, $author, $isbn);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert('Book added successfully');</script>";
}

// Handle Delete Book
if (isset($_POST["delete_book"])) {
    $isbn = $_POST["isbn"];
    $stmt = mysqli_prepare($link, "DELETE FROM books WHERE isbn = ?");
    mysqli_stmt_bind_param($stmt, "s", $isbn);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert('Book deleted successfully');</script>";
}

// Handle Issue Book
if (isset($_POST["issue_book"])) {
    $book_id = $_POST["book_id"];
    $student_id = $_POST["student_id"];
    $isbn = $_POST["isbn"];
    $issue_date = date("Y-m-d");
    $return_date = date("Y-m-d", strtotime($issue_date . " +30 days"));

    // Insert into issued_books with return_date
    $stmt = mysqli_prepare($link, "INSERT INTO issued_books (book_id, student_id, isbn, issue_date, return_date) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iisss", $book_id, $student_id, $isbn, $issue_date, $return_date);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Fetch student and book details for email
    $student_query = mysqli_prepare($link, "SELECT name, email FROM students WHERE student_id = ?");
    mysqli_stmt_bind_param($student_query, "i", $student_id);
    mysqli_stmt_execute($student_query);
    $student = mysqli_fetch_assoc(mysqli_stmt_get_result($student_query));
    mysqli_stmt_close($student_query);

    $book_query = mysqli_prepare($link, "SELECT title FROM books WHERE book_id = ?");
    mysqli_stmt_bind_param($book_query, "i", $book_id);
    mysqli_stmt_execute($book_query);
    $book = mysqli_fetch_assoc(mysqli_stmt_get_result($book_query));
    mysqli_stmt_close($book_query);

    // Escape special characters for command-line arguments
    $to_email = escapeshellarg($student['email']);
    $student_name = escapeshellarg($student['name']);
    $book_title = escapeshellarg($book['title']);
    $isbn = escapeshellarg($isbn);
    $issue_date = escapeshellarg($issue_date);
    $return_date = escapeshellarg($return_date);

    // Execute Python script
    $python_script = "C:\Users\Admin\Downloads\lms_updated\lms\index\send_email.py $to_email $student_name $book_title $isbn $issue_date $return_date";
    $output = shell_exec($python_script . " 2>&1");

    // Check Python script output
    if (strpos($output, "Email sent successfully") !== false) {
        echo "<script>alert('Book issued successfully and email sent to student');</script>";
    } else {
        echo "<script>alert('Book issued, but failed to send email: $output');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Library Management System</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f4f4f4; }
        h1 { text-align: center; color: #333; }
        .dashboard { max-width: 1200px; margin: 0 auto; }
        .section { background-color: #fff; padding: 20px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        input, select, button { padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        .logout { text-align: center; margin-top: 20px; }
        .search-container { position: relative; display: inline-block; margin-bottom: 10px; }
        .search-icon { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; }
        #bookList, #studentList, #issuedBookList { 
            display: none; 
            position: absolute; 
            background-color: white; 
            border: 1px solid #ddd; 
            width: 100%; 
            max-height: 200px; 
            overflow-y: auto; 
            z-index: 1000;
        }
        #bookList option, #studentList option, #issuedBookList option { 
            padding: 5px; 
            cursor: pointer; 
        }
        #bookList option:hover, #studentList option:hover, #issuedBookList option:hover { 
            background-color: #f0f0f0; 
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION["admin"]); ?>!</h1>

        <!-- Display Books -->
        <div class="section">
            <h2>Display Books</h2>
            <div class="search-container">
                <input type="text" id="bookSearchInput" placeholder="Search by ISBN or Title">
                <span class="search-icon">🔍</span>
                <select id="bookList" size="5"></select>
            </div>
            <table id="booksTable">
                <tr><th>Book ID</th><th>Title</th><th>Author</th><th>ISBN</th></tr>
                <?php
                $result = mysqli_query($link, "SELECT * FROM books");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><td>{$row['book_id']}</td><td>{$row['title']}</td><td>{$row['author']}</td><td>{$row['isbn']}</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Add Books -->
        <div class="section">
            <h2>Add Book</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Book Title" required>
                <input type="text" name="author" placeholder="Author" required>
                <input type="text" name="isbn" placeholder="ISBN" required>
                <button type="submit" name="add_book">Add Book</button>
            </form>
        </div>

        <!-- Delete Books -->
        <div class="section">
            <h2>Delete Book</h2>
            <form method="POST">
                <input type="text" name="isbn" placeholder="ISBN" required>
                <button type="submit" name="delete_book">Delete Book</button>
            </form>
        </div>

        <!-- Display Students -->
        <div class="section">
            <h2>Display Students</h2>
            <div class="search-container">
                <input type="text" id="studentSearchInput" placeholder="Search by Student ID, Name, or Email">
                <span class="search-icon">🔍</span>
                <select id="studentList" size="5"></select>
            </div>
            <table id="studentsTable">
                <tr><th>Student ID</th><th>Name</th><th>Email</th></tr>
                <?php
                $result = mysqli_query($link, "SELECT * FROM students");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><td>{$row['student_id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Issue Books -->
        <div class="section">
            <h2>Issue Book</h2>
            <form method="POST">
                <select name="book_id" id="book_select" onchange="updateISBN()" required>
                    <option value="">Select Book</option>
                    <?php
                    $result = mysqli_query($link, "SELECT book_id, title, isbn FROM books");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row['book_id']}' data-isbn='{$row['isbn']}'>{$row['title']} (ISBN: {$row['isbn']})</option>";
                    }
                    ?>
                </select>
                <input type="text" name="isbn" id="isbn_field" readonly required>
                <select name="student_id" required>
                    <option value="">Select Student</option>
                    <?php
                    $result = mysqli_query($link, "SELECT student_id, name FROM students");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row['student_id']}'>{$row['name']}</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="issue_book">Issue Book</button>
            </form>
        </div>

        <!-- Display Issued Books -->
        <div class="section">
            <h2>Issued Books</h2>
            <div class="search-container">
                <input type="text" id="issuedBookSearchInput" placeholder="Search by Issue ID, Title, ISBN, or Student Name">
                <span class="search-icon">🔍</span>
                <select id="issuedBookList" size="5"></select>
            </div>
            <table id="issuedBooksTable">
                <tr><th>Issue ID</th><th>Book Title</th><th>ISBN</th><th>Student Name</th><th>Issue Date</th><th>Return Date</th></tr>
                <?php
                $result = mysqli_query($link, "SELECT ib.issue_id, b.title, ib.isbn, s.name, ib.issue_date, ib.return_date 
                    FROM issued_books ib 
                    JOIN books b ON ib.book_id = b.book_id 
                    JOIN students s ON ib.student_id = s.student_id");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><td>{$row['issue_id']}</td><td>{$row['title']}</td><td>{$row['isbn']}</td><td>{$row['name']}</td><td>{$row['issue_date']}</td><td>{$row['return_date']}</td></tr>";
                }
                ?>
            </table>
        </div>

        <div class="logout">
            <a href="logout.php"><button>Logout</button></a>
        </div>
    </div>

    <script>
        function updateISBN() {
            var select = document.getElementById("book_select");
            var isbnField = document.getElementById("isbn_field");
            var selectedOption = select.options[select.selectedIndex];
            isbnField.value = selectedOption.getAttribute("data-isbn") || "";
        }

        // Search functionality for Books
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
            filteredBooks.forEach(book => {
                tableHTML += `<tr><td>${book.book_id}</td><td>${book.title}</td><td>${book.author}</td><td>${book.isbn}</td></tr>`;
            });
            booksTable.innerHTML = tableHTML;

            if (filteredBooks.length === 0 || searchTerm === '') {
                bookList.style.display = 'none';
                tableHTML = '<tr><th>Book ID</th><th>Title</th><th>Author</th><th>ISBN</th></tr>';
                books.forEach(book => {
                    tableHTML += `<tr><td>${book.book_id}</td><td>${book.title}</td><td>${book.author}</td><td>${book.isbn}</td></tr>`;
                });
                booksTable.innerHTML = tableHTML;
            }
        });

        // Search functionality for Students
        const studentSearchInput = document.getElementById('studentSearchInput');
        const studentList = document.getElementById('studentList');
        const studentsTable = document.getElementById('studentsTable');
        let students = [];

        // Fetch students data
        <?php
        $result = mysqli_query($link, "SELECT student_id, name, email FROM students");
        $students_array = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $students_array[] = [
                'student_id' => $row['student_id'],
                'name' => $row['name'],
                'email' => $row['email']
            ];
        }
        echo "students = " . json_encode($students_array) . ";";
        ?>

        studentSearchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            studentList.style.display = 'block';
            studentList.innerHTML = '';

            const filteredStudents = students.filter(student => 
                student.student_id.toString().includes(searchTerm) || 
                student.name.toLowerCase().includes(searchTerm) || 
                student.email.toLowerCase().includes(searchTerm)
            );

            filteredStudents.forEach(student => {
                const option = document.createElement('option');
                option.value = student.student_id;
                option.textContent = `${student.name} (ID: ${student.student_id})`;
                studentList.appendChild(option);
            });

            let tableHTML = '<tr><th>Student ID</th><th>Name</th><th>Email</th></tr>';
            filteredStudents.forEach(student => {
                tableHTML += `<tr><td>${student.student_id}</td><td>${student.name}</td><td>${student.email}</td></tr>`;
            });
            studentsTable.innerHTML = tableHTML;

            if (filteredStudents.length === 0 || searchTerm === '') {
                studentList.style.display = 'none';
                tableHTML = '<tr><th>Student ID</th><th>Name</th><th>Email</th></tr>';
                students.forEach(student => {
                    tableHTML += `<tr><td>${student.student_id}</td><td>${student.name}</td><td>${student.email}</td></tr>`;
                });
                studentsTable.innerHTML = tableHTML;
            }
        });

        // Search functionality for Issued Books
        const issuedBookSearchInput = document.getElementById('issuedBookSearchInput');
        const issuedBookList = document.getElementById('issuedBookList');
        const issuedBooksTable = document.getElementById('issuedBooksTable');
        let issuedBooks = [];

        // Fetch issued books data
        <?php
        $result = mysqli_query($link, "SELECT ib.issue_id, b.title, ib.isbn, s.name, ib.issue_date, ib.return_date 
            FROM issued_books ib 
            JOIN books b ON ib.book_id = b.book_id 
            JOIN students s ON ib.student_id = s.student_id");
        $issued_books_array = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $issued_books_array[] = [
                'issue_id' => $row['issue_id'],
                'title' => $row['title'],
                'isbn' => $row['isbn'],
                'name' => $row['name'],
                'issue_date' => $row['issue_date'],
                'return_date' => $row['return_date']
            ];
        }
        echo "issuedBooks = " . json_encode($issued_books_array) . ";";
        ?>

        issuedBookSearchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            issuedBookList.style.display = 'block';
            issuedBookList.innerHTML = '';

            const filteredIssuedBooks = issuedBooks.filter(book => 
                book.issue_id.toString().includes(searchTerm) || 
                book.title.toLowerCase().includes(searchTerm) || 
                book.isbn.toLowerCase().includes(searchTerm) || 
                book.name.toLowerCase().includes(searchTerm)
            );

            filteredIssuedBooks.forEach(book => {
                const option = document.createElement('option');
                option.value = book.issue_id;
                option.textContent = `${book.title} (ISBN: ${book.isbn}, Student: ${book.name})`;
                issuedBookList.appendChild(option);
            });

            let tableHTML = '<tr><th>Issue ID</th><th>Book Title</th><th>ISBN</th><th>Student Name</th><th>Issue Date</th><th>Return Date</th></tr>';
            filteredIssuedBooks.forEach(book => {
                tableHTML += `<tr><td>${book.issue_id}</td><td>${book.title}</td><td>${book.isbn}</td><td>${book.name}</td><td>${book.issue_date}</td><td>${book.return_date}</td></tr>`;
            });
            issuedBooksTable.innerHTML = tableHTML;

            if (filteredIssuedBooks.length === 0 || searchTerm === '') {
                issuedBookList.style.display = 'none';
                tableHTML = '<tr><th>Issue ID</th><th>Book Title</th><th>ISBN</th><th>Student Name</th><th>Issue Date</th><th>Return Date</th></tr>';
                issuedBooks.forEach(book => {
                    tableHTML += `<tr><td>${book.issue_id}</td><td>${book.title}</td><td>${book.isbn}</td><td>${book.name}</td><td>${book.issue_date}</td><td>${book.return_date}</td></tr>`;
                });
                issuedBooksTable.innerHTML = tableHTML;
            }
        });

        // Hide all dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!bookSearchInput.contains(e.target) && !bookList.contains(e.target)) {
                bookList.style.display = 'none';
            }
            if (!studentSearchInput.contains(e.target) && !studentList.contains(e.target)) {
                studentList.style.display = 'none';
            }
            if (!issuedBookSearchInput.contains(e.target) && !issuedBookList.contains(e.target)) {
                issuedBookList.style.display = 'none';
            }
        });
    </script>
</body>
</html>