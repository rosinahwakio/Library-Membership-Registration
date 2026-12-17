<?php

//connect to the database
require_once "db.php";

//check that the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Please submt the registration form first. ");
}

//collect and clean the submitted information
$full_name = trim($_POST["full_name"] ?? "");
$email = trim ($_POST["email"] ?? "");
$phone = trim ($_POST["phone"] ?? "");
$date_of_birth = trim ($_POST["date_of_birth"] ?? "");
$membership_type = trim ($_POST["membership_type"] ?? "");
$address = trim ($_POST["address"] ?? "");

//an array to store validation errors
$errors = [];

//validate full name
if (strlen($full_name) < 2 || !preg_match("/^[\p{L}\s'-]+$/u", $full_name)) {
    $errors[] = "Enter a valid full name.";
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){$errors[] = "Enter a valid email address";
}

if(!preg_match("/^[0-9+\s()-]{7,20}$/", $phone)) { $errors[] = "Enter a valid phone number.";
}

$date = DateTime::createFromFormat("!Y-m-d", $date_of_birth);
if (!$date || $date->format("Y-m-d") !== $date_of_birth || $date_of_birth > date("Y-m-d")) {
    $errors[] = "Enter a valid date of birth.";
}

if(!in_array($membership_type, ["Student", "Staff", "Community"], true)) { $errors[] = "Select a valid membership type." ;
}

if(strlen($address) <3 || strlen($address) >200) { $errors[] = "Address must contain 3 to 200 characters.";
}

//display any found errors
if(!empty($errors)) {
    echo "<h2>RegistrationUnsuccessful </h2><ul>";

    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo '</ul><a> href="index.php">Go back</a>';
    exit;
}

// Save information in the database
$sql = "INSERT INTO library_members
(full_name, email, phone, date_of_birth, membership_type, address)
VALUES (?, ?, ?, ?, ?, ?)";

try {
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ssssss", $full_name, $email, $phone, $date_of_birth, $membership_type, $address);

    $stmt->execute();
    $membership_id = $conn->insert_id;

$display_id = "LIB-" . str_pad((string)$membership_id, 4, "0", STR_PAD_LEFT);

echo '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="response.css">
</head>
<body>
    <div class="response-container">

        <h2>Registration Successful!</h2>

        <p>Welcome to our library, ' . htmlspecialchars($full_name) . '.</p>

        <div class="membership-number">
            <h3>Your Membership ID</h3>
            <p>' . htmlspecialchars($display_id) . '</p>
        </div>

        <h3>Registration Summary</h3>

        <div class="summary-details">
            <p><strong>Full Name:</strong> ' . htmlspecialchars($full_name) . '</p>

            <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>

            <p><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>

            <p><strong>Date of Birth:</strong> ' . htmlspecialchars($date_of_birth) . '</p>

            <p><strong>Membership Type:</strong> ' . htmlspecialchars($membership_type) . '</p>

            <p><strong>Address:</strong> ' . htmlspecialchars($address) . '</p>
        </div>

        <p>Your membership details have been saved successfully.</p>

        <a href="index.php">Register Another Member</a>

    </div>
</body>
</html>';

    $stmt->close();

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        echo "This email address is already registered.";
    } else {
        echo "Registration failed. Please try again.";
    }
}

$conn->close();

?>
