<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
?>
<?php include 'header.inc'; ?>
<main>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h2>
    <p>You have successfully logged in using PHP sessions, includes, and hidden fields.</p>
</main>
<?php include 'footer.inc'; ?>
