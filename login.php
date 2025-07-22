<?php
session_start();
if(isset($_COOKIE['remember_tokens'])){
    header('location: index.php');
}
?>
<link rel="stylesheet" href="css/login.css">

<div class="login">
    <form class="ln-form" id="ll">
        <h2>Welcome back!</h2>
        <p>we're so excited to see you again!</p>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required><br>
        <label for="password">Password</label>
        <input type="text" name="password" id="password" required> <br>
        <button  id="submit">Log In</button>
        <a href="register.php">Create a new account</a>
    </form>
</div>
<script src="login.js"></script>