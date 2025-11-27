<?php
include_once "layout/header.php";
include_once "controllers/brand-controller.php";
$brand_controller=new BrandController();
$brands=$brand_controller->getBrands();
//var_dump($brands);
?>

<div class="container">
<div class="row">
    <div class="col-md-2">
        <a href="create-brand.php" class="btn btn-primary">Add New Brand</a>
    </div>
    <div class="col md-4">
        <input type="text" name="" id="search-brand" class="form-control">
    </div>
    <div class="col-md-2">
        <button class="btn btn-dark" id="btn-search">Search</button>
    </div>
</div>
<div class="row">
    <div class="col-md-2">

    </div>
    <div class="col-md-8">
        <table class="table">
   <thead>
    <tr>
        <th>No</th>
        <th>Name</th>
    </tr>
   </thead>
   <tbody id='tbody'>
    <?php
    $count=1;
    for($index=0;$index<sizeof(($brands));$index++)
    {
        echo "<tr id=".$brands[$index]['brand_id'].">";
        echo "<td>".$count++."</td>";
        echo "<td>".$brands[$index]['brand_name']."</td>";
        echo "<td><button class='btn btn-danger btn-delete'>Delete</button></td>";
        echo "</tr>";
    }
    ?>
   </tbody>
</table>
    </div>

</div>
</div>

<?php
include_once "layout/footer.php";
?>