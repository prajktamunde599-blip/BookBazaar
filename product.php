<!--header-->
<?php
   include_once('header.php');
   include_once('hms/include/config.php');
 ?>

<div class='inner-header' >
    <div class="container">
      <div class="inner-header-text" >

        <?php 
          $editid=$_GET['editid'];
          $query1=mysqli_query($con,"select * from product where id='$editid'"); 
          if ($query1 && mysqli_num_rows($query1) > 0) { // Check for valid result set and rows
              $result = mysqli_fetch_array($query1);
              $proname = $result['proname'];
          } else {
              // Handle the case where no category is found or the query returned null
              echo "No category found with ID: " . $editid;
              exit();
          }
        ?>
      </div>
    </div>
</div>

<!-- Product Detail Section -->
<section class="container product-section">
  <div class="row align-items-center" style="margin-top: 120px;">
    <?php
             
$sql=mysqli_query($con,"select * from product where id='$editid'");


while($row=mysqli_fetch_array($sql))
{ 
?> 
    <div class="col-md-5 text-center">
      <img src="hms/images/<?php echo $row['proimg'];?>" alt="Ikigai Book" class="book-img">
    </div>
    <div class="col-md-7">
      <h2 class="product-title"><?php echo $row['proname'];?></h2>
      <p class="lead"><?php echo $row['Author'];?></p>
      <h4 class="text-success"><?php echo $row['proprice'];?></h4>
      <p><?php echo $row['prodesc'];?></p>
      <p><strong>Category:</strong><?php echo $row['procat'];?></p>
      <p><strong>Pages:</strong> <?php echo $row['pages'];?>| <strong>Publisher:</strong> <?php echo $row['publisher'];?></p>

      <div class="d-flex gap-3">
        <form class="form-submit">
                                       <input type="hidden" class="pname" value="<?php echo $row['proname'];?>">
                                        <input type="hidden" class="pprice" value="<?php echo $row['proprice'];?>">
                                        <input type="hidden" class="pimage" value="<?php echo $row['proimg'];?>">
                                        <input type="hidden" class="pcode" value="<?php echo $row['id'];?>">

        <div class="d-flex gap-3">
        <button class="btn btn-maroon" id="addItem" style="margin:10px">Add to Cart</button>
        <div class="alert-message"></div>
        <a href="checkout.php" class="btn btn-success" id="buyItem" style="margin:10px">Buy Now</a>
        </div>
        </form>
      </div>
    </div>
     <?php } ?>
  </div>
</section>

<!--script-->
<script>
  $(document).ready(function(){
 $(document).on('click','#addItem',function(e){
e.preventDefault();
var form=$(this).closest(".form-submit");
var pcode=form.find('.pcode').val();
var pname=form.find('.pname').val();
var pimage=form.find('.pimage').val();

var pprice=form.find('.pprice').val();
//var $this = $(this);
var alertmsg=form.find('.alert-message');
$.ajax({
url:'action.php',
method:'post',
data:{pcode:pcode,pname:pname,pimage:pimage,pprice:pprice},
success:function(response){
  console.log(response);
  alertmsg.html(response);

  // $this.closest('.alert-message').html(response)
  //$(this).closest('.alert-message').html(response);
 //alertmsg.html(response);
  //window.scrollto(0,0);
  load_cart_item_number();
}
});

 });

  load_cart_item_number();
function load_cart_item_number(){
  $.ajax({
url:'action.php',
method:'get',
data:{cartItem:"cart_item"},
success:function(response){

  $("#cart-item").html(response);
  
}
});
}

  });
 
</script>


<!--footer-->
<?php
  include_once('footer.php');
?>
