<?php
    function nav($current) {
?>
    <nav> <!-- Nav Bar includes link to home, postjobform, searchjobform & about!-->
        <a href="index.php" <?php if($current === "index.php") {echo "class=\"current\"";}?> >Home</a>
        <a href="postjobform.php" <?php if($current === "postjobform.php") {echo "class=\"current\"";}?> >Post Vacancy</a>
        <a href="searchjobform.php" <?php if($current === "searchjobform.php") {echo "class=\"current\"";}?> >Search Vacancies</a>
        <a href="about.php" <?php if($current === "about.php") {echo "class=\"current\"";}?> >About</a>
    </nav>
<?php
    }
?>