// #################### User Registration ####################
$('.userRegistrationForm').submit(function (e) {
    e.preventDefault();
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


// #################### User Login ####################
$('.userLoginForm').submit(function (e) {
    e.preventDefault();
    Swal.fire({
        title: "Submitting...",
        text: "Please wait while your form is being submitted.",
        icon: "info",
        timer: 2000,
        showConfirmButton: false
    });
    $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (response) {
            Swal.fire({
                title: "Success!",
                text: response.message,
                icon: "success",
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                $('.userLoginForm')[0].reset();
                location.reload();
            });
        },
        error: function (xhr) {
            let res = xhr.responseJSON || {};
            let restricted = xhr.status === 403 || xhr.status === 404;
            Swal.fire({
                title: res.title || "Error!",
                text: res.message || "An unexpected error occurred.",
                icon: restricted ? "warning" : "error",
                confirmButtonText: "OK",
                confirmButtonColor: "#8b0a0a",
                allowOutsideClick: false
            });
        }
    });
});


// #################### User Logout ####################
$('.userLogout').submit(function (e) {
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (response) {
            Swal.fire({
                title: "Success!",
                text: response.message,
                icon: "success",
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        },
        error: function (xhr) {
            Swal.fire({
                title: "Error!",
                text: xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : "An unexpected error occurred.",
                icon: "error",
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        }
    });
});
