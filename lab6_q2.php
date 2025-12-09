<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q2</title>
</head>
<body>

<?php
$students = [
    ["name" => "Siti Sarah", "age" => 21, "program" => "BIP"],
    ["name" => "Ain Maisarah", "age" => 21, "program" => "BIS"],
    ["name" => "Mohd Adam", "age" => 20, "program" => "BIT"]
];
?>

<h2>Student List</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Program</th>
    </tr>

    <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo $student["name"]; ?></td>
            <td><?php echo $student["age"]; ?></td>
            <td><?php echo $student["program"]; ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
