<?php

include_once 'controllers/brand-controller.php';

$brand=$_POST['brand'];
$brandcontroller=new BrandController();
$result=$brandcontroller->search($brand);
$output="";
foreach($result as $brand)
{
    $output .="<tr id=".$brand['brand_id'].">";
    $output.="<td>".$brand['brand_id']."</td>";
    $output.="<td>".$brand['brand_name']."</td>";
    $output.="<td><button class='btn btn-danger btn-delete'>Delete</button></td>";
    $output .="</tr>";
}
echo $output;
?>