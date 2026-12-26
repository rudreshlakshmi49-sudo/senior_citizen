
<!DOCTYPE html>
<html>
<head>
    <title>Senior Citizen Assistance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Senior Citizen Assistance Portal</h1>
    <p>We Care for Your Well-being</p>
</header>

<div class="container">

    <h2>Assistance Request Form</h2>
    <p>Please fill in your details below.</p>

    <form action="submit.php" method="POST" id="myForm">

        <label>Full Name:</label>
        <input type="text" name="name" id="name"
        placeholder="Enter full name" required>

        <label>Date of Birth:</label>
        <input type="date" name="dob" id="dob" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Mobile Number:</label>
        <input type="text" name="phone" id="phone"
        placeholder="Enter 10 digit mobile number" required>

        <label>Email:</label>
        <input type="email" name="email"
        placeholder="Enter email address">

        <label>Address:</label>
        <textarea name="address" required
        placeholder="Enter your address"></textarea>

        <label>City:</label>
        <input type="text" name="city" required
        placeholder="Enter city">

        <label>PIN Code:</label>
        <input type="text" name="pincode" id="pincode"
        placeholder="Enter 6 digit PIN code" required>

        <label>Type of Assistance Required:</label>
        <select name="assistance" required>
            <option value="">Select Assistance</option>
            <option>Medical Assistance</option>
            <option>Food Assistance</option>
            <option>Financial Assistance</option>
            <option>Transportation</option>
            <option>Daily Care Support</option>
            <option>Other</option>
        </select>

        <label>Urgency Level:</label>
        <select name="urgency" required>
            <option value="">Select Urgency</option>
            <option>Normal</option>
            <option>Urgent</option>
            <option>Emergency</option>
        </select>

        <label>Additional Details:</label>
        <textarea name="details"
        placeholder="Describe your requirements"></textarea>

        <label>Preferred Contact Method:</label>
        <select name="contact" required>
            <option value="">Select Method</option>
            <option>Phone</option>
            <option>Email</option>
        </select>

        <button type="submit">Submit Request</button>

        <button type="reset" class="reset">Clear Form</button>

        <p id="error"></p>

    </form>

</div>

<footer>
    <p>© 2026 Senior Citizen Assistance Portal</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
