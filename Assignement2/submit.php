<!DOCTYPE html>
<html>
<head>
  <title>Application Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="container fade-in">
    <h1>Application Submitted Successfully!</h1>

    <div class="output-box slide-up">
      <p><strong>Name:</strong> <?php echo $_POST['name']; ?></p>
      <p><strong>Email:</strong> <?php echo $_POST['email']; ?></p>
      <p><strong>Phone:</strong> <?php echo $_POST['phone']; ?></p>
      <p><strong>Selected Course:</strong> <?php echo $_POST['course']; ?></p>
      <p><strong>Address:</strong> <?php echo nl2br($_POST['address']); ?></p>
    </div>

    <a href="form.html" class="btn">Back to Form</a>
  </div>

</body>
</html>
