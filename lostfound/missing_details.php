<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/db.php';
auth_require();
include __DIR__ . '/includes/header.php';

$step = $_SESSION['missing_step'] ?? null;
if (!$step) {
	header('Location: missing.php');
	exit;
}

$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!csrf_validate($_POST['csrf'] ?? '')) {
		$errors[] = 'Invalid session token.';
	} else {
		$description = trim($_POST['description'] ?? '');
		$reward = trim($_POST['reward'] ?? '');
		$photoPath = null;
		if (!empty($_FILES['photo']['name'])) {
			$uploadsDir = __DIR__ . '/uploads';
			if (!is_dir($uploadsDir)) { mkdir($uploadsDir, 0777, true); }
			$ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
			$basename = 'missing_' . time() . '_' . bin2hex(random_bytes(4)) . ($ext ? ('.' . $ext) : '');
			$target = $uploadsDir . '/' . $basename;
			if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
				$photoPath = 'uploads/' . $basename;
			}
		}
		$stmt = $mysqli->prepare('INSERT INTO missing_reports (reporter_name, reporter_email, reporter_phone, subject_type, subject_title, last_seen_date, last_seen_location, description, reward, photo_path) VALUES (?,?,?,?,?,?,?,?,?,?)');
		$stmt->bind_param(
			'ssssssssss',
			$step['reporter_name'],
			$step['reporter_email'],
			$step['reporter_phone'],
			$step['subject_type'],
			$step['subject_title'],
			$step['last_seen_date'],
			$step['last_seen_location'],
			$description,
			$reward,
			$photoPath
		);
		if ($stmt->execute()) {
			unset($_SESSION['missing_step']);
			$success = true;
			header('Location: thankyou.php');
			exit;
		} else {
			$errors[] = 'Failed to save. Please try again later.';
		}
	}
}
?>
<main class="container">
	<h1>Missing Report - Details</h1>
	<form method="post" enctype="multipart/form-data" class="card card-pad">
		<input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>" />
		<?php if ($errors): ?><div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div><?php endif; ?>
		<label>Description</label>
		<textarea name="description" rows="5" placeholder="Describe the item/person, identifiers, etc."></textarea>
		<div class="grid-2">
			<div>
				<label>Reward (optional)</label>
				<input type="text" name="reward" placeholder="e.g., $100" />
			</div>
			<div>
				<label>Photo (optional)</label>
				<input type="file" name="photo" accept="image/*" />
			</div>
		</div>
		<button class="btn btn-primary" type="submit">Submit Report</button>
	</form>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
