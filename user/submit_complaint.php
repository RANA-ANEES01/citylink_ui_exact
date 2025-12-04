<?php require_once __DIR__.'/../includes/config.php'; require_login();
$errors=[]; $msg=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $title=trim($_POST['title']??''); $category=trim($_POST['category']??''); $description=trim($_POST['description']??''); $location=trim($_POST['location']??''); $uid=$_SESSION['user_id']; $attachment=null;
if($title===''||$description==='') $errors[]='Title and description required';
if(!empty($_FILES['attachment']['name'])){ $allowed=['jpg','jpeg','png','pdf']; $ext=strtolower(pathinfo($_FILES['attachment']['name'],PATHINFO_EXTENSION)); if(!in_array($ext,$allowed)) $errors[]='Invalid file type'; else { $new=uniqid('att_').'.'.$ext; $target=__DIR__.'/../uploads/'.$new; if(!is_dir(__DIR__.'/../uploads')) mkdir(__DIR__.'/../uploads',0755,true); if(move_uploaded_file($_FILES['attachment']['tmp_name'],$target)) $attachment=$new; else $errors[]='Upload failed'; } }
if(empty($errors)){ $ins=$mysqli->prepare('INSERT INTO complaints (user_id,title,category,description,location,attachment) VALUES (?,?,?,?,?,?)'); $ins->bind_param('isssss',$uid,$title,$category,$description,$location,$attachment); if($ins->execute()) $msg='Complaint submitted'; else $errors[]='DB error: '.$mysqli->error; } }
include __DIR__.'/../includes/header.php'; ?>
<div class="container" style="margin-top:18px;">
  <h2>Submit Complaint</h2>
  <?php foreach($errors as $e) echo '<p class="error">'.htmlspecialchars($e).'</p>'; if($msg) echo '<p class="success">'.htmlspecialchars($msg).'</p>'; ?>
  <form method="post" enctype="multipart/form-data" class="card">
    <label>Title</label><input name="title" required>
    <label>Category</label><select name="category"><option>Infrastructure</option><option>Sanitation</option><option>Water</option><option>Other</option></select>
    <label>Description</label><textarea name="description" rows="5" required></textarea>
    <label>Location</label><input name="location">
    <label>Attachment</label><input type="file" name="attachment">
    <button class="btn">Submit</button>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>