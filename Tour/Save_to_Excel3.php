<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $file = 'submissions.csv';
    $isNew = !file_exists($file);
    $fp = fopen($file, 'a');
    if ($isNew) {
        fputcsv($fp, ['Couple Name','Contact Number','Email','Travel Date','Package','Special Requests']);
    }
    fputcsv($fp, [
        $_POST['coupleName'] ?? '',
        $_POST['contactNumber'] ?? '',
        $_POST['email'] ?? '',
        $_POST['travelDate'] ?? '',
        $_POST['package'] ?? '',
        $_POST['specialRequests'] ?? ''
    ]);
    fclose($fp);

    // force download of the CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="GangeshwareTourData.csv"');
    readfile($file);
    exit;
}
?>
