<link rel="stylesheet" href="css/register.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
<body>

<div class="register">
    <form class="r-form">
        <h2 id="form-h2">Create an Account</h2>
        <p id="form-p2">we're so excited to have you here!</p>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="username">Username</label>
        <input type="text" name="username" id="username" required>

        <label for="name">Display Name</label>
        <input type="text" name="name" id="displayname">

        <label for="password">Password</label>
        <span class="pass-container">
            <input type="password" name="password" id="password" required>
            <i class="bi bi-eye-slash" id="togglePass"></i>
        </span>

        <button type="submit" id="submit" >Register</button>
        <a href="login.php" >Log into your account</a>

    </form>
    <script src="script/register.js"></script>
</div>

</body>
