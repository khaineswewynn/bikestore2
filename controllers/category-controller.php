<?php
include_once 'models/categories.php';
class CategoryController{
    private $category;
    public function __construct()
    {
        $this->category=new Category();
    }
    public function getCategories()
    {

    }
}

?>