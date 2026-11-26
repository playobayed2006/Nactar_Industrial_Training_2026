<?php 
include 'header.php';
include 'sidebar.php';
include 'top-header.php';
?>


            <!-- Form Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4 justify-content-center">
                    <div class="col-sm-12 col-xl-8">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Your Profile</h6>
                            <form action="" method="post">
                                <div class="mb-3">
                                    <label class="form-label" name="pname">Name</label>
                                    <input type="text" class="form-control" placeholder="Enter your name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" name="pdes">Designation</label>
                                    <input type="text" class="form-control"  placeholder="Enter your Designation">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" name="pdes">Image</label>
                                    <input type="file" class="form-control" name="pfile">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" name="pdes">Facebook</label>
                                    <input type="text" class="form-control"  placeholder="Enter your Facebook">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" name="pdes">Twitter</label>
                                    <input type="text" class="form-control"  placeholder="Enter your Twitter">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" name="pdes">LinkedIn</label>
                                    <input type="text" class="form-control"  placeholder="Enter your LinkedIn">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" name="pdes">Substack</label>
                                    <input type="text" class="form-control"  placeholder="Enter your Substack">
                                </div>
 
                                <button type="submit"  class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>
       
                   
                    
                    
                    
            
                </div>
            </div>
            <!-- Form End -->


            <?php 
                include 'footer.php';
            ?>