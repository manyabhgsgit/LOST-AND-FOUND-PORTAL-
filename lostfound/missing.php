<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
auth_require();
include __DIR__ . '/includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!csrf_validate($_POST['csrf'] ?? '')) {
		$errors[] = 'Invalid session token.';
	} else {
		$_SESSION['missing_step'] = [
			'reporter_name' => trim($_POST['reporter_name'] ?? ''),
			'reporter_email' => trim($_POST['reporter_email'] ?? ''),
			'reporter_phone' => trim($_POST['reporter_phone'] ?? ''),
			'subject_type' => trim($_POST['subject_type'] ?? 'item'),
			'subject_title' => trim($_POST['subject_title'] ?? ''),
			'last_seen_date' => trim($_POST['last_seen_date'] ?? ''),
			'last_seen_location' => trim($_POST['last_seen_location'] ?? ''),
		];
		if (!$_SESSION['missing_step']['reporter_name'] || !$_SESSION['missing_step']['reporter_email'] || !$_SESSION['missing_step']['subject_title']) {
			$errors[] = 'Please fill required fields.';
		} else {
			header('Location: missing_details.php');
			exit;
		}
	}
}
?>
<main class="container">
	<h1>Missing Report</h1>
	<form method="post" class="card card-pad">
		<input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>" />
		<?php if ($errors): ?><div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div><?php endif; ?>
		<div class="grid-2">
			<div>
				<label>Your Name</label>
				<input type="text" name="reporter_name" required />
			</div>
			<div>
				<label>Your Email</label>
				<input type="email" name="reporter_email" required />
			</div>
		</div>
		<div class="grid-2">
			<div>
				<label>Your Phone</label>
				<input type="text" name="reporter_phone" />
			</div>
			<div>
				<label>Subject Type</label>
				<select name="subject_type">
					<option value="item">Item</option>
					<option value="person">Person</option>
				</select>
			</div>
		</div>
		<label>Subject Title (e.g., iPhone 12, Wallet, John Doe)</label>
		<input type="text" name="subject_title" required />
		<div class="grid-2">
			<div>
				<label>Last Seen Date</label>
				<input type="date" name="last_seen_date" />
			</div>
			<div>
				<label>Last Seen Location</label>
				<input type="text" name="last_seen_location" />
			</div>
		</div>
		<button class="btn btn-primary" type="submit">Continue</button>
	</form>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>




