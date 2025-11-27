<?php

include_once "controllers/brand-controller.php";
 $brand_controller=new BrandController();
 $brands=$brand_controller->getBrands();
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
    
}
?>
<?php
include_once "layout/header.php";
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
                    <label for="" class="form-label">Enter Product Name</label>
                    <input type="text" name="product" id="" class="form-control">
                </div>
                <div class="mt-2">
                    <label for="" class="form-label">Select Brand</label>
                    <select name="brand" id="" class="form-control">
                        <option value="">Choose brand..</option>
                        <?php
                        for($index=0;$index<sizeof($brands);$index++)
                        {
                            echo "<option value=".$brands[$index]['brand_id'].">".$brands[$index]['brand_name']."</option>";
                        }
                        ?>
                    </select>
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