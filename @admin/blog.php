<?php
session_start();
include('header.php');
include_once('paging.php');

 $blog_id = base64_decode($_GET['data']);

 if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn,trim($_POST['title']));
    $content = mysqli_real_escape_string($conn,trim($_POST['content']));
    $real_state = mysqli_real_escape_string($conn,trim($_POST['real_state']));
    $benefits = mysqli_real_escape_string($conn,trim($_POST['benefits']));
    $challenges = mysqli_real_escape_string($conn,trim($_POST['challenges']));
    $solutions = mysqli_real_escape_string($conn,trim($_POST['solutions']));
    $scope = mysqli_real_escape_string($conn,trim($_POST['scope']));

    if($real_state!='' && $benefits!='' && $challenges!='' && $solutions!='' && $scope){
        if($_FILES['image']['name'] != ''){
            $target = '../assets/blog/';
            $flname = $_FILES['image']['name'];
            $ext = pathinfo($flname, PATHINFO_EXTENSION);
            $rand=rand(10000,99999);
            $image =   md5($rand.$_FILES['image']['name'] ).".".$ext;
            $target1 = $target.$image;
            move_uploaded_file($_FILES['image']['tmp_name'], $target1 );
        }

        if($_POST['updated_id']!=''){
            if($_FILES['image']['name'] != '' ){
                $Qry = mysqli_query($conn,"update blog set title='".$title."',content='".$content."',real_state='".$real_state."',benefits='".$benefits."',challenges='".$challenges."',solutions='".$solutions."',scope='".$scope."',image='".mysqli_real_escape_string($conn,$image)."',updated='".$date."' where id='".$_POST['updated_id']."'");
            }else{
                $Qry = mysqli_query($conn,"update blog set title='".$title."',content='".$content."',real_state='".$real_state."',benefits='".$benefits."',challenges='".$challenges."',solutions='".$solutions."',scope='".$scope."',updated='".$date."' where id='".$_POST['updated_id']."'");
            }
            if($Qry ){
                $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Blog updated successfully! </div>';
            }else{
                $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
            }
        }else{
            $Qryslug = mysqli_query($conn,"select id from blog set slug LIKE '%".strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)))."%'");
            $numJ = mysqli_num_rows($Qryslug);
            if( $numJ> 0){
                $addN = $numJ+1;
                $slug= strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title))).'_'.$addN;
            }else{
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            }
            $Qry = mysqli_query($conn,"insert into blog set title='".$title."',slug='".mysqli_real_escape_string($conn,$slug)."',content='".$content."',real_state='".$real_state."',benefits='".$benefits."',challenges='".$challenges."',solutions='".$solutions."',scope='".$scope."',image='".mysqli_real_escape_string($conn,$image)."',created='".$date."'");
            if($Qry ){
                $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Blog added successfully! </div>';
            }else{
                $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
            }
        }
    }else{
        $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> All fields are required. Please fill all fields </div>';
    }
 }

 $QryBlg = mysqli_query($conn,"select * from blog where id='".$blog_id."' and status=0");
 $BlogData = mysqli_fetch_array($QryBlg);
?>

            <!-- Blog Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="clearfix mb-3 row">
        <div class="col-11">
            <a href="<?php echo $site_url; ?>admin/blog-list.php" class="btn btn-primary float-end"><i class="fas fa-plus"></i> Blog List</a>
        </div>
    </div>

    <style>
