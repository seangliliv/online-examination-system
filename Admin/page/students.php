<?php include '../../Admin/page/dashboard.php'; ?>
 <section class="home-section" >
    <div class="ms-5 mt-5">
    <h2>Manage Student Lists</h2>
        <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Staus</th>
                    </tr> 
                </thead>
                <tbody>
                    <?php
                     
                        $sql = "SELECT id,name,email,type FROM tbl_register WHERE type='Student'";
                        $query=mysqli_query($conn,$sql);
                        if ($query->num_rows > 0) {
                        while($data=mysqli_fetch_array($query)){
                            echo "<tr>
                            <td>$data[id]</td>
                            <td>$data[name]</td>
                            <td>$data[email]</td>
                            <td>$data[type]</td>
                            <td class='ms-5'>
                            <button class='btn btn-primary'>Update</button>
                            <button class='btn btn-danger'><a href='./delete.php?id=$data[id]'>DELETE</button>
                            </td>
                            </tr>";
                            
                        }
                        }
                    ?>
                </tbody>
        </table>
                     
    </div>
</section>
   
 
