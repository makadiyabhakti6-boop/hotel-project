<?php
$conn = mysqli_connect("localhost","root","","hotel_website",3307);

if(!$conn){
    die("Database Connection Failed");
}

/* INSERT CATEGORY */
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $parent_id = $_POST['parent_id'];

    if($parent_id == ""){
        $parent_id = NULL;
    }

    $sql = "INSERT INTO categories(name,parent_id) VALUES('$name',$parent_id)";
    mysqli_query($conn,$sql);

    echo "<p style='color:green;'>Category Added Successfully</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Category</title>
</head>

<body>

<h2>Add Category</h2>

<form method="post">

<label>Category Name</label><br>
<input type="text" name="name" required><br><br>

<label>Parent Category</label><br>
<select name="parent_id">
<option value="">Main Category</option>

<?php

$result = mysqli_query($conn,"SELECT * FROM categories");

while($row = mysqli_fetch_assoc($result)){

echo "<option value='".$row['id']."'>".$row['name']."</option>";

}

?>

</select>

<br><br>

<button type="submit" name="submit">Add Category</button>

</form>

</body>
</html>
```
