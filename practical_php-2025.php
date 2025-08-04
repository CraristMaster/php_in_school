<?php
$name = "peter";
$age = 25;
$isStudent = true;
           echo "I'm $name i have $age years old.";
              echo "<br>";                                      //question number one attempted by specify datatype.
                 echo "<h5>question for students?</h5>";
              echo "<br>";
             echo "Your a student:$isStudent.";
           echo "<br>";
        $fruits = ["watermelons","apples","mangoes","oranges","bananas"];
              emplode(",",$fruits);   //accessing array manual.
//accessing by using foreach loop.
                     foreach ($fruits as $fruits) {
                       emplode(",",$fruits);
                    }
?>