<?php
include('includes/dbconnection.php');
if(isset($_GET['deleteid']))
{
  $id = $_GET['deleteid'];
  $sql = "DELETE FROM tblpharmacist WHERE ID = $id";
  if(mysqli_query($con, $sql))
  {
    echo "<script>
      alert('Deleted');
    </script>";
  }
  else
  {
    echo mysqli_error($con);
  }
}
?>
