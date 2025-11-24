<?php
  require_once("utils.php");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Assignment 1 - Post Job Process</title>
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
    nav("postjobform.php");
  ?>
  <main>
  <h2>Job Vacancy Search</h2>
  <?php

  $error = 0;

  if(isset($_POST["id"]) && !empty($_POST["id"])){
    $id = $_POST["id"];
    $idlength = strlen($id);

    if ($idlength != 5) {
      echo "<p class=\"error\">Position ID should be valid. ID should be 5 characters.</p>";
      $error = 1;
    } elseif (!preg_match("/^[P]\d{4}$/", $id)) {
      echo "<p class=\"error\">Position ID should be valid. ID should start with P followed by a unique 4-digit number.</p>";
      $error = 1;
    }
  } else {
    echo "<p class=\"error\">Please fill in position ID.";
    $error = 1;
  }

  if(isset($_POST["title"]) && !empty($_POST["title"])) {
    $title = $_POST["title"];
    $titlelen = strlen($title);
    if ($titlelen > 20) {
      echo "<p class=\"error\">Title should be between 1 and 20 characters in length.</p>";
      $error = 1;
    } elseif (!preg_match("/^[a-zA-Z0-9,.! ]+$/", $title)) {
      echo "<p class=\"error\">Title must only be alphanumeric characters.</p>";
      $error = 1;
    }
  } else {
    echo "<p class=\"error\">Please fill in the title.</p>";
    $error = 1;
  }

  if (isset($_POST["description"]) && !empty($_POST["description"])) {
    $description = $_POST["description"];
    $descriptionlength = strlen($description);

    if ($descriptionlength > 260) {
    echo "<p class=\"error\">Description should be no more than 260 characters.</p>";
    $error = 1;
    }
  } else {
    echo "<p class=\"error\">Please write a description.</p>";
    $error = 1;
  }

  if (isset($_POST["date"]) && !empty($_POST["date"])) {
    $date = $_POST["date"];
    if (!preg_match("/^[0-9]{1,2}\/[0-9]{1,2}\/[0-9]{2}$/", $date)) {
      echo "<p class=\"error\">Please write a valid date in a format dd/mm/yy</p>";
      $error = 1;
    } else { //check the date is in the future (not in the past)
      $dateArray = explode("/", $date);
      $year = (int) $dateArray[2];
      $month = (int) $dateArray[1];
      $day = (int) $dateArray[0];
      $thisYear = (int) date("y");
      $thisMonth = (int) date("m");
      $today = (int) date("d");

      /* let's confirm a valid number of days in the month*/
      if($month === 0 || $day === 0) {
        echo "<p class=\"error\">Please enter a valid month and day.</p>";
        $error = 1;
      }
      if($error === 0) {
        $days = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        // with only 2 digits for the year we cannot account for year divisible by 400!
        if($month === 2 && $year % 4 === 0 && $year !== 0) {
          $days[1] = 29;
        }
        if($month > 12 || $day > $days[$month - 1]) {
          echo "<p class=\"error\">Please enter a valid date.</p>";
          $error = 1;
        }
      }
      /* ********************************************** */

      /*  now confirm the date is not in the past*/
      if($error === 0) {
        if($year < $thisYear) {
          echo "<p class=\"error\">Please enter a future date, not past.</p>";
          $error = 1;
        } elseif($year === $thisYear && $month < $thisMonth) {
          echo "<p class=\"error\">Please enter a future date, not past.</p>";
          $error = 1;
        } elseif ($year === $thisYear && $month === $thisMonth && $day < $today) {
          echo "<p class=\"error\">Please enter a future date, not past.</p>";
          $error = 1;
        }
      }
      /* ************************************* */
    }
  } else {
    echo "<p class=\"error\">Please write a date.</p>";
    $error = 1;
  }

  if (isset($_POST["position"]) && !empty($_POST["position"])) { //check if position is set and not empty
    $position = $_POST["position"];
  } else {
    echo "<p class=\"error\">Please select a postion.</p>";
    $error = 1;
  }

  if ( isset($_POST["contract"]) && !empty($_POST["contract"])) { //check if contract is set and not empty
    $contract = $_POST["contract"];
  } else {
    echo "<p class=\"error\">Please select a contract.</p>";
    $error = 1;
  }

  if ((isset($_POST["applicationPost"]) && !empty($_POST["applicationPost"])) || (isset($_POST["applicationMail"]) && !empty($_POST["applicationMail"]))) { //check that Post or Mail or both are selected
    if (empty($_POST["applicationPost"])) { //if applicationPost is empty set applicationPost to " ", if not set application by post
      $applicationPost = " ";
    } else {
      $applicationPost = $_POST["applicationPost"];
    }

    if (empty($_POST["applicationMail"])) { //if applicationMail is empty set application to " ", if not set application by post
      $applicationMail = " ";
    } else {
      $applicationMail = $_POST["applicationMail"];
    }
  } else {
    echo "<p class=\"error\">Please select an application type.</p>";
    $error = 1;
  }

  if (isset($_POST["location"]) && !empty($_POST["location"])) { //check location is set and not empty
    $location = $_POST["location"];
  } else {
    echo "<p class=\"error\">Please select location.</p>";
    $error = 1;
  }

  // if there is no error, update the designated file with the new job data
  if ($error == 0) {
    $dirname = "../../data/jobposts";
    $filename = "jobs.txt";
    if(!file_exists($dirname)) {
      umask(0007);
      mkdir($dirname, 02770);
    }

    if(!file_exists($dirname . "/" . $filename)) {
      // create the file and immediately close it
      $filePointer = fopen($dirname . "/" . $filename, "w");
      fclose($filePointer);
    }
    $idData = array();
    $filePointer = fopen($dirname . "/" . $filename, "r");

    // check if the ID already exists
    while (!feof($filePointer)) {
      $oneJob = fgets($filePointer);

      if ($oneJob != "") {
        $data = explode("\t", $oneJob);
        $idData[] = $data[0];
      }
    }
    fclose($filePointer);
    $newData = (!(in_array($id, $idData)));
    /* ***************************** */

    if ($newData) { //save to file
      $filePointer = fopen($dirname . "/" . $filename, "a");
      $data = $id . "\t" . $title . "\t" . $description . "\t" . $date . "\t" . $position . "\t" . $contract . "\t" . $applicationPost . "\t" . $applicationMail . "\t" . $location . "\n";

      fputs($filePointer, $data);
      fclose($filePointer);
      ?>
        <p>You have successfully posted your job post form.</p>
        <p> Return home? <a href="index.php"> Home</a></p>
      <?php
    } else {
      ?>
        <p class="error">Position ID already exists. Please try again.</p>
        <p>Return <a href="index.php"> Home</a> or go back to: <a href="postjobform.php"> Job Post Form Page</a></p>
      <?php
    }
  } else {
    echo "<p>Return <a href=\"index.php\"> Home</a> or go back to: <a href=\"postjobform.php\"> Job Post Form Page</a></p>";
  }
  ?>

  </main>
  <a href="index.php">Return to Home Page</a>
</body>
</html>

