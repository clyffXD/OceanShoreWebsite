<?php

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO reservations (email, name, check_in_date, check_out_date, number_of_guests, service_request, phone_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiss", $email, $name, $check_in_date, $check_out_date, $number_of_guests, $service_request, $phone_number);


    // Set parameters and execute
    $email = $_POST['email'];
    $name = $_POST['name'];
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];
    $number_of_guests = $_POST['number_of_guests'];
    $service_request = $_POST['service_request'];
    $phone_number = $_POST['phone_number'];


    if ($stmt->execute()) {
        echo "New reservation added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }


    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>

