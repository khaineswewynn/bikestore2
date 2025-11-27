<?php
include_once 'controllers/brand-controller.php';
$id=$_POST['brandid'];

$brand_controller=new BrandController();
$status=$brand_controller->deleteBrand($id);

if($status)
{
    echo "success";
}else
{
    echo "fail";
}


?>