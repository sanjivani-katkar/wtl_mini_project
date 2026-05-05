<?php include 'inc/header.php'; ?>

<?php
	$name = $email = $body = '';
	$name_err = $email_err = $body_err = '';

	// Form submit
	if (isset($_POST['submit'])) {
			// Fields validation
			if (empty($_POST['name'])) {
					$name_err = 'Name is required';
			} else {
					$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
			}
			
			if (empty($_POST['email'])) {
					$email_err = 'Email is required';
			} else {
					$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
			}
			
			if (empty($_POST['body'])) {
					$body_err = 'Feedback is required';
			} else {
					$body = filter_input(INPUT_POST, 'body', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
			}

			if (empty($name_err) && empty($email_err) && empty($body_err)) {
				// Add data to database
				$stmt = $conn->prepare('INSERT INTO feedback VALUES(NULL, ?, ?, ?, CURRENT_TIMESTAMP())');
				$stmt->bind_param('sss', $name, $email, $body);
				if ($stmt->execute()) {
					header('Location: feedback.php');
				} else {
					echo 'Error: ' . $conn->error;
				}
			}
	}
?>
		<img src="./img/logo.png" class="w-25 mb-3" alt="">
		<h2>Feedback</h2>
		<p class="lead text-center">Leave feedback</p>
		<form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="mt-4 w-75">
			<div class="mb-3">
				<label for="name" class="form-label">Name</label>
				<input type="text" class="form-control <?= $name_err ? 'is-invalid' : null; ?>" id="name" name="name" placeholder="Enter your name">
				<div class="invalid-feedback">
					<?= $name_err; ?>
				</div>
			</div>
			<div class="mb-3">
				<label for="email" class="form-label">Email</label>
				<input type="email" class="form-control <?= $email_err ? 'is-invalid' : null; ?>" id="email" name="email" placeholder="Enter your email">
				<div class="invalid-feedback">
					<?= $email_err; ?>
				</div>
			</div>
			<div class="mb-3">
				<label for="body" class="form-label">Feedback</label>
				<textarea class="form-control <?= $body_err ? 'is-invalid' : null; ?>" id="body" name="body" placeholder="Enter your feedback"></textarea>
				<div class="invalid-feedback">
					<?= $body_err; ?>
				</div>
			</div>
			<div class="mb-3">
				<input type="submit" name="submit" value="Send" class="btn btn-dark w-100">
			</div>
		</form>
<?php include 'inc/footer.php'; ?>
