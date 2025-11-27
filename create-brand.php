<?php

include_once "controllers/brand-controller.php";
if(isset($_POST['submit']))
{
    $error_status=false;
    if(!empty($_POST['brand']))
    {
        $brand_name=$_POST['brand'];
    }
    else{
        $brand_error="Please enter brand name";
        $error_status=true;
    }
    if(!$error_status)
    {
        $brand_controller=new BrandController();
        $status=$brand_controller->addBrand($brand_name);
        if($status)
            header("location:brand.php");
    }
}
?>
<?php
include_once "layout/navbar.php";
?>
<div class="container">
    <div class="row">
        <div class="col-md-2">
            <a href="brand.php" class="btn btn-dark">Back</a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2">

        </div>
        <div class="col-md-8">
            <form action="" method="post">
                <div class="mt-2">
                    <label for="" class="form-label">Enter Brand Name</label>
                    <input type="text" name="brand" id="" class="form-control">
                </div>
                <div class="mt-2">
                    <button class="btn btn-primary" name="submit">Submit</button>
                    
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include_once "layout/footer.php";
?>