<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "File Uploads";
$errors = [];
$success = false;
$first = $last = $email = "";

$uploadDir = __DIR__ . "/images";
$webUploadDir = "images";
if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0755, true); }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $first = htmlspecialchars(trim($_POST["first"] ?? ""), ENT_QUOTES, "UTF-8");
  $last  = htmlspecialchars(trim($_POST["last"] ?? ""), ENT_QUOTES, "UTF-8");
  $email = htmlspecialchars(trim($_POST["email"] ?? ""), ENT_QUOTES, "UTF-8");
  $pass  = $_POST["password"] ?? "";
  $pass2 = $_POST["password2"] ?? "";

  if ($first === "") $errors[] = "First name is required.";
  if ($last === "") $errors[] = "Last name is required.";
  if ($email === "") $errors[] = "Email is required.";
  if ($pass === "") $errors[] = "Password is required.";
  if ($pass2 === "") $errors[] = "Verify password.";
  if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
  if ($pass && $pass2 && $pass !== $pass2) $errors[] = "Passwords do not match.";

  $fileOk = false; $savedFileName = "";
  if (!isset($_FILES["profilePic"]) || $_FILES["profilePic"]["error"] === UPLOAD_ERR_NO_FILE) {
    $errors[] = "Please upload a profile image.";
  } else {
    $file = $_FILES["profilePic"];
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowed = ["jpg","jpeg","png","gif","webp"];
    if ($file["size"] > 307200) $errors[] = "Image too large (max 300KB).";
    if (!in_array($ext, $allowed)) $errors[] = "Invalid image type.";
    if (empty($errors)) {
      $basename = preg_replace('/[^A-Za-z0-9._-]/','_',basename($file["name"]));
      $target = $uploadDir . DIRECTORY_SEPARATOR . $basename;
      if (file_exists($target)) $errors[] = "File already exists. Rename your image.";
      elseif (move_uploaded_file($file["tmp_name"], $target)) {
        $fileOk = true; $savedFileName = $basename;
      } else $errors[] = "Upload failed.";
    }
  }

  if (empty($errors) && $fileOk) {
    $capFirst = ucwords(strtolower($first));
    $capLast = ucwords(strtolower($last));
    $username = strtolower(substr($capFirst,0,1) . preg_replace('/\s+/','',$capLast));
    $record = "$capFirst $capLast,$email,$username,$pass\n";
    $fp = fopen(__DIR__."/membership.txt","a"); flock($fp,LOCK_EX);
    fwrite($fp,$record); flock($fp,LOCK_UN); fclose($fp);
    $success = true; $imgSrc = "$webUploadDir/".rawurlencode($savedFileName);
    $poemText = file_get_contents(__DIR__."/poem.txt");
    ob_start(); ?>
    <div class='card shadow-sm mb-4'><div class='card-body'>
    <h2 class='h4 mb-3'>Registration Complete</h2>
    <p><strong>Welcome:</strong> <?=htmlspecialchars("$capFirst $capLast")?></p>
    <p><strong>Email:</strong> <?=htmlspecialchars($email)?></p>
    <p><strong>Username:</strong> <?=htmlspecialchars($username)?></p>
    <img src='<?=$imgSrc?>' alt='Profile' class='img-thumbnail my-3' style='max-width:220px'>
    <hr><h3 class='h6'>Poem</h3>
    <pre class='bg-light p-3 border rounded' style='white-space:pre-wrap;'><?=htmlspecialchars($poemText)?></pre>
    </div></div>
    <?php $pageInner = ob_get_clean();
  }
}

if (!$success) {
  ob_start(); ?>
  <div class='card shadow-sm'><div class='card-body'>
  <h2 class='h4 mb-3'>Register & Upload Profile Image</h2>
  <?php if ($errors): ?><div class='alert alert-danger'><ul><?php foreach($errors as $e):?><li><?=htmlspecialchars($e)?></li><?php endforeach;?></ul></div><?php endif;?>
  <form action='file-uploads.php' method='post' enctype='multipart/form-data'>
  <div class='row g-3'>
  <div class='col-md-6'><label class='form-label'>First Name</label><input type='text' class='form-control' name='first' value='<?=$first?>'></div>
  <div class='col-md-6'><label class='form-label'>Last Name</label><input type='text' class='form-control' name='last' value='<?=$last?>'></div>
  <div class='col-md-12'><label class='form-label'>Email</label><input type='email' class='form-control' name='email' value='<?=$email?>'></div>
  <div class='col-md-6'><label class='form-label'>Password</label><input type='password' class='form-control' name='password'></div>
  <div class='col-md-6'><label class='form-label'>Verify Password</label><input type='password' class='form-control' name='password2'></div>
  <div class='col-md-12'><label class='form-label'>Profile Image (≤300KB)</label><input type='file' class='form-control' name='profilePic' accept='.jpg,.jpeg,.png,.gif,.webp'></div>
  </div><div class='mt-3'><button class='btn btn-primary'>Submit</button></div></form></div></div>
  <?php $pageInner = ob_get_clean();
}

ob_start(); ?>
<section class='container py-4'><?=$pageInner?></section>
<?php $pageContent = ob_get_clean();
include __DIR__ . "/template.php";
