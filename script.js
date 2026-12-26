
$(document).ready(function() {

    $("#myForm").submit(function(e) {

        let name = $("#name").val().trim();
        let dob = $("#dob").val();
        let phone = $("#phone").val().trim();
        let pin = $("#pincode").val().trim();

        let age = 0;

        if (dob) {
            let birth = new Date(dob);
            let today = new Date();

            age = today.getFullYear() - birth.getFullYear();

            if (today.getMonth() < birth.getMonth() ||
                (today.getMonth() == birth.getMonth() &&
                today.getDate() < birth.getDate())) {
                age--;
            }
        }

        if (name == "" || dob == "" ||
            phone == "" || pin == "") {
            e.preventDefault();
            $("#error").text("Please fill all required fields.");
        }

        else if (age < 60) {
            e.preventDefault();
            $("#error").text("Age must be 60 years or above.");
        }

        else if (!/^[0-9]{10}$/.test(phone)) {
            e.preventDefault();
            $("#error").text("Enter a valid 10 digit mobile number.");
        }

        else if (!/^[0-9]{6}$/.test(pin)) {
            e.preventDefault();
            $("#error").text("Enter a valid 6 digit PIN code.");
        }

        else {
            $("#error").text("");
        }

    });

});