.ck-editor__editable {
    min-height: 200px;
}
</style>

         <div class="row rounded justify-content-center mx-0">
                    <div class="col-md-10 bg-light rounded p-4">
                    <h5 class="mb-4"><?php if($blog_id!=''){ echo 'Edit';}else{ echo "Add";}?> Blog</h5>
                    <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                        <form name="add_blog" id="add_blog" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <h5></h5>
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" required name="title" value="<?php echo $BlogData['title'];?>" class="form-control" id="title" aria-describedby="Title">
                            </div>
                            <!-- <div class="mb-3">
                                <label for="seo_title" class="form-label">Seo title</label>
                                <input type="text" value="<?php echo $BlogData['seo_title'];?>" name="seo_title" class="form-control" id="seo_title" aria-describedby="emailHelp">

                            </div>
                            <div class="mb-3">
                                <label for="seo_keyword" class="form-label">Seo keyword</label>
                                <input type="text" value="<?php echo $BlogData['seo_keyword'];?>" name="seo_keyword" class="form-control" id="seo_keyword" aria-describedby="emailHelp">

                            </div>
                            <div class="mb-3">
                                <label for="seo_description" class="form-label">Seo Description</label>
                                <textarea class="form-control" name="seo_description" id="seo_description" aria-label="With textarea"><?php echo $BlogData['seo_description'];?></textarea>
                            </div> -->
                            <div class="mb-3">
                                <label for="content" class="form-label">Sub Heading <span class="text-danger">*</span></label>
                                <textarea class="form-control" rows="4" required name="content" id="content" aria-label="With textarea"><?php echo trim($BlogData['content']);?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="real_state" class="form-label">Real Estate and construction company, UAE <span class="text-danger">*</span></label>
                                <textarea id="editor" name='real_state' class="editor"><?php echo $BlogData['real_state'];?></textarea>
                                <div id="editorError" class="error text-danger"></div>
                            </div>
                            <div class="mb-3">
                                <label for="benefits" class="form-label">Benefits and Value Delivered <span class="text-danger">*</span></label>
                                <textarea id="editor1" name='benefits' class="editor"><?php echo $BlogData['benefits'];?></textarea>
                                <div id="editorError1" class="error text-danger"></div>
                            </div>

                            <div class="mb-3">
                                <label for="challenges" class="form-label">Challenges <span class="text-danger">*</span></label>
                                <textarea id="editor2" name='challenges' class="editor"><?php echo $BlogData['challenges'];?></textarea>
                                <div id="editorError2" class="error text-danger"></div>
                            </div>

                            <div class="mb-3">
                                <label for="solutions" class="form-label">Auxai Solutions <span class="text-danger">*</span></label>
                                <textarea id="editor3" name='solutions' class="editor"><?php echo $BlogData['solutions'];?></textarea>
                                <div id="editorError3" class="error text-danger"></div>
                            </div>

                            <div class="mb-3">
                                <label for="scope" class="form-label">Project Scope <span class="text-danger">*</span></label>
                                <textarea id="editor4" name='scope' class="editor"><?php echo $BlogData['scope'];?></textarea>
                                <div id="editorError4" class="error text-danger"></div>
                            </div>

                            <?php if($BlogData['id']!=''){?>
                            <div class="mb-3">
                                <img src="<?php echo $site_url;?>assets/blog/<?php echo $BlogData['image'];?>" height="165px" width="275px" alt="image">
                            </div>
                            <?php } ?>
                            <div class="mb-3">
                                <label for="image" class="form-label">Upload Image <span class="text-danger">*</span></label>
                                <input class="form-control" type="file" id="image" name="image" accept="image/*">
                            </div>
                            
                            <div class="mb-3">
                            <input type="hidden" name="updated_id" value="<?php echo $BlogData['id'];?>"> 
                            <button type="submit" class="btn btn-success" name="submit"><?php if($blog_id!=''){ echo 'Update';}else{ echo "Add";}?></button>&nbsp;&nbsp;
                            <a href="<?php echo $site_url; ?>admin/blog-list.php"><button type="button" class="btn btn-danger" name="cancel"> Cancel</button></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Blog End -->


            <!-- footer Start -->
            <?php include_once('footer.php')?>

            <!-- <script>
                document.getElementById("add_blog").addEventListener("submit", function(e) {
                    let data = editor.getData().trim();

                    if (data === "") {
                        //document.getElementById("error").innerHTML = "Editor content is required";
                        alert('Editor content is required');
                        e.preventDefault();
                    }
                });
            </script> -->
            <!-- footer End -->
    