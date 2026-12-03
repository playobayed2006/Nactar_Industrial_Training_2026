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
    $aname = $_POST['aname'];
    $ades = $_POST['ades'];
    $adeg = $_POST['adeg'];
    $aphone = $_POST['aphone'];
    $aaddress = $_POST['aaddress'];
    $abirth = $_POST['abirth'];
    $aexp = $_POST['aexp'];
    $aemail = $_POST['aemail'];
    $afreelance = $_POST['afreelance'];

    $aname = $conn->real_escape_string($aname);
    $ades = $conn->real_escape_string($ades);
    $adeg = $conn->real_escape_string($adeg);
    $aphone = $conn->real_escape_string($aphone);
    $aaddress = $conn->real_escape_string($aaddress);
    $abirth = $conn->real_escape_string($abirth);
    $aexp = $conn->real_escape_string($aexp);
    $aemail = $conn->real_escape_string($aemail);
    $afreelance = $conn->real_escape_string($afreelance);

    

    $astatus = "active";
    $aslug = uniqid();

    $adata_query = "insert into cv_about(a_name,a_description,a_degree,a_phone,a_address,a_birth,a_experience,a_email,a_freelance,a_status,a_slug)
    values('$aname','$ades','$adeg', '$aphone','$aaddress','$abirth','$aexp','$aemail','$afreelance','$astatus','$aslug')";

    $aresult = $conn->query($adata_query);

    if($aresult){
        
        echo '<div class="alert alert-primary" role="alert">
            Successfully Saved!
        </div>';
    } else{
        echo 'not successceed!';
    }

    
}

?>


                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">About Section</h6>
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label" >Name</label>
                                    <input type="text" name="aname" class="form-control" placeholder="Enter your name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" >Description</label>
                                    <textarea class="form-control" name="ades" placeholder="Enter your description" style="height: 150px;"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Degree</label>
                                    <input type="text" name="adeg" class="form-control" placeholder="Enter your Degree">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Phone</label>
                                    <input type="text" name="aphone" class="form-control"  placeholder="Enter your Phone">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Address</label>
                                    <input type="text" name="aaddress" class="form-control"  placeholder="Enter your Address">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Birthday</label>
                                    <input type="text" name="abirth" class="form-control"  placeholder="Enter your Birthday">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Experience</label>
                                    <input type="text" name="aexp" class="form-control"  placeholder="Enter your Experience">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Email</label>
                                    <input type="text" name="aemail" class="form-control"  placeholder="Enter your Email">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" >Freelance</label>
                                    <input type="text" name="afreelance" class="form-control"  placeholder="Enter your Freelance">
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