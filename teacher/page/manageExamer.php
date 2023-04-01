<?php include '../../teacher/page/t_homepage.php'; ?>
<section class="home-section" style="margin-top: 150px;">
    <div class="home-content">
        <!-- <siv class="student__list"> -->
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
                     
                        $sql = "SELECT exam_id,course_id,time_limit,exam_title,exam_description FROM tbl_addexam";
                        $query=mysqli_query($conn,$sql);
                        if ($query->num_rows > 0) {
                        while($data=mysqli_fetch_array($query)){
                            echo "<tr>
                            <td>$data[exam_id]</td>
                            <td>$data[course_id]</td>
                            <td>$data[time_limit]</td>
                            <td>$data[exam_title]</td>
                            <td>$data[exam_description]</td>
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