<?php 
    session_start();
    include('../../includes/config.php');
    $action = mysqli_real_escape_string($conn,$_POST['action']);
    if($action=='publish_blog_status'){
        if($_POST['id']!=''){
            $qry = mysqli_query($conn,"update blog set publish='".$_POST['status']."' where id='".$_POST['id']."'");
        }
    }

    if($action=='view_more_blogs'){
        $limit = $_POST['limit'];
        $start = $_POST['start'];
        $QryBlog = mysqli_query($conn, "SELECT * FROM blog where publish=1 and status=0 order by id desc limit $start, $limit");
            while ($BlogData = mysqli_fetch_array($QryBlog)) {
                $blgdata[] = '<div class="col-lg-4 col-md-6 py-4">
                        <div class="cblog-card">
                            <div class="cblog-img">
                                <a href="'.$site_url.'blog/'.$BlogData["slug"].'">
                                    <img src="'.$site_url.'assets/blog/'.$BlogData["image"].'" alt="">
                                </a>
                            </div>
                            <div class="cblog-content">
                                <div class="cblog-tags">
                                    <span class="cblog-tag cblog-tag-news">Challenges</span>
                                    <span class="cblog-tag cblog-tag-inspo">Solution Provided </span>
                                </div>
                                <h6>'.$BlogData["title"].'</h6>
                                <p>'.$BlogData["content"].'</p>
                                <div class="cblog-author">
                                    <div class="cblog-avatar"></div>
                                    <div>
                                        <strong>Auxai</strong><br>
                                        Updated on : '.date("M d, Y", strtotime($BlogData["created"])).'
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>';
            }

            $response = array(
                'resp'	=>	'success',
                'blogData'	=>	$blgdata,
                'message'	=>	'Successfully.'
            );
            echo json_encode( $response );exit;
    }
?>