<!--header-->
<?php
  include_once('header.php');
  include_once('hms/include/config.php');
?>

<style>
  .btn-maroon {
      background-color: #800000;
      color: white;
      border: none;
    }
    .btn-maroon:hover {
      background-color: #660000;
    }
  </style>

<!-- Slider Section -->
<div class="main-slider">
  <div class="slider">

    <div>
      <div class="slider-img">
      <img src="IMG/slider3.jpg">  
      <div class="slider-text" align="center">
      <div class="container" id="slide">  
        <div class="col-md-8 textside position-relative">
            <div class="content text-center">
              <h3 class="mb-0">Welcome to BookBazaar!!</h3>
              <p class="mb-0">A World of Books at Your Fingertips...</p>
            </div>
        </div>      
      </div>
      </div>  
      </div>  <!-- img -->
    </div><!-- slider -->

    <div>
      <div class="slider-img ">
      <img src="IMG/slider2.jpeg">  
      <div class="slider-text" align="center">
      <div class="container" id="slide">  
        <div class="col-md-8 textside position-relative">
            <div class="content text-center">
               <h3 class="mb-0">New Arrivals</h3>
               <p class="mb-0">Explore the latest books across genres...</p>
           </div>
          </div>
      </div>
     </div>  
      </div>  <!-- img -->
    </div><!-- slider -->

     <div>
      <div class="slider-img ">
      <img src="IMG/slider1.jpeg">  
      <div class="slider-text" align="center">
      <div class="container" id="slide">  
        <div class="col-md-8 textside position-relative">
            <div class="content text-center">
              <h3 class="mb-0">Featured Authors</h3>
              <p class="mb-0">Find your next favorite writer today...</p></center>
            </div>
          </div>
      </div>
      </div>  
      </div>  <!-- img -->
    </div><!-- slider -->
  </div>
</div><!-- main-slider -->

<!--about us -->
<section id="About" class="about">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<div class="container p-4 rounded shadow" style="background-color:#fff0e6;"  id="About">
  <h3 class="text-center mb-3" style="color: maroon; font-size: bold; text-decoration: underline;">About us</h3>

<h4  style="color: maroon; text-align: left;padding: 20px;width: 50%;margin-right: ;">India’s largest online bookstore</h4>
<div>
  <img src="IMG/about.jpeg" style="float: right;" width="500px">
</div>
<p class="text-justify" style="text-align:left;padding: 20px; width: 50%;margin-right: auto;">The habit of reading opens the door for completely new universes which existed merely as tiny filaments in our dreams. With the transformed approach, BookChor brings you these unimaginable filaments of wonders to your doorsteps. We are a team of dedicated book enthusiasts creating a dream from 2015 and working to deliver the dream to every book lover in India. Through our journey we have developed an app to make the book purchase easy. We have held events all over the nation which witnessed a gathering of thousands of book lovers. We sell new books, old and used books, rare and limited editions, everything under a single platform. We also provide you with an opportunity to sell us books instead of letting them rot at the bottom of your bookshelf, in return for more books.
<br><br>
<a href="about.php" class="btn btn-maroon">Read More</a>
</p>

</div>
</section>


<!-- Book Categories Section -->
<section class="container my-5">
  <h3 class="text-center mb-4" style="color: #800000;">Browse by Categories</h3>
  <div class="row text-center g-4">

<?php
$sql=mysqli_query($con,"select * from category");
while($row=mysqli_fetch_array($sql))
{ 
?>
    <div class="col-6 col-md">
    <a href="category.php?editid=<?php echo $row['id'];?>">
      <div class="p-3 border rounded bg-white shadow-sm">
        <img src="hms/images/<?php echo $row['catimg']; ?>" alt="catimg" height="120" width="100" class="mb-2">
        <h6><?php echo $row['catname']; ?></h6>
      </div>
    </a>
    </div>
    <?php
  }
  ?>
</section>


<!-- Featured Books Section -->
<section class="container my-5">
  <h3 class="text-center mb-4" style="color: #800000;">Featured Products</h3>
  <div class="row row-cols-1 row-cols-md-5 g-4 justify-content-center">

  <?php
             
$sql=mysqli_query($con,"select * from product Limit 5 offset 25");


while($row=mysqli_fetch_array($sql))
{ 
?>    <div class="col">
      <div class="book-card">
        <div class='img_of_category'> 
          <img src='hms/images/<?php echo $row['proimg'];?>' alt='proimg' height="180" width="150">
          <br><br>
          <p class='product_name'><?php echo $row['proname'];?></p>
            <p><?php echo $row['Author'];?></p>
            <span class='main_price'><b> &#8377;<?php echo $row['proprice'];?></b></span>
            <br>
             
                                       <a href="product.php?editid=<?php echo $row['id'];?>"><button  class="btn btn-maroon">View Details</button></a>
                                                                              <div class="alert-message"></div>

                                      </form>
            
          </p>
        </div>
        </div>
      </div>
 <?php } ?>
   <div class="text-center mt-4">
  <a href="all-books.php" class="btn btn-maroon px-4">View All Books</a>
</div>
</div>
</section>


<!-- Contact Us Section -->
<section class="container my-5">
  <div class="p-4 rounded shadow" style="background-color:floralwhite;">
    <h3 class="text-center mb-3" style="color: maroon;">Contact Us</h3>
    <p class="text-center">
      Have questions or feedback? We'd love to hear from you.
    </p>
    <div class="text-center">
      <a href="contact.php" class="btn btn-maroon">Get in Touch</a>
    </div>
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