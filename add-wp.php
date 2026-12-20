<?php
// Load WordPress
require_once('wp-load.php');

$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_user($_POST['username']);
    $password = $_POST['password'];
    $email = sanitize_email($_POST['email']);

    if ($username && $password && $email) {
        if (!username_exists($username) && !email_exists($email)) {
            $user_id = wp_create_user($username, $password, $email);
            if (!is_wp_error($user_id)) {
                $user = new WP_User($user_id);
                $user->set_role('administrator');
                $message = "✅ User admin berhasil dibuat!<br>Username: <b>$username</b><br>Password: <b>$password</b>";
                $message_type = "success";
            } else {
                $message = "❌ Error: " . $user_id->get_error_message();
                $message_type = "error";
            }
        } else {
            $message = "❌ Username atau email sudah digunakan!";
            $message_type = "error";
        }
    } else {
        $message = "❌ Silakan isi semua field!";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Buat User Admin WordPress</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f4f4; padding: 50px; }
.card { max-width: 500px; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); background: #fff;}
.message { padding: 10px; border-radius: 5px; margin-bottom: 15px; }
.message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>
</head>
<body>

<div class="card">
    <h2 class="text-center mb-4">Buat User Admin WordPress</h2>

    <?php if($message) echo "<div class='message $message_type'>$message</div>"; ?>

    <form method="post">
        <div class="mb-3">
            <label>Username:</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password:</label>
            <input type="text" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Buat User Admin</button>
    </form>
</div>

</body>
</html>
