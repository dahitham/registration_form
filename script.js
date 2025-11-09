$(document).ready(function() {
    $("#registrationForm").on("submit", function(e) {
        let emptyFields = false;
        $(this).find("input, select, textarea").each(function() {
            if ($(this).val() === "") {
                emptyFields = true;
            }
        });

        if (emptyFields) {
            alert("Please fill all fields before submitting.");
            e.preventDefault();
        } else {
            alert("Form submitted successfully!");
        }
    });
});
