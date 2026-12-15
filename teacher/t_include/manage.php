<?php include('../../teacher/t_include/t_header.php'); ?>
<?php
require_once __DIR__ . '/../../db/connection.php';
require_role('Teacher');
?>
<body>
        <section class="container">
        <div class="">
           <h1>Exam List</h1> 
           <button id="addmore" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal" style="float:right;">Add Students</button>
        </div>

        <div class="card-body">
            <table class="table">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Action</th>
                </tr>
                <!-- select data form database -->
                <?php
            
                $sql_select="SELECT *FROM tbl_register ORDER BY id DESC";
                //exud
                $result_select=$conn->query($sql_select); //make it work
                //convert data to array we use loop while cuz it don't have the end sure point in the future
                while($row = $result_select->fetch()){
                    echo '<tr>
                            <td>'.$row['id'].'</td>
                            <td>'.$row['name'].'</td>
                            <td>'.$row['email'].'</td>
                             <td>'.$row['type'].'</td>
                            <td>
                                <input style="float:left;margin-right:20px" id="openUpdate" data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-warning" type="button" value="Update">
                                <form method="POST" style="float:left">
                                    <input name="id_remove" value="'.$row['id'].'" type="hidden">
                                    <input id=" " name="remove" class="btn btn-danger" type="submit" value="Remove">
                                </form>
                            </td>
                        </tr>';
                }
                ?>
                <!-- <tr>
                    <td>1</td>
                    <td>gg</td>
                    <td>m</td>
                    <td>0984875</td>
                </tr> -->
            </table>
        </div>
    </section>
</body>