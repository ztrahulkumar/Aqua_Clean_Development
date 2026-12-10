<?php
function pagi($Rpp=null, $page = null, $url=null, $count=null){
                              $adjacents = "2";
                             
                              $page = ($page == 0 ? 1 : $page);
                              $start = ($page - 1) * $Rpp;
                             
                              $prev = $page - 1;
                              $next = $page + 1;
                              $lastpage = ceil($count/$Rpp);
                              $lpm1 = $lastpage - 1;
                             
                              $pagination = "";
                              if($lastpage > 1)
                              {
                              $pagination .= "<nav aria-label='Page navigation' class='d-flex justify-content-center'><ul class='pagination pagination-md'>";
                              if ($lastpage < 7 + ($adjacents * 2))
                              {
                              for ($counter = 1; $counter <= $lastpage; $counter++)
                              {
                              if ($counter == $page)
                              $pagination.= "<li class='page-item active text-white'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              else
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              }
                              }
                              elseif($lastpage > 5 + ($adjacents * 2))
                              {
                              if($page < 1 + ($adjacents * 2))
                              {
                              for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++)
                              {
                              if ($counter == $page)
                              $pagination.= "<li class='page-item active text-white'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              else
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              }
                              $pagination.= "<li>...</li>";
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$lpm1'>$lpm1</a></li>";
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$lastpage'>$lastpage</a></li>";
                              }
                              elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
                              {
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}1'>1</a></li>";
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}2'>2</a></li>";
                              $pagination.= "<li>...</li>";
                              for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
                              {
                              if ($counter == $page)
                              $pagination.= "<li class='page-item active text-white'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              else
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              }
                              $pagination.= "<li>...</li>";
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$lpm1'>$lpm1</a></li>";
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$lastpage'>$lastpage</a></li>";
                              }
                              else
                              {
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}1'>1</a></li>";
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}2'>2</a></li>";
                              $pagination.= "<li>...</li>";
                              for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)
                              {
                              if ($counter == $page)
                              $pagination.= "<li class='page-item active text-white'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              else
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$counter'>$counter</a></li>";
                              }
                              }
                              }
                             
                              if ($page < $counter - 1){
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$next'>></a></li>";
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}$lastpage'>>></a></li>";
                              }else{
                              $pagination.= "<li class='page-item'><a class='page-link' href='{$url}1'><<</a></li>";
                               //$pagination.= "<span class='current'>Next</span>";
                               //$pagination.= "<span class='current'>Last</span>";
                              }
                              $pagination.= "</ul></nav>";
                              $pagination .= "<div align='center' class='pag-cnt'>Page $page of $lastpage</div>\n";
                              }
                              return $pagination;
               }
?>