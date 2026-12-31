<!DOCTYPEhtml>

<html>

<body>
<center>
<?php include __DIR__ . '/includes/header.php'; ?>
<h2>Admin Forms</h2>

<form action="createadminprocess.php" method="post">
<label for="name">Name:</label><br>
<input type="text"id="name"name="name"><br>
<label for="possition">Position:</label><br>
<input type="text"id="Position"name="position"><br>
<label for="email">Email:</label><br>
<input type="text"id="email"name="email"><br><br>
<input type="submit" name="create" value="add" class="btn btn-primary">
</form>

</form>

<p>if you click the "submt" button,
the form-data will be sent to a page called "/action_page.php".</p>
<?php include __DIR__ . '/includes/footer.php'; ?>
</center>
</body>

</html>