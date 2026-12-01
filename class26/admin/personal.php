<?php 
session_start();
include '../dbconnection.php';
include 'header.php';
include 'sidebar.php';
include 'top-header.php';
?>


            <!-- Form Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4 justify-content-center">
                    <div class="col-sm-12 col-xl-8">

<?php 
if(isset($_POST['save'])){
    $pname = $_POST['pname'];
    $pdes = $_POST['pdes'];
    $pface = $_POST['pface'];
    $ptwit = $_POST['ptwit'];
    $plink = $_POST['plink'];
    $psubs = $_POST['psubs'];

    $pname = $conn->real_escape_string($pname);
    $pdes = $conn->real_escape_string($pdes);
    $pface = $conn->real_escape_string($pface);
    $ptwit = $conn->real_escape_string($ptwit);
    $plink = $conn->real_escape_string($plink);
    $psubs = $conn->real_escape_string($psubs);
    
    $pimage_name = $_FILES['pimage']['name']; echo '<br>';
    $pimage_size = $_FILES['pimage']['size']; echo '<br>';
    $pimage_tmp = $_FILES['pimage']['tmp_name']; echo '<br>';

    $upload_img = 'upload/'.$pimage_name;

    $pstatus = "active";
    $pslug = uniqid();

    $pdata_query = "insert into cv_personal(ps_name,ps_des,ps_img,ps_furl,ps_turl,ps_lurl,ps_surl,ps_status,ps_slug)
    values('$pname','$pdes','$upload_img', '$pface','$ptwit','$plink','$psubs','$pstatus','$pslug')";

    $presult = $conn->query($pdata_query);

    if($presult){
        
        move_uploaded_file($pimage_tmp,$upload_img);
        echo '<div class="alert alert-primary" role="alert">
            Successfully Saved!
        </div>';
    } else{
        echo 'not successceed!';
    }

    
}

?>


                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Your Profile</h6>
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label" >Name</label>
                                    <input type="text" name="pname" class="form-control" placeholder="Enter your name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" >Designation</label>
                                    <input type="text" name="pdes" class="form-control"  placeholder="Enter your Designation">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Image</label>
                                    <input type="file" name="pimage" class="form-control" name="pfile">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Facebook</label>
                                    <input type="text" name="pface" class="form-control"  placeholder="Enter your Facebook">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Twitter</label>
                                    <input type="text" name="ptwit" class="form-control"  placeholder="Enter your Twitter">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >LinkedIn</label>
                                    <input type="text" name="plink" class="form-control"  placeholder="Enter your LinkedIn">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Substack</label>
                                    <input type="text" name="psubs" class="form-control"  placeholder="Enter your Substack">
                                </div>
 
                                <button type="submit" name="save"  class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>
       
                   <br><hr>


                    
                    <div class="row g-4 justify-content-center">
                        <div class="col-sm-12 col-xl-12">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                    <?php 

                        $psql = "select * from cv_personal";
                        $presult = $conn->query($psql);

                        while($prows = $presult->fetch_assoc()){
                    ?>
                                    <tr>
                                        <th><img src="<?php echo $prows['ps_img']; ?>" width="60px" height="60px" alt=""></th>
                                        <td><?php echo $prows['ps_name']; ?></td>
                                        <td><?php echo $prows['ps_des']; ?></td>
                                        <td><?php echo $prows['ps_status']; ?></td>
                                    </tr>
                    <?php
                        }
                    ?>

                        
                                </tbody>
                            </table>
                        </div>      
                    </div>
            
                </div>
            </div>
            <!-- Form End -->


            <?php 
                include 'footer.php';
            ?>