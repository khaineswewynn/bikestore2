<?php
include_once 'includes/db.php';
class Brand{
    private $dbconnection,$statement;
    public function fetchAllBrands()
    {
        //db connection
        $this->dbconnection=Connection::connect();
        $sql="select * from brands";
        //sql string to sql statement
        $this->statement=$this->dbconnection->prepare($sql);
        if($this->statement->execute())
        {
            return $this->statement->fetchAll(PDO::FETCH_ASSOC);
        }

        return null;
    }
    function createBrand($bname)
    {
        $this->dbconnection=Connection::connect();
        $sql="insert into brands(brand_name) values(?) ";
        $this->statement=$this->dbconnection->prepare($sql);
        $this->statement->bindParam(1,$bname);
        if($this->statement->execute())
            return true;
        else 
            return false;

    }

    function deleteBrand($id)
    {
        //db connection
        $this->dbconnection=Connection::connect();
        $sql="delete from brands where brand_id=?";
        //sql string to sql statement
        $this->statement=$this->dbconnection->prepare($sql);
        $this->statement->bindParam(1,$id);
        if($this->statement->execute())
        {
            return true;
        }
        else{
            return false;
        }

       
    }

    function search($brand)
    {
        $this->dbconnection=Connection::connect();
        $sql="select * from brands where brand_name like ?";
        //sql string to sql statement
        $this->statement=$this->dbconnection->prepare($sql);
        $this->statement->bindParam(1,$brand);
        if($this->statement->execute())
        {
            return $this->statement->fetchAll(PDO::FETCH_ASSOC);
        }

        return null;

    }
}

?>