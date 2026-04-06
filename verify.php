<?php

// Function to check voting age
function checkVotingAge() {
    
    // Get data from form using $_POST
    $name = $_POST['full_name'];
    $birthYear = $_POST['birth_year'];

    // Current year
    $currentYear = 2026;

    // Calculate age
    $age = $currentYear - $birthYear;

    // Condition check
    if ($age >= 18) {
        echo "<h1 style='color:green;'>Verification Successful, $name</h1>";
    } else {
        echo "<h1 style='color:red;'>Access Denied: Under 18</h1>";
    }
}

// Call the function
checkVotingAge();

?>