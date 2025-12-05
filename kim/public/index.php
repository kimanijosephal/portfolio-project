<?php
require_once __DIR__ . '/../functions.php';

$header = get_section('header');
$body = get_section('body');
$footer = get_section('footer');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dynamic Website</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div id="site-header"><?php echo $header; ?></div>
<div id="site-body"><?php echo $body; ?></div>
<div id="site-footer"><?php echo $footer; ?></div>

</body>
</html>
