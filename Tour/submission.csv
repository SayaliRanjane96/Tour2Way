<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $coupleName = $_POST['coupleName'];
    $contactNumber = $_POST['contactNumber'];
    $email = $_POST['email'];
    $travelDate = $_POST['travelDate'];
    $package = $_POST['package'];
    $specialRequests = $_POST['specialRequests'];

    // File name
    $file = "submissions.csv";

    // Check if file exists
    $isNewFile = !file_exists($file);

    // Open file for appending
    $fp = fopen($file, 'a');

    // Add header if file is new
    if ($isNewFile) {
        fputcsv($fp, ['Couple Name', 'Contact Number', 'Email', 'Travel Date', 'Package', 'Special Requests']);
    }

    // Add form data
    fputcsv($fp, [$coupleName, $contactNumber, $email, $travelDate, $package, $specialRequests]);
    fclose($fp);

    // Force download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="GangeshwareTourData.csv"');
    readfile($file);
    exit();
} else {
    echo "Invalid request!";
}
?>
