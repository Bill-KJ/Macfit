<?php

$host = 'localhost';
$username  = 'root';
$password = '';
$database ='students';

$conn = new mysqli($host,$username,$password,$database);

if($conn->connect_error){
    die ("connection failed: ". $connect_error);
}

$sql ="SELECT id,first_name,second_name,yob FROM students";

$result =$conn->query($sql)

?>

<!DOCTYPE html>
    <html>
        <head>
        <title>
            students list
        </title>
        </head>
        <body>
            <h1>List of students</h1>
            <?php
                if($result->num_rows>0):;
            ?>   
            <table  border="1"; cellpadding="8">;
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>second Name</th>
                    <th>YOB</th> 
                </tr>
                <?php
                   while($row =$result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['id'])?></td>
                    <td><?=htmlspecialchars($row['first_name']) ?></td>
                    <td><?=htmlspecialchars($row['second_name'])?></td>
                    <td><?=htmlspecialchars($row['yob'])?></td>
                </tr>
                <?php
                   endwhile;
                ?>
            </table>
                    <?php else:?>
                    <p>no student record was found </p>
                    
                    <?php endif;?>
        </body>
</html>
<?php $conn->close(); ?>