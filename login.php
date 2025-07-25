<?php
session_start();
if(isset($_COOKIE['remember_tokens'])){
    header('location: index.php');
}
?>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">

<div class="login">
    <form class="ln-form" id="ll">
        <h2>Welcome back!</h2>
        <p>we're so excited to see you again!</p>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>
        <label for="password">Password</label>
        <span class="pass-container">
            <input type="password" name="password" id="password" required>
            <i class="bi bi-eye-slash" id="togglePass"></i>
        </span>
        <button  id="submit">Log In</button>
        <a href="register.php">Create a new account</a>
    </form>
</div>
<script src="login.js"></script>
