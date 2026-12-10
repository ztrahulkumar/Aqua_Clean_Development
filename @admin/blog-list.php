<?php
include('header.php');
include_once('paging.php');

$page = 1;
$limit = 20; // Set Limit according to you 1 - 5 -10
$start = 0;
if (isset($_GET['page']) && $_GET['page'] != "") {
    $page = $_GET['page'];
    if (!is_numeric($page)) {
        $page = 1;
    }
}
$start = ($page - 1) * $limit;
$i = ($page - 1) * $limit + 1;

$QryCrs = mysqli_query($conn, "select id from blog where status=0");
$paging = mysqli_num_rows($QryCrs);
?>
<?php
if (isset($_POST['search'])) {
    if ($_POST['course'] != '') {
        $where = $where . " AND (name like '%" . $_POST['course'] . "%')";
    }

    $query = mysqli_query($conn, "select * from blog where status=0 " . $where . " Order by id desc");
} else {
    $query = mysqli_query($conn, "select * from blog where status=0 Order by id desc limit $start, $limit");
}
$count = mysqli_num_rows($query);
?>

<!-- Blog Start -->
<div class="container-fluid pt-4">
    <div class="clearfix mb-2">
        <span class="badge bg-info text-dark p-2">Total Blogs (<?php echo $paging; ?>)</span>
        <a href="<?php echo $site_url; ?>admin/blog.php" class="btn btn-primary float-end"><i class="fas fa-plus"></i> Add Blog</a>
    </div>
    <!-- <div class="row mb-3">
        <h5>Apply Filters <?php if (isset($_POST['search'])) {
                                echo '(' . $count . ')';
                            } ?></h5>
        <div class="col-12">
            <form class="row g-3" method="POST" enctype="multipart/form-data">
                <div class="col-md-3 col-sm-4 col-auto">
                    <select class="form-control bg-white" name="course">
                        <option value="">---Select Blog---</option>
                        <?php
                        $QryCoursee = mysqli_query($conn, "select * from course where status=0 order by name asc");
                        while ($CourseDataa = mysqli_fetch_array($QryCoursee)) {
                        ?>
                            <option value="<?php echo $CourseDataa['name']; ?>" <?php if ($CourseDataa['name'] == $_POST['course']) {
                                                                                    echo 'selected';
                                                                                } ?>><?php echo $CourseDataa['name']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3 col-sm-4 col-auto">
                    <button type="submit" name="search" class="btn btn-primary">Search</button>
                    <a href="<?php echo $site_url; ?>admin/blog-list.php" style="color: red !important; text-decoration: underline;"><i class="fa fa-times-circle"></i> Reset</a>
                </div>
            </form>

        </div>
    </div> -->
    <div class="row" style="min-height: 60vh;">
        <div class="col-12">
            <div class="bg-light rounded p-4">
                <h5 class="mb-4">Blog List</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">S.No.</th>
                                <th scope="col">Created</th>
                                <th scope="col" style="min-width: 150px;">Title</th>
                                <!-- <th scope="col" style="min-width: 150px;">Slug</th> -->
                                <th scope="col" style="min-width: 150px;">Image</th>
                                <th scope="col">SubHeading</th>
                                <th scope="col">Publish</th>
                                <th scope="col" style="min-width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($count > 0) {
                                while ($data = mysqli_fetch_array($query)) {
                            ?>
                                    <tr>
                                        <td scope="row"><?php echo  $i; ?></td>
                                        <td><?php echo date('d-m-Y H:i:s',strtotime($data['created'])); ?></td>
                                        <td><?php echo $data['title']; ?></td>
                                        <!-- <td><?php echo $data['slug']; ?></td> -->
                                        <td>
                                            <?php if($data['image']!=''){ ?>
                                                <img src="<?php echo $site_url;?>assets/blog/<?php echo $data['image'];?>" height="165px" width="275px" alt="image">
                                            <?php }else{ ?>
                                                <img src="<?php echo $site_url;?>assets/blog/no-image.jpg" height="165px" width="275px" alt="image">
                                            <?php } ?>
                                        </td>
                                        <!-- <td><?php echo substr($data['content'], 0, 160) . '.....'; ?> </td> -->
                                         <td><?php echo $data['content']; ?> </td>
                                         <td>
                                            <div class="form-check form-switch">
                                                <input type="checkbox" data-id="<?php echo $data['id'];?>"
                                                    class="publish_blog form-check-input"
                                                    <?php if($data['publish']==1){ echo 'checked';}?>>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="<?php echo $site_url; ?>admin/blog.php?data=<?php echo urlencode(base64_encode($data['id'])); ?>"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i
                                                    class="fa fa-edit"></i></a>
                                            <a href="<?php echo $site_url; ?>blog/<?php echo $data['slug'];?>" class="mx-2" target="_blank">
                                                <i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                <?php $i++;
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="8" align="center"><strong>No Record</strong></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <br>
                <?php if (!isset($_POST['search'])) {
                    echo pagi($limit, $page, "?page=", $paging);
                } ?>
            </div>
        </div>
    </div>
</div>
<!-- Blog End -->
<!-- footer Start -->
<?php include_once('footer.php') ?>
<!-- footer End -->

<script>
    // $('.user_status').click(function() {
    //     var id = $(this).attr('data-id');
    //     if ($(this).is(':checked')) {
    //         var status = 0;
    //     } else {
    //         var status = 1;
    //     }
    //     var datastring = 'id=' + id + '&status=' + status + '&action=user_status';
    //     $.ajax({
    //         type: "POST",
    //         url: "../ajaxfiles/admin",
    //         data: datastring,
    //         success: function(data) {}
    //     });
    // });

     $(document).ready(function() {
        $(".publish_blog").click(function(){
          var id = $(this).attr('data-id');
          if($(this).is(':checked')){
            var status= 1;
          }else{
            var status= 0;
          }
          var datastring = 'id='+id+'&status='+status+'&action=publish_blog_status';
          //alert(datastring);
          $.ajax({
                type: "POST",
                url: "<?php echo $site_url;?>admin/ajaxfiles/admin.php",
                data: datastring,
                    success: function(data){
                        //alert(data);
                }
            });
        });
    });
</script>