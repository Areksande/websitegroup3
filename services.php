<?php
    $message = "";
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $service = htmlspecialchars($_POST['service']);
        $notes = htmlspecialchars($_POST['notes']);

        $message = "Thank you, $name. We have received your request for '$service'. We will contact you at your '$email'";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" class="text/css" href="style.css">
    <title>SERVICES</title>
</head>
<body>
    <nav class="navbar">
        <a href="home.php" class="logo">GROUP 3.</a>
        <ul>
            <li><a href="home.php"><i class="fa fa-fw fa-home"></i>HOME</a></li>
            <li><a href="services.php"><i class="fa fa-fw fa-envelope"></i>SERVICES</a></li>
            <li><a href="profile.php"><i class="fa fa-fw fa-user"></i>PROFILE</a></li>
        </ul>
    </nav>

    <section class="hero2" id="services">
        <h1>Fill out the Form</h1>
        <p>Your success starts here. Build your dream with us today!</p>
        <?php if (!empty($message)): ?>
            <div class="success-message" 
            style="color: brown; font-weight: bold; margin: 10px 0;">
            <?php echo $message; ?></div>
        <?php endif; ?>
        
        <form action="services.php" method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email address">
            </div>

              <label for="service">Select Service:</label><br>
            <select name="service" id="service" required>
                <option value="Web Development">Web Development</option>
                <option value="App Development">App Development</option>
                <option value="SEO Optimization">SEO Optimization</option>
                <option value="Graphic Design">Graphic Design</option>
            </select><br><br>
            
            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" placeholder="Additional Message...."></textarea>
            </div>

            <button type="submit">Submit Request</button>
    </section>
    

    <footer>
        <p>© 2025 Copyright: Alexander A. Cabarles</p>
    </footer>
</body>
</html>