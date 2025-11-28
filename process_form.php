<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Παίρνουμε τα δεδομένα από τη φόρμα
    $first_name       = trim($_POST["first_name"] ?? "");
    $last_name        = trim($_POST["last_name"] ?? "");
    $email            = trim($_POST["email"] ?? "");
    $phone            = trim($_POST["phone"] ?? "");
    $destination      = trim($_POST["destination"] ?? "");
    $travelers        = (int)($_POST["travelers"] ?? 0);
    $departure_date   = $_POST["departure_date"] ?? "";
    $return_date      = $_POST["return_date"] ?? "";
    $budget_total     = (float)($_POST["budget"] ?? 0);
    $special_requests = trim($_POST["special_requests"] ?? "");

   
    // Αν ο χρήστης έδωσε συνολικό budget βρίσκουμε budget ανά άτομο
    $budget_per_person = 0;
    if ($travelers > 0 && $budget_total > 0) {
        $budget_per_person = $budget_total / $travelers;
    }

    // Basic server-side έλεγχος
    if (
        $first_name === "" || $last_name === "" || $email === "" ||
        $phone === "" || $destination === "" || $travelers <= 0 ||
        $departure_date === "" || $return_date === ""
    ) {
        die("Some required fields are missing. Please go back and check the form.");
    }

    // Σύνδεση στη βάση
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Προετοιμασμένο statement για ασφάλεια
    $stmt = $conn->prepare("
        INSERT INTO bookings
        (first_name, last_name, email, phone, destination, travelers,
         departure_date, return_date, budget_total, budget_per_person, special_requests)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "ssssisssdds",
        $first_name,
        $last_name,
        $email,
        $phone,
        $destination,
        $travelers,
        $departure_date,
        $return_date,
        $budget_total,
        $budget_per_person,
        $special_requests
    );

    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Επιτυχημένη εισαγωγή
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Booking Confirmed – TravelNow</title>
            <link rel="stylesheet" href="styles.css">
        </head>
        <body>
            <section class="resume-section">
                <h2>Thank you for your booking request!</h2>
                <div class="card">
                    <p>Dear <strong><?php echo htmlspecialchars($first_name . " " . $last_name); ?></strong>,</p>
                    <p>We have received your request for a trip to <strong><?php echo htmlspecialchars($destination); ?></strong>
                       for <strong><?php echo (int)$travelers; ?></strong> traveler(s).</p>

                    <?php if ($budget_total > 0 && $travelers > 0): ?>
                        <p>Your total budget: <strong><?php echo number_format($budget_total, 2); ?> €</strong></p>
                        <p>Estimated budget per person (calculated on the server): 
                           <strong><?php echo number_format($budget_per_person, 2); ?> €</strong></p>
                    <?php endif; ?>

                    <p>Our team will contact you soon at <strong><?php echo htmlspecialchars($email); ?></strong>
                       or by phone at <strong><?php echo htmlspecialchars($phone); ?></strong>.</p>

                    <p><a href="index.html">Back to Home</a></p>
                </div>
            </section>
        </body>
        </html>
        <?php
    } else {
        echo "An error occurred while saving your booking: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
