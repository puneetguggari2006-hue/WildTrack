
$(document).ready(function() {

    $("#appForm").submit(function(event) {

        let name = $("#name").val().trim();

        if (name.length < 3) {
            alert("Enter a valid name!");
            event.preventDefault();
        } else {
            alert("Your application is submitting!");
        }

    });

});
