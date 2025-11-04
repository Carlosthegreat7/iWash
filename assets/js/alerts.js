function showSweetAlert(title, text, icon, redirectUrl = "") {
    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        timer: 5000,
        timerProgressBar: true,
        showConfirmButton: true,
        willClose: () => {
            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        }
    });
}

function confirmDeletion(table, delete_column, delete_ID, URL) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel"
    }).then((result) => {
        if (result.isConfirmed) {
            delete_Record(table, delete_column, delete_ID, URL);
        }
    });
}

function archiveRecord(table, delete_column, delete_ID, URL) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel"
    }).then((result) => {
        if (result.isConfirmed) {
            archive_Record(table, delete_column, delete_ID, URL);
        }
    });
}

function archive_Record(table, delete_column, delete_ID, URL) {
    console.log("Deleting record with data:", {
        action: "delete_Record",
        table: table,
        delete_column: delete_column,
        delete_ID: delete_ID
    });

    $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: { 
            action: "archive_Record", 
            table: table,
            delete_column: delete_column,
            delete_ID: delete_ID
        },
        dataType: 'json',
        success: function(response) {
            console.log("Delete request response:", response);
            if (response.success) {
                showSweetAlert("Success", response.message, "success", URL);
            } else {
                showSweetAlert("Error", response.message, "error");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", xhr.responseText);
            showSweetAlert("Error", "An error occurred while trying to delete the record. Please try again.", "error");
        }
    });
}
function delete_Record(table, delete_column, delete_ID, URL) {
    console.log("Deleting record with data:", {
        action: "delete_Record",
        table: table,
        delete_column: delete_column,
        delete_ID: delete_ID
    });

    $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: { 
            action: "delete_Record", 
            table: table,
            delete_column: delete_column,
            delete_ID: delete_ID
        },
        dataType: 'json',
        success: function(response) {
            console.log("Delete request response:", response);
            if (response.success) {
                showSweetAlert("Success", response.message, "success", URL);
            } else {
                showSweetAlert("Error", response.message, "error");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", xhr.responseText);
            showSweetAlert("Error", "An error occurred while trying to delete the record. Please try again.", "error");
        }
    });
}
