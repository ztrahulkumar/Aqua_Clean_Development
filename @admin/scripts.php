<!-- JavaScript Libraries -->
<!-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://www.jquery-az.com/jquery/js/multiselect-checkbox/jquery.multiselect.js"></script>
<script src="https://code.jquery.com/jquery-4.0.0.min.js"
    integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>

<!-- CK editor -->
<!-- <script src="https://cdn.ckeditor.com/4.19.0/standard-all/ckeditor.js"></script> -->
<!-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script> -->
<!-- <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>  -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<!-- <script src="ckeditor5/ckeditor5.js"></script> -->
<!-- <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script> -->


<!-- Template Javascript -->
<script src="<?php echo $site_url;?>admin/js/main.js?var=<?php echo time();?>"></script>
<script>
setTimeout(function() {
    $('.msg').fadeOut('fast');
}, 5000);

$(document).on("input", ".phone", function() {
    this.value = this.value.replace(/[^\d\.\-]/g, '').replace(/[^\w\s]/gi, '');
});

var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
})
</script>

<script>
ClassicEditor
    .create(document.querySelector('#editor'))
//.catch(error => console.error(error));

ClassicEditor
    .create(document.querySelector('#editor1'))
//.catch(error => console.error(error));

ClassicEditor
    .create(document.querySelector('#editor2'))
//.catch(error => console.error(error));

ClassicEditor
    .create(document.querySelector('#editor3'))
//.catch(error => console.error(error));

ClassicEditor
    .create(document.querySelector('#editor4'))
//.catch(error => console.error(error));
</script>

<script type="text/javascript">
$(document).ready(function() {
    $('select[multiple]').multiselect({
        placeholder: 'Select options'
    });

    //ACTIVE CLASS IN MENU
    $("#sidemenu a").click(function(e) {
        var link = $(this);
        var item = link.parent(".menu-item");
        if (item.hasClass("active")) {
            item.removeClass("active").children("a").removeClass("active");
        } else {
            item.addClass("active").children("a").addClass("active");
        }
        if (item.children(".dropdown").length > 0) {
            var href = link.attr("href");
            link.attr("href", "javascript:void(0)");
            setTimeout(function() {
                link.attr("href", href);
            }, 300);
            e.preventDefault();
        }
    }).each(function() {
        var link = $(this);
        if (link.get(0).href === location.href) {
            link.addClass("active").parents(".menu-item").addClass("active");
            return false;
        }
    });

});
</script>
<?php $_SESSION['msg']='';?>