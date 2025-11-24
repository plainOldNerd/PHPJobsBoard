<!DOCTYPE html>
<html lang="en">
<head>
<title>Assignment 1 - Index/Home Page</title>
  <meta charset="utf-8"/>
  <meta name="description" content="Assignment 1" />
  <meta name="keywords" content="PHP" />
  <meta name="author" content=""/>
  <link href="style.css" rel="stylesheet" type="text/css" />
</head>
<body>
  <header>
    <h1>Job Vacancy Posting System</h1>
  </header>
  <?php 
    require_once("nav.php");
    nav("index.php");
  ?>

  <main>
    <h2>Home Page</h2>
    
    <p>
      Name: <br />
      Student ID: <br />
      Email: <br />
    </p>

    <p>I declare that this assignment is my individual work. I have not worked collaboratively nor have I copied from any 
      other student's work or from any other source.</p>
      <p> Sarcastically speaking, I should not have declared that, 
        but I've graduated no so whatever</p>
  </main>

</body>
</html>