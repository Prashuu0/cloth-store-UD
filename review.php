<?php

include "db.php";

$product=$_GET['product'];

?>

<form method="POST">

<select name="rating">

<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>

</select>

<textarea name="review"></textarea>

<button name="submit">Submit Review</button>

</form>