<?php
include "db.php";
session_start();

// if both id is accessible
if (!isset($_GET['sender_id']) || !isset($_GET['receiver_id'])) {
    die("Missing sender or receiver ID.");
}

$sender_id = intval($_GET['sender_id']);
$receiver_id = intval($_GET['receiver_id']);

// message sending
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $sender_id, $receiver_id, $message);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: chat.php?sender_id=$sender_id&receiver_id=$receiver_id");
    exit();
}

// fetching all messages between the two users
$stmt = $conn->prepare("
    SELECT m.*, u.name AS sender_name 
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE (sender_id = ? AND receiver_id = ?) 
       OR (sender_id = ? AND receiver_id = ?)
    ORDER BY m.sent_at ASC
");
$stmt->bind_param("iiii", $sender_id, $receiver_id, $receiver_id, $sender_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chat | Product Swap</title>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
  }

  body {
    height: 100vh;
    background: radial-gradient(circle at top left, #0f0f0f, #000);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: #fff;
    overflow: hidden;
  }

  body::before {
    content: "";
    position: absolute;
    width: 250%;
    height: 250%;
    background: conic-gradient(
      from 180deg,
      #ff8ae2,
      #8ea6ff,
      #91f5f5,
      #f7e38a,
      #ff8ae2
    );
    top: -75%;
    left: -75%;
    animation: rotateBg 25s linear infinite;
    opacity: 0.12;
    z-index: 0;
  }

  @keyframes rotateBg {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  h2 {
    position: relative;
    z-index: 2;
    font-size: 26px;
    margin-bottom: 20px;
    text-shadow: 0 3px 10px rgba(0,0,0,0.5);
  }

  .chat-container {
    position: relative;
    z-index: 1;
    width: 85%;
    max-width: 850px;
    height: 75vh;
    background: rgba(255, 255, 255, 0.07);
    border-radius: 20px;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 20px rgba(255,255,255,0.08);
    display: flex;
    flex-direction: column;
    padding: 25px;
    overflow: hidden;
  }

  .chat-box {
    flex: 1;
    overflow-y: auto;
    padding: 10px 15px;
    display: flex;
    flex-direction: column;
    scroll-behavior: smooth;
  }

  .message {
    margin: 8px 0;
    padding: 10px 14px;
    border-radius: 12px;
    max-width: 70%;
    word-wrap: break-word;
    background: rgba(255,255,255,0.08);
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
  }

  .sent {
    align-self: flex-end;
    background: rgba(255,255,255,0.15);
  }

  .received {
    align-self: flex-start;
    background: rgba(255,255,255,0.05);
  }

  .message strong {
    font-size: 13px;
    color: #91f5f5;
  }

  .message small {
    display: block;
    font-size: 11px;
    color: rgba(255,255,255,0.6);
    margin-top: 4px;
  }

  form {
    display: flex;
    margin-top: 10px;
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 12px;
  }

  input[type="text"] {
    flex: 1;
    padding: 10px 14px;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 15px;
    background: rgba(255,255,255,0.15);
    color: #fff;
    transition: 0.3s ease;
  }

  input[type="text"]:focus {
    background: rgba(255,255,255,0.25);
  }

  button {
    padding: 10px 20px;
    margin-left: 10px;
    border: none;
    border-radius: 10px;
    background: rgba(255,255,255,0.15);
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s ease;
  }

  button:hover {
    background: #fff;
    color: #111;
    transform: translateY(-2px);
  }

</style>
</head>
<body>

  <h2>Product Swap Chat</h2>

  <div class="chat-container">
    <div class="chat-box">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="message <?php echo ($row['sender_id'] == $sender_id) ? 'sent' : 'received'; ?>">
          <strong><?php echo htmlspecialchars($row['sender_name']); ?>:</strong><br>
          <?php echo htmlspecialchars($row['message']); ?>
          <small><?php echo $row['sent_at']; ?></small>
        </div>
      <?php endwhile; ?>
    </div>

    <form method="POST">
      <input type="text" name="message" placeholder="Type a message..." autocomplete="off" required>
      <button type="submit">Send</button>
    </form>
  </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
