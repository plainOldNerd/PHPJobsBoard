<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Assignment 1 - Search Job Form</title>
    <meta charset="utf-8"/>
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
    nav("searchjobform.php");
  ?>
  <main>
  <form action="searchjobprocess.php" method="get">
  
    <h2>Job Vacancy Search</h2>
    <fieldset>
    <legend>Search Job</legend>
    <div>
      <label for="title">Job Title:</label>
      <input type="text" name="title">
    </div>

    <div>
      <label>Position:</label>

      <input type="radio" name="position" value ="Full-time">
      <label>Full time</label>

      <input type="radio" name="position" value = "Part-time">
      <label>Part Time</label>
    </div>

    <div>
      <label>Contract:</label>

      <input type="radio" name="contract" value="On-going">
      <label>On-going</label>

      <input type="radio" name="contract" value="Fixed term">
      <label>Fixed Term</label>
    </div>

    <div>
      <label>Application by:</label>

      <input type="checkbox" name="applicationPost" value="Post">
      <label>Post</label>

      <input type="checkbox" name="applicationMail" value="Mail">
      <label>Mail</label>
    </div>

    <div>
      <label>Location</label>
      <select name="location">
        <option value="0" selected disabled>---</option>
        <option value="ACT">ACT</option>
        <option value="NSW">NSW</option>
        <option value="NT">NT</option>
        <option value="QLD">QLD</option>
        <option value="SA">SA</option>
        <option value="TAS">TAS</option>
        <option value="VIC">VIC</option>
        <option value="WA">WA</option>
      </select>
    </div>

    <div>
      <input type="Submit" name="Search" value="Search">
      <input type="Reset" name="Reset" value="Reset">
    </div>
    </fieldset>
  </form>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <a href="index.php">Return to Home Page</a>
</main>
</body>
</html>