<!DOCTYPE html>
<html lang="en">

<head>
  <title>Assignment 1 - Index/Home Page</title>
  <meta charset="utf-8" />
  <meta name="description" content="Assignment 1" />
  <meta name="keywords" content="PHP" />
  <meta name="author" content="" />
  <link href="style.css" rel="stylesheet" type="text/css" />
</head>

<body>
  <header>
    <h1>Job Vacancy Posting System</h1>
  </header>
  <?php 
        require_once("nav.php");
        nav("about.php");
  ?>

  <main>
    <h2>About Page</h2>
    <div>
      <p>This page presents what I have done for this unit: </p>

      <ul>

        <li>What is the PHP version installed in mercury?</li>
        <?php
          echo "The current PHP version is: " . phpversion();
        ?>
        <li>Current Status Update
          <br/>
          I have completed until week five labs of syllabus
        </li>
        <li>blah blah blah
        </li>
        <ol>
          <li>blah blah blah</li>
          <li>blah blah blah</li>
          <li>blah blah blah</li>
        </ol>
        <li>blah blah blah<br/>
        blah blah blah</li>

      </ul>

    </div>
    <a href="index.php">Return to Home Page</a>
  </main>
</body>

</html>