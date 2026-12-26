
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $pincode = trim($_POST["pincode"] ?? "");
    $assistance = $_POST["assistance"] ?? "";
    $urgency = $_POST["urgency"] ?? "";
    $details = trim($_POST["details"] ?? "");
    $contact = $_POST["contact"] ?? "";

    $errors = [];

    if ($name == "" || $dob == "" || $gender == "" ||
        $phone == "" || $address == "" || $city == "" ||
        $pincode == "" || $assistance == "" ||
        $urgency == "" || $contact == "") {
        $errors[] = "Please fill all required fields.";
    }

    if ($dob != "") {
        $birth = DateTime::createFromFormat('!Y-m-d', $dob);
        $today = new DateTime();

        if (!$birth || $birth->format('Y-m-d') != $dob ||
            $birth > $today) {
            $errors[] = "Enter a valid date of birth.";
        } else {
            $age = $birth->diff($today)->y;

            if ($age < 60) {
                $errors[] = "Age must be 60 years or above.";
            }
        }
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Invalid mobile number.";
    }

    if (!preg_match("/^[0-9]{6}$/", $pincode)) {
        $errors[] = "Invalid PIN code.";
    }

    if ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (!in_array($gender, ["Male", "Female", "Other"]) ||
        !in_array($assistance, [
            "Medical Assistance", "Food Assistance",
            "Financial Assistance", "Transportation",
            "Daily Care Support", "Other"
        ]) ||
        !in_array($urgency, ["Normal", "Urgent", "Emergency"]) ||
        !in_array($contact, ["Phone", "Email"])) {
        $errors[] = "Invalid selection.";
    }

    function show($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    if (!empty($errors)) {
        echo "<link rel='stylesheet' href='style.css'>";
        echo "<div class='container'>";
        echo "<h2>Please Correct the Following Errors</h2>";

        foreach ($errors as $error) {
            echo "<p style='color:red'>" . show($error) . "</p>";
        }

        echo "<a href='index.php'>Go Back to Form</a>";
        echo "</div>";
        exit;
    }

    $age = $birth->diff($today)->y;

} else {
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Senior Citizen Assistance Portal</h1>
    <p>Request Details</p>
</header>

<div class="container">

    <h2 style="color:green;">
        Request Submitted Successfully!
    </h2>

    <p>Thank you for submitting your assistance request.
    Your details are displayed below.</p>

    <table>
        <tr>
            <th>Field</th>
            <th>Submitted Details</th>
        </tr>

        <tr>
            <td>Full Name</td>
            <td><?php echo show($name); ?></td>
        </tr>

        <tr>
            <td>Date of Birth</td>
            <td><?php echo show($dob); ?></td>
        </tr>

        <tr>
            <td>Age</td>
            <td><?php echo $age; ?> Years</td>
        </tr>

        <tr>
            <td>Gender</td>
            <td><?php echo show($gender); ?></td>
        </tr>

        <tr>
            <td>Mobile Number</td>
            <td><?php echo show($phone); ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo show($email); ?></td>
        </tr>

        <tr>
            <td>Address</td>
            <td><?php echo show($address); ?></td>
        </tr>

        <tr>
            <td>City</td>
            <td><?php echo show($city); ?></td>
        </tr>

        <tr>
            <td>PIN Code</td>
            <td><?php echo show($pincode); ?></td>
        </tr>

        <tr>
            <td>Assistance Required</td>
            <td><?php echo show($assistance); ?></td>
        </tr>

        <tr>
            <td>Urgency Level</td>
            <td><?php echo show($urgency); ?></td>
        </tr>

        <tr>
            <td>Additional Details</td>
            <td><?php echo show($details); ?></td>
        </tr>

        <tr>
            <td>Preferred Contact</td>
            <td><?php echo show($contact); ?></td>
        </tr>
    </table>

    <br>
    <a href="index.php">Back to Home</a>

</div>

<footer>
    <p>© 2026 Senior Citizen Assistance Portal</p>
</footer>

</body>
</html>
