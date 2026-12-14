<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
</head>
<body>
    <h1>Rohirrim Tour Booking Confirmation</h1>
    
    <?php
        
        if (isset($_POST['firstname'])) {
            
            $firstname = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            
            
            echo "<p>Thank you for your booking, <strong>$firstname $lastname</strong>!</p>";
            
            
        } else {
            echo "<p>No form data received. Please go back to <a href='register.html'>Register</a>.</p>";
        }
    ?>
</body>
</html>