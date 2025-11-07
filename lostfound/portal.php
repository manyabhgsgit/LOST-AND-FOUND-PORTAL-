<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
include __DIR__ . '/includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
	if (!csrf_validate($_POST['csrf'] ?? '')) {
		$errors[] = 'Invalid session token. Please refresh and try again.';
	} else {
		$email = trim($_POST['email'] ?? '');
		$password = trim($_POST['password'] ?? '');
		if (!auth_login($email, $password)) {
			$errors[] = 'Incorrect email or password.';
		}
	}
}
if (isset($_GET['logout'])) {
	auth_logout();
	header('Location: portal.php');
	exit;
}
?>
<main class="container">
	<h1>Login Portal</h1>
	<?php if (!auth_is_authenticated()): ?>
		<form method="post" class="card card-pad">
			<input type="hidden" name="action" value="login" />
			<input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>" />
			<?php if ($errors): ?><div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div><?php endif; ?>
			<label>Email</label>
			<input type="email" name="email" required />
			<label>Password</label>
			<input type="password" name="password" required />
			<button class="btn btn-primary" type="submit">Login</button>
			<p class="muted">Demo: demo@example.com / demo123</p>
		</form>
	<?php else: ?>
		<div class="grid">
			<a class="card link" href="missing.php">
				<h2>Missing Report</h2>
				<p>Report a missing item or person.</p>
			</a>
			<a class="card link" href="found.php">
				<h2>Found Help</h2>
				<p>Share details about an item you found.</p>
			</a>
		</div>
		<p><a class="btn btn-secondary" href="?logout=1">Logout</a></p>
	<?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>




