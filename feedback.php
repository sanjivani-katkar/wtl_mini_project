<?php include 'inc/header.php'; ?>
<?php
	$sql = 'SELECT * FROM feedback';
	$result = $conn->query($sql); // OR: $result = mysqli_query($conn, $sql);
	$feedback = $result->fetch_all(MYSQLI_ASSOC); // $feedback = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

		<h2>Feedback</h2>
		<?php if (empty($feedback)): ?>
			<p class="lead mt3">There is no feedback</p>
		<?php endif; ?>

		<?php foreach ($feedback as $item): ?>
			<div class="card my-3 w-75">
				<div class="card-body text-center">
					<?= $item['body']; ?>
					<div class="text-seconday mt-2">
						By <?= $item['name']; ?> on <?= $item['date']; ?>
					</div>
				</div> 
			</div>
		<?php endforeach; ?>

<?php include 'inc/footer.php'; ?>
