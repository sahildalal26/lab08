<?php include 'header.inc'; ?>
<main>
    <h2>Login</h2>
    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;">Invalid username or password.</p>
    <?php endif; ?>
    <form method="POST" action="process.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="hidden" name="token" value="S103539251">
        <button type="submit">Login</button>
    </form>
</main>
<?php include 'footer.inc'; ?>
