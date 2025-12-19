<!-- navbar -->
<section>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Simply Hired</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"><img src="img/icon/menu.png"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="stud_home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="stud_about_us.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="stud_company.php">Company</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="stud_contact_us.php">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="stud_feedback.php">Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="stud_profile.php?id=<?php echo $row['id']; ?>">Profile</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</section>