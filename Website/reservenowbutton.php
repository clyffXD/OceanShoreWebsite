<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Default password for XAMPP MySQL
$dbname = "reservations_db"; // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted (if the 'book' button is pressed)
if (isset($_POST['book'])) {
    // Collect form data
    $name = $conn->real_escape_string($_POST['name']);
    $guests = $conn->real_escape_string($_POST['guests']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $checkin = $conn->real_escape_string($_POST['checkin']);
    $checkout = $conn->real_escape_string($_POST['checkout']);
    $stay_type = $conn->real_escape_string($_POST['stay_type']);
    $special_requests = $conn->real_escape_string($_POST['special_requests']);
    
    // Handle services array (if any checkboxes are selected)
    $services = isset($_POST['services']) ? implode(", ", $_POST['services']) : '';

    // Prepare and bind SQL statement
    $sql = "INSERT INTO reservations (name, guests, email, phone, checkin, checkout, stay_type, services, special_requests)
            VALUES ('$name', '$guests', '$email', '$phone', '$checkin', '$checkout', '$stay_type', '$services', '$special_requests')";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo "<p>Reservation successfully submitted!</p>";
        // Optionally, redirect to a thank you page or the same page
        // header("Location: thank_you_page.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css" type="text/css">
    <title>Reservation Page - Oceanshore Beach Resort</title>
    <style>
        /* Ocean-themed colors */
        body {
            background-color: #e0f7fa;
            /* Light blue background */
            color: #004d40;
            /* Dark teal text */
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #004d40;
            /* Dark teal header */
            color: white;
            padding: 10px 0;
            text-align: center;
            position: relative;
            /* For positioning leaves */
        }

        header ul {
            list-style-type: none;
            padding: 0;
            z-index: 999;
        }

        header ul li {
            display: inline;
            margin: 0 15px;
            z-index: 999;
        }

        header ul li a {
            color: white;
            text-decoration: none;
            z-index: 999;
        }

        header ul li a:hover {
            text-decoration: underline;
        }

        .nav-links {
            margin-top: 10px;
        }

        main {
            padding: 20px;
            text-align: center;
            justify-content: space-between;
        }

        main h1 {
            text-align: center;
            margin: 80px auto;
        }

        .reserve {
            background-color: #ffffff;
            /* White background for the reservation section */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            /* Limit the width of the form */
            margin: 20px auto;
            /* Center the form */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .reserve:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .reserve h1 {
            text-transform: uppercase;
            color: #00796b;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 15px;
            /* Space between form groups */
        }

        label {
            display: block;
            /* Make labels block elements */
            margin-bottom: 5px;
            /* Space between label and input */
            color: #004d40;
            /* Dark teal for labels */
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 6px;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="date"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            border-color: #00796b;
            outline: none;
        }

        input[type="checkbox"] {
            margin-right: 10px;
        }

        .form-group input[type="checkbox"]+label {
            margin-right: 20px;
            font-size: 16px;
        }

        .submit-button {
            background-color: #00796b;
            ;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-button:hover {
            background-color: #005c4f;
        }

        .price-display {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .go-back-button {
            background-color: #ccc;
            color: #004d40;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .go-back-button:hover {
            background-color: #999;
        }

        .service-option {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            align-items: center;
            width: 100%;
        }

        .service-label {
            font-size: 16px;
            color: #004d40;
        }

        .service-price {
            font-size: 14px;
            color: #00796b;
        }

        @media (max-width: 768px) {
            .reserve {
                padding: 20px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .submit-button {
                width: 100%;
                padding: 15px;
                font-size: 16px;
            }

            .go-back-button {
                width: 100%;
                padding: 15px;
                font-size: 16px;
            }
        }
    </style>
    <script>
        function updatePrice() {
            let totalPrice = 0;
            const overnight = document.getElementById('overnight').checked;

            // Get the selected service price
            const services = document.getElementsByName('services');
            for (let service of services) {
                if (service.checked) {
                    switch (service.value) {
                        case 'Standard Cottage':
                            totalPrice += 100;
                            break;
                        case 'dining':
                            totalPrice += 50;
                            break;
                        case 'tour':
                            totalPrice += 200;
                            break;
                        case 'water_sports':
                            totalPrice += 150;
                            break;
                    }
                }
            }

            // Add overnight stay cost if checked
            if (overnight) {
                totalPrice += 50; // Assuming overnight stay costs an additional $50
            }

            // Update the total price display
            document.getElementById('total-price').innerText = `$${totalPrice}`;
        }
    </script>

<body>
    <header class="navbar">
        <h1 class="businessname">Oceanshore Beach Resort</h1>
        <nav class="nav-links">
            <ul>
                <li><a href="home.html"><b>Home</b></a></li>
                <li><a href="services.html"><b>Services</b></a></li>
                <li><a href="aboutus.html"><b>About Us</b></a></li>
                <li><a href="gallery.html"><b>Gallery</b></a></li>
                <li><a href="FAQ.html"><b>FAQ</b></a></li>
                <li><a href="adminpage.html"><b>Log in</b></a></li>
            </ul>
        </nav>
        <div class="FirstSetOfLeaves">
            <div class="leaf" style="background-image: url('leaf.png');"></div>
            <div class="leaf" style="background-image: url('leaf1.png');"></div>
            <div class="leaf" style="background-image: url('leaf2.png');"></div>
            <div class="leaf" style="background-image: url('lea3.png');"></div>
            <div class="leaf" style="background-image: url('leaf4.png');"></div>
            <div class="leaf" style="background-image: url('leaf5.png');"></div>
            <div class="leaf" style="background-image: url('leaf6.png');"></div>
            <div class="leaf" style="background-image: url('leaf7.png');"></div>
            <div class="leaf" style="background-image: url('leaf8.png');"></div>
            <div class="leaf" style="background-image: url('leaf9.png');"></div>
            <div class="leaf" style="background-image: url('leaf10.png');"></div>
        </div>
    </header>

    <main>
        <div class="reserve">
            <h1>Reservation</h1>
            <p>Please fill out the form below to reserve your stay.</p>
            <br>
            <form action="reservenowbutton.php" method="POST" class="reservation-form">
                <!-- Full Name and Number of Guests -->
                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div style="width: 60%; padding-right: 15px;">
                        <label for="name" style="font-weight: bold; color: #004d40;">Full Name:</label>
                        <input type="text" id="name" name="name" required style="width: 100%; padding: 12px; border: 2px solid #00796b; border-radius: 8px; font-size: 16px; color: #004d40; background-color: #f5f5f5; transition: border-color 0.3s ease;">
                    </div>
                    <div style="width: 30%; padding-left: 15px;">
                        <label for="guests" style="font-weight: bold; color: #004d40;">Number of Guests:</label>
                        <input type="number" id="guests" name="guests" min="1" required style="width: 100%; padding: 12px; border: 2px solid #00796b; border-radius: 8px; font-size: 16px; color: #004d40; background-color: #f5f5f5; transition: border-color 0.3s ease;">
                    </div>
                </div>
        
                <!-- Email and Phone Number -->
                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div style="width: 45%; padding-right: 15px;">
                        <label for="email" style="font-weight: bold; color: #004d40;">Email:</label>
                        <input type="email" id="email" name="email" required style="width: 100%; padding: 12px; border: 2px solid #00796b; border-radius: 8px; font-size: 16px; color: #004d40; background-color: #f5f5f5; transition: border-color 0.3s ease;">
                    </div>
                    <div style="width: 45%; padding-left: 15px;">
                        <label for="phone" style="font-weight: bold; color: #004d40;">Phone Number:</label>
                        <input type="tel" id="phone" name="phone" required style="width: 100%; padding: 12px; border: 2px solid #00796b; border-radius: 8px; font-size: 16px; color: #004d40; background-color: #f5f5f5; transition: border-color 0.3s ease;">
                    </div>
                </div>
        
                <!-- Check-in and Check-out Dates -->
                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div style="width: 45%; padding-right: 15px;">
                        <label for="checkin" style="font-weight: bold; color: #004d40;">Check-in Date:</label>
                        <input type="date" id="checkin" name="checkin" required style="width: 100%; padding: 12px; border: 2px solid #00796b; border-radius: 8px; font-size: 16px; color: #004d40; background-color: #f5f5f5; transition: border-color 0.3s ease;">
                    </div>
                    <div style="width: 45%; padding-left: 15px;">
                        <label for="checkout" style="font-weight: bold; color: #004d40;">Check-out Date:</label>
                        <input type="date" id="checkout" name="checkout" required style="width: 100%; padding: 12px; border: 2px solid #00796b; border-radius: 8px; font-size: 16px; color: #004d40; background-color: #f5f5f5; transition: border-color 0.3s ease;">
                    </div>
                </div>
        
                <!-- Stay Type -->
                <div class="form-group" style="margin-bottom: 30px;">
                    <label style="font-weight: bold; color: #004d40;">Type of Stay:</label>
                    <div style="display: flex; justify-content: center; align-items: center; gap: 30px; margin-top: 10px;">
                        <input type="radio" id="daytime" name="stay_type" value="daytime" required style="transform: scale(1.2);">
                        <label for="daytime" style="font-size: 16px; color: #004d40; cursor: pointer;">Daytime</label>
                        <input type="radio" id="overnight" name="stay_type" value="overnight" required style="transform: scale(1.2);">
                        <label for="overnight" style="font-size: 16px; color: #004d40; cursor: pointer;">Overnight</label>
                    </div>
                </div>
        
                <!-- Services Selection -->
                <div class="form-group" style="margin-bottom: 30px;">
                    <label for="services" style="font-weight: bold; color: #004d40;">Select Services:</label>
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 20px; margin-top: 10px;">
                        <!-- Service 1 -->
                        <div style="display: flex; justify-content: space-between; align-items: center; width: 90%; max-width: 500px; margin-bottom: 15px; padding: 10px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                            <div style="display: flex; align-items: center;">
                                <input type="checkbox" id="Standard_Cottage" name="services[]" value="Standard Cottage" style="margin-right: 15px; transform: scale(1.2);">
                                <label for="Standard_Cottage" style="font-size: 16px; color: #004d40;">Standard Cottage</label>
                            </div>
                            <div style="display: flex; justify-content: space-between; width: 120px; font-size: 14px; color: #00796b;">
                                <div>5000 (Day)</div>
                                <div>8000 (Night)</div>
                            </div>
                        </div>
                        <!-- Service 2 -->
                        <div style="display: flex; justify-content: space-between; align-items: center; width: 90%; max-width: 500px; margin-bottom: 15px; padding: 10px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                            <div style="display: flex; align-items: center;">
                                <input type="checkbox" id="Cottage_Room" name="services[]" value="Cottage With Room" style="margin-right: 15px; transform: scale(1.2);">
                                <label for="Cottage_Room" style="font-size: 16px; color: #004d40;">Cottage With Room</label>
                            </div>
                            <div style="display: flex; justify-content: space-between; width: 120px; font-size: 14px; color: #00796b;">
                                <div>5000 (Day)</div>
                                <div>8000 (Night)</div>
                            </div>
                        </div>
                        <!-- Service 3 -->
                        <div style="display: flex; justify-content: space-between; align-items: center; width: 90%; max-width: 500px; margin-bottom: 15px; padding: 10px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                            <div style="display: flex; align-items: center;">
                                <input type="checkbox" id="Cottage_Kubo" name="services[]" value="Cottage Kubo" style="margin-right: 15px; transform: scale(1.2);">
                                <label for="Cottage_Kubo" style="font-size: 16px; color: #004d40;">Cottage Kubo</label>
                            </div>
                            <div style="display: flex; justify-content: space-between; width: 120px; font-size: 14px; color: #00796b;">
                                <div>5000 (Day)</div>
                                <div>8000 (Night)</div>
                            </div>
                        </div>
                        <!-- Service 4 -->
                        <div style="display: flex; justify-content: space-between; align-items: center; width: 90%; max-width: 500px; margin-bottom: 15px; padding: 10px; background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                            <div style="display: flex; align-items: center;">
                                <input type="checkbox" id="Air_Conditioned_Room" name="services[]" value="Air-conditioned Room" style="margin-right: 15px; transform: scale(1.2);">
                                <label for="Air_Conditioned_Room" style="font-size: 16px; color: #004d40;">Air-conditioned Room</label>
                            </div>
                            <div style="display: flex; justify-content: space-between; width: 120px; font-size: 14px; color: #00796b;">
                                <div>5000 (Day)</div>
                                <div>8000 (Night)</div>
                            </div>
                        </div>
                    </div>
                </div>
        
                <!-- Special Requests -->
                <div class="form-group" style="margin-bottom: 30px;">
                    <label for="special_requests" style="font-weight: bold; color: #004d40;">Special Requests (optional):</label>
                    <textarea id="special_requests" name="special_requests" rows="4" style="width: 100%; padding: 12px; border: 2px solid #00796b; border-radius: 8px; font-size: 16px; color: #004d40; background-color: #f5f5f5; transition: border-color 0.3s ease;"></textarea>
                </div>
        
                <!-- Submit Button -->
                <div style="text-align: center;">
                    <button type="submit" name="book" style="padding: 12px 30px; background-color: #00796b; color: white; font-size: 18px; border: none; border-radius: 8px; cursor: pointer; transition: background-color 0.3s ease;">
                        Reserve Now
                    </button>
                </div>
            </form>
        </div>
        
    </main>
</body>

</html>