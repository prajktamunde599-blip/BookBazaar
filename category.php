<!--         web1.php           -->

<?php
include_once('header.php');
include('hms/include/config.php');
?>
<!-- /header  -->

<div class='inner-header' >
    <div class="container">
      <div class="inner-header-text" >

        <?php 
        $editid=$_GET['editid'];
        $query1=mysqli_query($con,"select * from category where id='$editid'"); 
        $result=mysqli_fetch_array($query1);
        $catname=$result['catname'];
        $catslug=$result['catslug'];
        ?>
      </div>
    </div>
</div>

<section class="category-header mt-5">
  <div class="container">
    <br>
    <h1><?php echo $catname;?></h1>
  </div>
</section>


<!-- first category webpage -->
<section class="container my-5">
  <div class="row row-cols-1 row-cols-md-5 g-4 justify-content-center">

 <?php
             
$sql=mysqli_query($con,"select * from product where procat='$catslug' LIMIT 5");


while($row=mysqli_fetch_array($sql))
{ 
?>    <div class="col" style="margin-top: 10px;">
      <div class="book-card">
        <div class='img_of_category'> 
          <img src='hms/images/<?php echo $row['proimg'];?>' alt='proimg' height="180" width="150">
          <br><br>
          <p class='product_name'><?php echo $row['proname'];?><br>
            <p><?php echo $row['Author'];?></p>
            <span class='main_price'><b> &#8377;<?php echo $row['proprice'];?></b></span>
            <br>
             
                                       <a href="product.php?editid=<?php echo $row['id'];?>"><button  class="btn btn-maroon">View Details</button></a>
                                      </form>
            
          </p>
        </div>
        </div>
</div>
 <?php } ?>
</div>
</section>

<!-- Footer -->
<?php
include_once('footer.php');
?>