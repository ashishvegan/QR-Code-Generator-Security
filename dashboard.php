<?php
include 'config.php';
if(!isset($_SESSION['uid'])) header("Location: index.php");

if(isset($_POST['create_qr'])){
    $title=$_POST['title'];
    $data=$_POST['data'];
    $uid=$_SESSION['uid'];
    mysqli_query($conn,"INSERT INTO qr_codes(user_id,title,qr_data)
    VALUES('$uid','$title','$data')");
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="flex justify-between mb-4">
<h2 class="text-xl font-bold">Welcome, <?= $_SESSION['name'] ?></h2>
<a href="logout.php" class="text-red-600">Logout</a>
</div>

<!-- CREATE QR -->
<div class="bg-white p-4 rounded shadow mb-6">
<h3 class="font-bold mb-2">Create QR Code</h3>
<form method="POST">
<input name="title" placeholder="QR Title" class="border p-2 w-full mb-2">
<textarea name="data" placeholder="QR Content" class="border p-2 w-full mb-2"></textarea>
<button name="create_qr" class="bg-blue-600 text-white px-4 py-2 rounded">Generate</button>
</form>
</div>

<!-- USER QR LIST -->
<div class="bg-white p-4 rounded shadow">
<h3 class="font-bold mb-2">My QR Codes</h3>

<table class="w-full border">
<tr class="bg-gray-200">
<th>#</th><th>Title</th><th>Date</th><th>Download</th>
</tr>

<?php
$i=1;
$q=mysqli_query($conn,"SELECT * FROM qr_codes WHERE user_id=".$_SESSION['uid']);
while($r=mysqli_fetch_assoc($q)){
$qr="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=".$r['qr_data'];
?>
<tr class="text-center">
<td><?= $i++ ?></td>
<td><?= $r['title'] ?></td>
<td><?= date("d-m-Y h:i A",strtotime($r['created_at'])) ?></td>
<td><a href="<?= $qr ?>" download class="text-blue-600">Download</a></td>
</tr>
<?php } ?>
</table>
</div>

<?php if($_SESSION['role']=='admin'){ ?>
<!-- ADMIN SECTION -->
<div class="bg-white p-4 rounded shadow mt-6">
<h3 class="font-bold mb-2">All QR Codes (Admin)</h3>

<table class="w-full border">
<tr class="bg-gray-200">
<th>User Email</th><th>Title</th><th>Download</th>
</tr>

<?php
$q=mysqli_query($conn,"SELECT q.*,u.email FROM qr_codes q JOIN users u ON q.user_id=u.id");
while($r=mysqli_fetch_assoc($q)){
$qr="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=".$r['qr_data'];
?>
<tr class="text-center">
<td><?= $r['email'] ?></td>
<td><?= $r['title'] ?></td>
<td><a href="<?= $qr ?>" download class="text-green-600">Download</a></td>
</tr>
<?php } ?>
</table>
</div>
<?php } ?>

</body>
</html>
