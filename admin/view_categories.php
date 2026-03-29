```php
<?php

$conn = mysqli_connect("localhost","root","","hotel_website",3307);

function showCategories($parent_id = NULL, $space = 0){

global $conn;

if($parent_id == NULL){
$query = "SELECT * FROM categories WHERE parent_id IS NULL";
}else{
$query = "SELECT * FROM categories WHERE parent_id = $parent_id";
}

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

echo str_repeat("&nbsp;&nbsp;&nbsp;&nbsp;", $space);
echo "- ".$row['name']."<br>";

showCategories($row['id'], $space + 1);

}

}

?>

<h2>Menu Categories</h2>

<?php
showCategories();
?>
```
