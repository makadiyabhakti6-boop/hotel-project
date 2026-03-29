```php
<?php

$conn = mysqli_connect("localhost","root","","hotel_website",3307);

if(!$conn){
    die("Connection Failed");
}

/* INSERT FOOD ITEM */
if(isset($_POST['submit'])){

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];
$category_id = $_POST['category_id'];

$sql = "INSERT INTO menu_items(name,price,description,category_id)
VALUES('$name','$price','$description','$category_id')";

mysqli_query($conn,$sql);

echo "<p style='color:green;'>Food Item Added Successfully</p>";

}

?>

<h2>Add Food Item</h2>

<form method="post">

Food Name<br>
<input type="text" name="name" required><br><br>

Price<br>
<input type="number" name="price" required><br><br>

Description<br>
<textarea name="description"></textarea><br><br>

Select Category<br>
<select name="category_id">

<?php

$result = mysqli_query($conn,"SELECT * FROM categories");

while($row = mysqli_fetch_assoc($result)){

echo "<option value='".$row['id']."'>".$row['name']."</option>";

}

?>

</select>

<br><br>

<button type="submit" name="submit">Add Food</button>

</form>
```
