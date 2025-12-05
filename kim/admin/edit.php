<?php
require_once __DIR__ . '/../functions.php';
require_login();

$section = $_GET['section'] ?? 'body';
$allowed = ['header','body','footer'];
if (!in_array($section, $allowed)) {
    die('Invalid section.');
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $_POST['content'] ?? '';
    if (update_section($section, $content)) {
        $success = true;
    } else {
        $errors[] = 'Failed to update. Try again.';
    }
}

$current = get_section($section);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit <?php echo e($section); ?></title>
  <style>body{font-family: Arial;max-width:900px;margin:30px auto;} textarea{width:100%;height:300px;font-family:monospace;padding:8px;} .success{color:green;} .error{color:red;}</style>
</head>
<body>
  <h2>Edit <?php echo e(ucfirst($section)); ?></h2>
  <p><a href="dashboard.php">← Back to dashboard</a></p>

  <?php if ($success) echo '<div class="success">Updated successfully.</div>'; ?>
  <?php foreach ($errors as $err) echo '<div class="error">'.e($err).'</div>'; ?>

  <form method="post">
    <label>Content (HTML allowed)</label>
    <textarea name="content"><?php echo e($current); ?></textarea>
    <p>
      <button type="submit">Save</button>
      <button type="button" onclick="preview()">Preview</button>
    </p>
  </form>

  <h3>Preview</h3>
  <iframe id="previewFrame" style="width:100%;height:250px;border:1px solid #ccc"></iframe>

  <script>
    function preview() {
      const content = document.querySelector('textarea[name="content"]').value;
      const iframe = document.getElementById('previewFrame');
      const doc = iframe.contentDocument || iframe.contentWindow.document;
      doc.open();
      doc.write(content);
      doc.close();
    }
  </script>
</body>
</html>
