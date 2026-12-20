<?php
    //search_product.php
     require_once 'config/Database.php';
     if(isset($_GET['submit']))
        {
            $search=$_GET['search'];
            $sql="SELECT * FROM product WHERE product_name LIKE '%$search%'";
            $result=$conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table border='1' style='border-collapse: collapse;'>";
                echo "<thead>";
                echo "<tr>";
                echo "<th>Id</th>-<th>Product Name</th>-<th>Description</th>-<th>Price</th>-<th>Image</th>-<th>Action</th>";
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["product_name"] . "</td>";
                    echo "<td>" . $row["descriptions"] . "</td>";
                    echo "<td>" . $row["price"] . "</td>";
                    echo "<td><img src='uploads/" . $row["image"] . "' alt='Product Image' style='width: 100px; height: auto;'></td>";
                    echo "<td><button class='btn btn-primary'><a href='edit_product.php?id=" . $row["id"] . "'>Edit</a></button></td>";
                    echo "<td><button class='btn btn-danger'><a href='delete_product.php?id=" . $row["id"] . "' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a></button></td>";

                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "0 results";
            }
        }
?>

<form method="get" enctype="multipart/form-data">
<label for="search">Search Product:</label>
<input type="text" id="search" name="search" placeholder="Enter product name...">
<input type="submit" name="submit" value="search">
</form>