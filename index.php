<?php
$displayCV = false;
$cvData = [
    'name' => '', 'job_title' => '', 'email' => '', 'phone' => '', 
    'location' => '', 'objective' => '', 'skills' => [], 'experience' => '', 'education' => ''
];
$profilePic = 'https://via.placeholder.com/150'; 
$uploadDir = 'uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $displayCV = true;
    foreach(['name', 'job_title', 'email', 'phone', 'location', 'objective', 'experience', 'education'] as $field) {
        $cvData[$field] = htmlspecialchars($_POST[$field] ?? '');
    }
    $skillsInput = $_POST['skills'] ?? '';
    $cvData['skills'] = array_filter(array_map('trim', explode(',', $skillsInput)));

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES['profile_pic']['name']); 
        $destPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destPath)) {
            $profilePic = $destPath; 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional CV Builder</title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>

<div class="container">
    <?php if (!$displayCV): ?>
        <div class="header-title">
            <h1>Create Your Professional CV</h1>
            <p>Fill out the form below to generate a sleek, print-ready resume.</p>
        </div>

        <form action="" method="POST" enctype="multipart/form-data" class="cv-form">
            <div class="form-group"><label>Full Name</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Job Title</label><input type="text" name="job_title" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
            <div class="form-group"><label>Location</label><input type="text" name="location" required></div>
            <div class="form-group"><label>Profile Photo</label><input type="file" name="profile_pic" id="profile_pic" accept="image/*"></div>
            <div class="form-group full-width"><label>Objective</label><textarea name="objective"></textarea></div>
            <div class="form-group full-width"><label>Skills</label><input type="text" name="skills"></div>
            <div class="form-group full-width"><label>Experience</label><textarea name="experience"></textarea></div>
            <div class="form-group full-width"><label>Education</label><textarea name="education"></textarea></div>
            <div class="full-width" style="text-align: center; margin-top: 20px;"><button type="submit" class="btn">Generate My CV</button></div>
        </form>

    <?php else: ?>
        <div class="no-print">
            <button onclick="window.location.href='index.php'" class="btn" style="background: #95a5a6;">Back to Editor</button>
            <button onclick="window.print()" class="btn">Print to PDF</button>
        </div>

        <div class="cv-output">
            <aside class="sidebar">
                <div class="profile-img-container">
                    <img src="<?php echo $profilePic; ?>" alt="Profile" class="profile-img">
                </div>
                <h2>Contact</h2>
                <p><strong>Email:</strong><br><?php echo $cvData['email']; ?></p>
                <p><strong>Phone:</strong><br><?php echo $cvData['phone']; ?></p>
                <p><strong>Location:</strong><br><?php echo $cvData['location']; ?></p>

                <h2>Skills</h2>
                <div>
                    <?php foreach ($cvData['skills'] as $skill): ?>
                        <span class="pill"><?php echo htmlspecialchars($skill); ?></span>
                    <?php endforeach; ?>
                </div>
            </aside>

            <main class="main-content">
                <header class="main-header">
                    <h1><?php echo $cvData['name']; ?></h1>
                    <h3><?php echo $cvData['job_title']; ?></h3>
                </header>
                <div class="section"><div class="section-title">Summary</div><p><?php echo nl2br($cvData['objective']); ?></p></div>
                <div class="section"><div class="section-title">Experience</div><p><?php echo nl2br($cvData['experience']); ?></p></div>
                <div class="section"><div class="section-title">Education</div><p><?php echo nl2br($cvData['education']); ?></p></div>
            </main>
        </div>
    <?php endif; ?>
</div>

<script>
    const fileInput = document.getElementById('profile_pic');
    if(fileInput) {
        fileInput.addEventListener('change', function() {
            if(this.files[0] && this.files[0].size > 2097152) {
                alert("File is too big! Please select an image under 2MB.");
                this.value = "";
            }
        });
    }
</script>
</body>
</html>