// script.js

$(document).ready(function () {

    // Show message when submitting
    $("#appForm").on("submit", function () {
        $("#formMessage").text("Submitting your application, please wait...");
    });

    // Extra check: course must be selected
    $("#submitBtn").on("click", function (event) {
        if ($("#course").val() === "") {
            event.preventDefault();
            $("#formMessage").text("Please select a course before submitting.");
            $("#course").focus();
        }
    });

});
