
<link rel="stylesheet" href="/skillshe/css/saller_dashboard.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
body{
    background:#f5f7fb;
    font-family:'Poppins',sans-serif;
}

.service-card{
    max-width:850px;
    margin:40px auto;
    background:#fff;
    padding:35px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.service-card h2{
    font-weight:700;
    color:#6A1B9A;
    margin-bottom:25px;
}

label{
    font-weight:600;
    margin-bottom:8px;
    display:block;
}

input,
textarea,
select{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
    margin-bottom:20px;
    transition:.3s;
}

input:focus,
textarea:focus,
select:focus{
    border-color:#6A1B9A;
    outline:none;
    box-shadow:0 0 8px rgba(106,27,154,.2);
}

textarea{
    height:120px;
}

.btn-primary{
    background:#6A1B9A;
    border:none;
    border-radius:10px;
    padding:12px 30px;
    font-weight:600;
}

.btn-primary:hover{
    background:#4A148C;
}

.btn-warning{
    border-radius:10px;
    font-weight:600;
}

audio{
    width:100%;
    margin:15px 0;
}
.top-bar{
    background:#fff;
    border-radius:18px;
    padding:18px 30px;
    margin-bottom:35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.welcome-box h4{
    margin:0;
    font-size:28px;
    font-weight:700;
    color:#333;
}

.welcome-box span{
    color:#6A1B9A;
}

.welcome-box small{
    color:#777;
    font-size:14px;
}

.logout-btn{
    background:#e53935;
    color:#fff;
    text-decoration:none;
    padding:12px 24px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.logout-btn:hover{
    background:#c62828;
    color:#fff;
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(229,57,53,.3);
}

@media(max-width:768px){

.top-bar{
    flex-direction:column;
    text-align:center;
    gap:15px;
}

}
</style>
<?php
session_start();
include("../config/db.php");
include("../includes/header.php");

$seller_id = (int) $_SESSION['user_id'];
$msg = "";

if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float) $_POST['price'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Image upload
    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image = time(). "_". basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/". $image);
    }

    // Voice upload
    $voice_file = "";
    if(isset($_FILES['voice']) && $_FILES['voice']['error'] == 0){
        $voice_file = time().'_'.basename($_FILES['voice']['name']);
        move_uploaded_file($_FILES['voice']['tmp_name'], '../uploads/voices/'.$voice_file);
    }

    // Ek hi INSERT query
    $sql = "INSERT INTO services (seller_id, title, description, price, category, image, phone, voice_file)
            VALUES ($seller_id, '$title', '$description', $price, '$category', '$image', '$phone', '$voice_file')";

    if(mysqli_query($conn, $sql)){
        header("Location: dashboard.php?msg=service_added");
        exit();
    } else {
        $msg = "Error: ". mysqli_error($conn);
    }
}
?>
<div class="top-bar">

    <div class="welcome-box">
        <h4>👋 Welcome,
            <span><?php echo $_SESSION['user_name']; ?></span>
        </h4>
        <small>Create and manage your services</small>
    </div>

    <a href="../auth/logout.php" class="logout-btn">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>
<section class="container py-5">

<div class="service-card">

<h2 class="mb-4">✨ Create New Service</h2>

<?php if($msg) echo "<div class='alert alert-danger'>$msg</div>";?>

<form method="POST" enctype="multipart/form-data">
<?php if($msg) echo "<p style='color:red'>$msg</p>";?>

<form method="POST" enctype="multipart/form-data">
    <label>Service Title</label><br>
    <input type="text" name="title" required><br><br>

    <label>Description</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Category</label><br>
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="beauty zone">Beauty Zone</option>  
        <option value="lazeez">Lazeez</option>
        <option value="photography">Photography</option>
        <option value="patient-care">Patient care</option>
        <option value="silai karahi">Silai Karahi</option>
        <option value="acadmic">Academic </option>
        <option value="photography">Photography</option>
    </select><br><br>

    <label>Price (PKR)</label><br>
    <input type="number" name="price" step="0.01" required><br><br>

    <label>Image</label><br>
    <input type="file" name="image" accept="image/*" required><br><br>

    <label>Phone number</label><br>
    <input type="tel" name="phone" required><br><br>

    <label>Voice Sample:</label><br>
    <button type="button" id="recordBtn" class="btn btn-warning">🎙️ Record</button>
    <audio id="audioPlayer" controls style="display:none; margin-top:10px;"></audio>
    <input type="file" name="voice" id="voice_input" style="display:none;"><br><br>

    <button type="submit" name="submit" class="btn btn-primary">Create Service</button>
</form>
</section>

<script>
let recorder, audioChunks = [];
const recordBtn = document.getElementById('recordBtn');
const audioPlayer = document.getElementById('audioPlayer');
const voiceInput = document.getElementById('voice_input');

recordBtn.onclick = async () => {
  if(recordBtn.textContent.includes('Record')){
    const stream = await navigator.mediaDevices.getUserMedia({audio:true});
    recorder = new MediaRecorder(stream);
    recorder.start();
    audioChunks = [];
    recorder.ondataavailable = e => audioChunks.push(e.data);
    recorder.onstop = () => {
      const blob = new Blob(audioChunks, {type: 'audio/webm'});
      audioPlayer.src = URL.createObjectURL(blob);
      audioPlayer.style.display = 'block';
      const file = new File([blob], "voice.webm", {type: 'audio/webm'});
      const dt = new DataTransfer();
      dt.items.add(file);
      voiceInput.files = dt.files;
    }
    recordBtn.textContent = '⏹️ Stop';
    recordBtn.style.background = 'red';
  } else {
    recorder.stop();
    recordBtn.textContent = '🎙️ Record Again';
    recordBtn.style.background = 'orange';
  }
}
</script>

<?php include("../includes/footer.php");?>