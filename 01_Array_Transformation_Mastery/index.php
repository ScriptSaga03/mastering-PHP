<?php


// 1 Indexed array 
// create array
    $colors = ["red", "blue", "green","black","white"];

    // accessing arrays values
    // read
    echo $colors[0]."<br>"; //red 
    echo $colors[1]."<br>"; //blue
    echo $colors[2]."<br>"; // green
    echo $colors[3]."<br>"; // black
    echo $colors[4]."<br>"; // white

    // add elem
    $colors[] = "yellow";
    echo $colors[5]."<br>";

    // update elem
    $colors[2] ="whitesmoke";
    echo $colors[2]."<br>";


    // Delete array elem
    echo "Before delete ". $colors[4]."<br>";
    unset($colors[4]);
    echo $colors[4] ?? "Element deleted"."<br>";


//  2 Assosiative Arrays
    $user = [
        "name" => "Mehtab",
        "age" => 21,
        "city" => "Delhi",
        "course" => "Web Development"
    ];

    echo $user["name"]."<br>";
    echo $user["age"]."<br>";
    echo $user["city"]."<br>";
    echo $user["course"]."<br>";
 
    $user["fee"] = 5000;
    echo $user["fee"] ."<br>";
    

    // 3 multidimensional Array
    $users = [
        [
            "name" => "Mehtab",
            "course" => "Full Stack Web Development" 
        ],
        [
            "name" => "Rahul",
            "course" => "Data Science" 
        ],
        [
            "name" => "Sohan",
            "course" => "Data Analyst" 
        ]
    ];


    // read or access 
    echo $users[0]["name"]."<br>";
    echo $users[0]["course"]."<br>";

    echo "<pre>";
    print_r($users);
    echo "</pre>";

    // Print users name only
    foreach($users as $user){
        echo $user["name"]."<br>";
    }

    // Print key and value
    echo "<table border='1' cellspacing='0' cellpadding='10px'>";
    foreach ($users as $key => $value) {
        echo "<tr>";
    echo "User Index: " . $key . "<br>";

    foreach ($value as $innerKey => $innerValue) {
        echo "<td> $innerKey  $innerValue.</td>";
    }

    echo "</tr>";

}
echo "</table>";

?>
