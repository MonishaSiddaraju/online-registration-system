$(function () {

    $("#regform").on("submit", function (event) {

        let ok = true;

        function problem(id, message) {
            $("#" + id + "-error").text(message);
            $("#" + id).toggleClass("bad", message !== "");

            if (message !== "") {
                ok = false;
            }
        }

        const name = $("#name").val().trim();

        problem(
            "name",
            name.length >= 3 ? "" : "Enter your full name (at least 3 letters)."
        );

        const usn = $("#usn").val().trim().toUpperCase();

        problem(
            "usn",
            /^4MR\d{2}[A-Z]{2}\d{3}$/.test(usn) ? "" : "A USN looks like 4MR22CS001."
        );

        const email = $("#email").val().trim();

        problem(
            "email",
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? "" : "Enter a valid email address."
        );

        const phone = $("#phone").val().trim();

        problem(
            "phone",
            /^[6-9]\d{9}$/.test(phone) ? "" : "Enter a 10-digit mobile number."
        );

        problem(
            "branch",
            $("#branch").val() !== "" ? "" : "Choose your branch."
        );

        problem(
            "year",
            $("input[name='year']:checked").length === 1 ? "" : "Choose your year."
        );

        problem(
            "events",
            $("input[name='events[]']:checked").length > 0 ? "" : "Choose at least one event."
        );

        problem(
            "agree",
            $("#agree").is(":checked") ? "" : "Please accept the rules."
        );

        if (!ok) {
            event.preventDefault();
        }

    });

});