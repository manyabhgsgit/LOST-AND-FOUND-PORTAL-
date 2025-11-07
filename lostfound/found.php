<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/db.php';
auth_require();
include __DIR__ . '/includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!csrf_validate($_POST['csrf'] ?? '')) {
		$errors[] = 'Invalid session token.';
	} else {
		$reporter_name = trim($_POST['reporter_name'] ?? '');
		$reporter_email = trim($_POST['reporter_email'] ?? '');
		$reporter_phone = trim($_POST['reporter_phone'] ?? '');
		$item_title = trim($_POST['item_title'] ?? '');
		$found_date = trim($_POST['found_date'] ?? '');
		$found_location = trim($_POST['found_location'] ?? '');
		$how_found = trim($_POST['how_found'] ?? '');
		$photoPath = null;
		if (!empty($_FILES['photo']['name'])) {
			$uploadsDir = __DIR__ . '/uploads';
			if (!is_dir($uploadsDir)) { mkdir($uploadsDir, 0777, true); }
			$ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
			$basename = 'found_' . time() . '_' . bin2hex(random_bytes(4)) . ($ext ? ('.' . $ext) : '');
			$target = $uploadsDir . '/' . $basename;
			if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
				$photoPath = 'uploads/' . $basename;
			}
		}
		if (!$reporter_name || !$reporter_email || !$item_title) {
			$errors[] = 'Please fill required fields.';
		} else {
			$stmt = $mysqli->prepare('INSERT INTO found_reports (reporter_name, reporter_email, reporter_phone, item_title, found_date, found_location, how_found, photo_path) VALUES (?,?,?,?,?,?,?,?)');
			$stmt->bind_param('ssssssss', $reporter_name, $reporter_email, $reporter_phone, $item_title, $found_date, $found_location, $how_found, $photoPath);
			if ($stmt->execute()) {
				header('Location: thankyou.php');
				exit;
			} else {
				$errors[] = 'Failed to save. Please try again later.';
			}
		}
	}
}
?>
<main class="container">
	<h1>Found Help</h1>
	<form method="post" enctype="multipart/form-data" class="card card-pad">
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
				<label>Item Title</label>
				<input type="text" name="item_title" required />
			</div>
		</div>
		<div class="grid-2">
			<div>
				<label>Found Date</label>
				<input type="date" name="found_date" />
			</div>
			<div>
				<label>Found Location</label>
				<input type="text" name="found_location" />
			</div>
		</div>
		<label>How did you find it?</label>
		<textarea name="how_found" rows="5" placeholder="Describe when and how you found this item."></textarea>
		<label>Photo (optional)</label>
		<input type="file" name="photo" accept="image/*" />
		<button class="btn btn-primary" type="submit">Submit</button>
	</form>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>




