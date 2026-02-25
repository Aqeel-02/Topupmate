<?php

$secretKey = '235ce4e05484072a27bec6b6385a701badf2e4441a15b2464e6827b4585d9853508a96bb56f7eca4f4ddc60c008b4fcae255e5ec3c526658aa93012b'; 
function logToFile($message) {
    $logFile = 'paymentpoint.txt';
    $currentDateTime = date('Y-m-d H:i:s'); 
    $logMessage = "[" . $currentDateTime . "] " . $message . "\n";
    
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}


$inputData = file_get_contents('php://input');

logToFile("Incoming Data: " . $inputData);

// Step 2: Get the signature from the headers
$signatureHeader = isset($_SERVER['HTTP_PAYMENTPOINT_SIGNATURE']) ? $_SERVER['HTTP_PAYMENTPOINT_SIGNATURE'] : null;

// Step 3: Check if the signature exists in the header
if (!$signatureHeader) {
    http_response_code(400);
    echo "Missing signature in the request.";
    logToFile("Error: Missing signature in the request.");
    exit; // Stop further processing
}

$calculatedSignature = hash_hmac('sha256', $inputData, $secretKey);

if (!hash_equals($calculatedSignature, $signatureHeader)) {
    http_response_code(400);
    echo "Invalid signature.";
    logToFile("Error: Invalid signature.");
    exit; 
}

$webhookData = json_decode($inputData, true);

logToFile("Decoded Data: " . json_encode($webhookData));

if ($webhookData === null) {
    http_response_code(400);
    echo "Invalid JSON data received.";
    logToFile("Error: Invalid JSON data received.");
    exit; // Stop further processing
}

$transactionId = $webhookData['transaction_id'] ?? null;
$amountPaid = $webhookData['amount_paid'] ?? null;
$settlementAmount = $webhookData['settlement_amount'] ?? null;
$status = $webhookData['transaction_status'] ?? null;
$email = $webhookData['customer']['email'] ?? null;

logToFile("Extracted Data - Transaction ID: $transactionId, Amount Paid: $amountPaid, Settlement Amount: $settlementAmount, Status: $status, Email: $email");

if (!$transactionId || !$amountPaid || !$settlementAmount || !$status || !$email) {
    http_response_code(400);
    echo "Missing required data.";
    logToFile("Error: Missing required data.");
    exit; 
}

// Database connection
$servername = "localhost";
$username = "vtutelec_vtu"; // Replace with your DB username
$password = "@Dontech82kiru2"; // Replace with your DB password
$dbname = "vtutelec_vtu"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the transaction already exists
$checkTransactionSql = "SELECT * FROM transactions WHERE transref = CONCAT('Paymentpoint_', ?) LIMIT 1";
$stmt = $conn->prepare($checkTransactionSql);
$stmt->bind_param("s", $transactionId);
$stmt->execute();
$checkResult = $stmt->get_result();

if ($checkResult->num_rows > 0) {
    // If transaction already exists, it's a duplicate
    http_response_code(200);
    echo "Duplicated transaction. No credit applied.";
    logToFile("Duplicated transaction: $transactionId");
    exit; 
}

// Get user by email
$sql = "SELECT * FROM subscribers WHERE sEmail = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch user data
    $user = $result->fetch_assoc();
    $currentBalance = $user['sWallet']; 
    $newBalance = $currentBalance + $settlementAmount;

    // Update wallet balance
    $updateSql = "UPDATE subscribers SET sWallet = ? WHERE sEmail = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ds", $newBalance, $email);

    if ($updateStmt->execute()) {
        // Record the transaction
        $transRef = "Paymentpoint_" . $transactionId;
        $serviceName = 'Wallet Topup';
        $serviceDesc = "Wallet funding of N{$amountPaid} via PaymentPoint transfer with service charges of " . ($amountPaid - $settlementAmount);
        $profit = 0; 
        $oldBalance = $currentBalance; 
        $transactionSql = "INSERT INTO transactions (sId, transref, servicename, servicedesc, amount, status, oldbal, newbal, profit)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $transactionStmt = $conn->prepare($transactionSql);
        $transactionStmt->bind_param("issssdddi", $user['sId'], $transRef, $serviceName, $serviceDesc, $settlementAmount, $status, $oldBalance, $newBalance, $profit);

        if ($transactionStmt->execute()) {
            echo "Transaction recorded successfully!";
            logToFile("Transaction recorded successfully for transaction ID: $transactionId");
        } else {
            echo "Error recording transaction: " . $conn->error;
            logToFile("Error recording transaction: " . $conn->error);
        }
    } else {
        echo "Error updating balance: " . $conn->error;
        logToFile("Error updating balance: " . $conn->error);
    }
} else {
    echo "User with email '$email' not found.";
    logToFile("Error: User with email '$email' not found.");
}

$conn->close();

http_response_code(200);
echo "Webhook processed successfully.";
logToFile("Webhook processed successfully.");

?>