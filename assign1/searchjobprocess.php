<?php
  require_once("utils.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Assignment 1 - Search Job Process</title>
    <meta charset="utf-8"/>
    <meta name="description" content="Assignment 1" />
    <meta name="keywords" content="PHP" />
    <meta name="author" content=""/>
    <link rel="stylesheet" type="text/css" href="style.css">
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
    <?php
        $error = 0; 

        // assume that the user set nothing. We use this in an OR condition later
        $position = "";
        $contract = "";
        $applicationPost = "";
        $applicationMail = "";
        $location = "";

        if (isset($_GET["title"]) && !empty($_GET["title"])){ //check if title is set and not empty
            $title = $_GET["title"];
        } else {
            echo "<p class=\"error\">Please enter a title input before searching</p>";
            $error = 1;
        }

        if(isset($_GET["position"]) && !empty($_GET["position"])) { //check if position is set and not empty
            $position = $_GET["position"];
        }

        if(isset($_GET["contract"]) && !empty($_GET["contract"])) { //check if contract is set and not empty
            $contract = $_GET["contract"];
        }

        if (isset($_GET["applicationPost"]) && !empty($_GET["applicationPost"])) { //check if Post is checked
            $applicationPost = $_GET["applicationPost"];
        }

        if (isset($_GET["applicationMail"]) && !empty($_GET["applicationMail"])) { //check if Mail is checked
            $applicationMail = $_GET["applicationMail"];
        }

        if(isset($_GET["location"]) && !empty($_GET["location"])) { //check if location is set and not empty
            $location = $_GET["location"];
        }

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
            $jobData = array();

            $filePointer = fopen($dirname . "/" . $filename, "r");

            echo "<h3>Job Vacancy Information</h3>";

            $found = false;
            while (!feof($filePointer)) {
                $oneJob = fgets($filePointer);
                if ($oneJob != "") {
                    $data = explode("\t", $oneJob);
                    if (strpos(strtolower($data[1]), strtolower($title)) !== false) { //checks if the user-entered title is contained within the title on file
                        $date = date("d/m/y");

                        // https://www.delftstack.com/howto/php/compare-dates-php/#compare-dates-with-date-function-and-conditional-check
                        if ($data[3] >= $date) { //checks if closing date hasn't expired
                            if ($position == "" || $data[4] === $position) {
                                if ($contract == "" || $data[5] === $contract) {
                                    if ($applicationPost == "" || $data[6] === $applicationPost ) {
                                        if ($applicationMail == "" || $data[7] === $applicationMail ) { //checks application by mail
                                            // location is the last entry on any line, so we must replace the \n
                                            if ($location == "" || preg_replace("/\n/", "", $data[8]) === $location) {
                                                $found = true;

                                                array_push($jobData, $data);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            } 
            fclose($filePointer);
            if(!$found){
                echo "<p class=\"error\">405: Jobs cannot be found, but at least the file exists!!</p>";
                echo "<p>Return <a href=\"index.php\"> Home Page</a> or go back to: <a href=\"searchjobform.php\">Search Job Vacancy</a></p>";
            } else {
                // https://www.php.net/manual/en/function.usort.php
                usort($jobData, "dateSort");

                for($i = 0; $i < count($jobData); ++$i) {
                    $data = $jobData[$i];

                    echo "<strong>Job Title: </strong>" . $data[1] . "</br>";
                    echo "<strong>Description: </strong>" . $data[2] . "</br>";
                    echo "<strong>Closing Date: </strong>" . $data[3] . "</br>";
                    echo "<strong>Position: </strong>" . $data[4] . " - " . $data[5] . "</br>";

                    echo "<strong>Application by: </strong>" . $data[6];

                    // 1 character for "end of string"
                    if(strlen($data[6]) > 1 && strlen($data[7]) > 1 ) {
                        echo "<strong>  ---  </strong>";
                    }
                    echo $data[7] . "</br>";

                    echo "<strong>Location: </strong>" . $data[8] . "</br>";
                    echo "<br>";
                }
                echo "<p>Return <a href=\"index.php\"> Home Page</a> or go back to: <a href=\"searchjobform.php\">Search for another Job Vacancy</a></p>";
            }
        }

        function dateSort($a, $b) { //function that compares year, then month, then day
            $aDate = explode("/", $a[3]);
            $bDate = explode("/", $b[3]);
            $aYear = $aDate[2];
            $aMonth = $aDate[1];
            $aDay = $aDate[0];
            $bYear = $bDate[2];
            $bMonth = $bDate[1];
            $bDay = $bDate[0];
            if($aYear < $bYear) {
                return 1;
            }
            if($aYear === $bYear) {
                if($aMonth < $bMonth) {
                    return 1;
                }
                if($aMonth === $bMonth) {
                    if($aDay < $bDay) {
                        return 1;
                    } else { // either a is GREATER THAN b, or they are the same day!
                        return -1;
                    }
                }
                // now aMonth is GREATER THAN bMonth
                return -1;
            }
            // now aYear is GREATER THAN bYear!
            return -1;
        }
    ?>
    </main>
</body>
</html>