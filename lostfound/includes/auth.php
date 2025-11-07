<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
function auth_is_authenticated(): bool {
	return !empty($_SESSION['user_email']);
}
function auth_login(string $email, string $password): bool {
	$demoEmail = 'demo@example.com';
	$demoPass = 'demo123';
	if (strcasecmp($email, $demoEmail) === 0 && $password === $demoPass) {
		$_SESSION['user_email'] = $email;
		return true;
	}
	return false;
}
function auth_logout(): void {
	unset($_SESSION['user_email']);
}
function auth_require(): void {
	if (!auth_is_authenticated()) {
		header('Location: portal.php');
		exit;
	}
}




