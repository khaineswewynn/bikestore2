<?php
include_once 'models/brands.php';
class BrandController{
private $brand;

function __construct()
{
    $this->brand=new Brand();
}

function getBrands()
{
    $brands=$this->brand->fetchAllBrands();
    return $brands;
}
function addBrand($brand_name)
{
    $status=$this->brand->createBrand($brand_name);
    return $status;
}

function deleteBrand($id)
{
    $status=$this->brand->deleteBrand($id);
    return $status;
}

function search($brand)
{
    $result=$this->brand->search($brand);
    return $result;
}
}

?>