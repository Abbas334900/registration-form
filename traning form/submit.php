<?php
// 1. Database Connection Configuration
// These are the default settings for XAMPP
$servername = "localhost";
$username = "root";      
$password = "";          
$dbname = "school_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Check if the form was actually submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Get Basic Information ---
    // The keys inside $_POST['...'] must match the name="..." in your HTML
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $qualification = $_POST['qualification'];

    // --- Handle Conditional Logic (Matric/Inter vs Others) ---
    // If the user selected Bachelor/Master, we force these values to be NULL
    // This keeps your database clean.
    if ($qualification == 'Bachelor' || $qualification == 'Master') {
        $obtainedMarks = NULL;
        $totalMarks = NULL;
        $percentage = NULL;
        $rollNumber = NULL;
        $passingYear = NULL;
    } else {
        // If Matric/Inter, grab the data. Use NULL if the field is somehow empty.
        $obtainedMarks = !empty($_POST['obtainedMarks']) ? $_POST['obtainedMarks'] : NULL;
        $totalMarks = !empty($_POST['totalMarks']) ? $_POST['totalMarks'] : NULL;
        $percentage = !empty($_POST['percentage']) ? $_POST['percentage'] : NULL;
        $rollNumber = !empty($_POST['rollNumber']) ? $_POST['rollNumber'] : NULL;
        $passingYear = !empty($_POST['passingYear']) ? $_POST['passingYear'] : NULL;
    }

    // 3. Prepare SQL Statement (Secure against SQL Injection)
    $sql = "INSERT INTO students (name, email, contact, age, gender, qualification, obtained_marks, total_marks, percentage, roll_number, passing_year) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);

    // 4. Bind Parameters
    // "sssisssidsi" tells PHP what type of data each ? is:
    // s = string (text), i = integer (number), d = decimal
    $stmt->bind_param("sssisssidsi", 
        $name, 
        $email, 
        $contact, 
        $age, 
        $gender, 
        $qualification, 
        $obtainedMarks, 
        $totalMarks, 
        $percentage, 
        $rollNumber, 
        $passingYear
    );

    // 5. Execute and Show Result
    if ($stmt->execute()) {
        // Success Message
        echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
        echo "<h2 style='color: green;'>✅ Registration Successful!</h2>";
        echo "<p>Student <strong>" . htmlspecialchars($name) . "</strong> has been saved to the database.</p>";
        echo "<br><a href='registration.html' style='text-decoration: none; background: #007bff; color: white; padding: 10px 20px; border-radius: 5px;'>Register Another Student</a>";
        echo "</div>";
    } else {
        // Error Message
        echo "<h2 style='color: red;'>Error:</h2> " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>