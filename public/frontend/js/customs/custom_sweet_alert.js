// #################### User Registration ####################
$('.userRegistrationForm').submit(function (e) {
    e.preventDefault();
    Swal.fire({
        title: "Submitting...",
        text: "Please wait while your form is being submitted.",
        icon: "info",
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (response) {
                Swal.fire({
                    title: "Success!",
                    text: response.message, // Dynamic message from server
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    // Reset the form before reloading the page
                    $('.userRegistrationForm')[0].reset();
                    location.reload();
                });
            },
            error: function (xhr) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : "An unexpected error occurred."; // Fallback message
                Swal.fire({
                    title: "Error!",
                    text: errorMessage, // Dynamic message from server
                    icon: "error",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            }
        });
    });
});


// #################### User Login ####################
$('.userLoginForm').submit(function (e) {
    e.preventDefault();
    Swal.fire({
        title: "Submitting...",
        text: "Please wait while your form is being submitted.",
        icon: "info",
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (response) {
                Swal.fire({
                    title: "Success!",
                    text: response.message, // Dynamic message from server
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    // Reset the form before reloading the page
                    $('.userLoginForm')[0].reset();
                    location.reload();
                });
            },
            error: function (xhr) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : "An unexpected error occurred."; // Fallback message
                Swal.fire({
                    title: "Error!",
                    text: errorMessage, // Dynamic message from server
                    icon: "error",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            }
        });
    });
});


// #################### User Logout ####################
$('.userLogout').submit(function (e) {
    e.preventDefault();
    Swal.fire({
        title: "Submitting...",
        text: "Please wait while your form is being submitted.",
        icon: "info",
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (response) {
                Swal.fire({
                    title: "Success!",
                    text: response.message, // Dynamic message from server
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    // Reset the form before reloading the page
                    $('.userLogout')[0].reset();
                    location.reload();
                });
            },
            error: function (xhr) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : "An unexpected error occurred."; // Fallback message
                Swal.fire({
                    title: "Error!",
                    text: errorMessage, // Dynamic message from server
                    icon: "error",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            }
        });
    });
});