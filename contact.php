<!--header-->
<?php
  include_once('header.php');
?>

<!-- Header Section -->
<section class="category-header mt-5">
  <div class="container">
    <h1><img src="IMG/contact4.jpeg" height="40" width="40"> Contact Us</h1>
    <p class="lead">Stay in Contact and Share Your Valuable Thoughts With Us...</p>
  </div>
</section>
  
  <!-- Contact Section -->
  <div class="container my-5 pt-5">
    <div class="row contact-section">
      
      <!-- Left Info Column -->
      <div class="col-md-6 mb-4">
        <p class="text-justify">
          Reading is considered as the most intelligent habit. Reading 
          is intelligent but it's also enriching,
          soothing, escapist, inspirational, transformative and a timeless journey.
        </p>

        <img src="IMG/contact.jpeg" alt="contact" class="img-fluid rounded shadow-sm mb-4" style="max-height: 250px;">

        <div class="contact-info">
          <p><img src="IMG/contact1.png" alt="Phone" height="30" width="30"> <strong>Phone:</strong> 9045786759</p>
          <p><img src="IMG/contact2.png" alt="Email" height="30" width="30"> <strong>Email:</strong> bookbazaar@gmail.com</p>
          <p><img src="IMG/contact3.jpeg" alt="Map" height="30" width="30"> <strong>Location:</strong> Rajarampuri 10<sup>th</sup> lane Kolhapur, Maharashtra</p>
        </div>
      </div>

      <!-- Right Form Column -->
      <div class="col-md-6">
        <form method="POST" enctype="multipart/form-data" id="contactform">
          <div class="mb-3">
            <input type="text" class="form-control" id="name" name="name" placeholder=" Your Name" onkeyup="document.getElementById('nameErr').innerHTML=''" required>

            <label class="text-danger " id="nameErr"></label>
          </div>


          <div class="mb-3">
            <input type="email" class="form-control" id="email" name="email" placeholder="Your Email *" onkeyup="document.getElementById('emailErr').innerHTML=''" required>

            <label class="text-danger " id="emailErr"></label>
          </div>


          <div class="mb-3">
            <textarea id="message" name="message" class="form-control" rows="3" placeholder=" Type Your Message here" onkeyup="document.getElementById('messageErr').innerHTML=''" required="required"></textarea>

            <label class="text-danger" id="messageErr"></label>
          </div>


          <div class="submit">
              <p class="btnform">
 
 
                <button type="submit" id="btnSubmit" class=" btn btn-maroon px-4">Send Message</button>
              </p>
         </div>

         <div id="mail-status"></div>

        </form>
      </div>

    </div>

    <!-- Map -->
    <div class="text-center mt-5">
     <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3821.6892131312225!2d74.2407257736712!3d16.692428522456282!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc101007e6761a3%3A0xb5b43f6ee396769c!2sRajarampuri%2010th%20lane%20kolhapur!5e0!3m2!1sen!2sin!4v1751623506776!5m2!1sen!2sin" width="1100" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>

  <!-- Footer -->
 <?php
  include_once('footer.php');
?>


<script>

 $(document).ready(function () {

    $("#btnSubmit").click(function (event) {

      event.preventDefault();

        var data = new FormData($('#contactform')[0]);

        if($('#name').val().trim()==''){

         document.getElementById("nameErr").innerHTML = "Please provide Name";

         document.getElementById("name").focus();

         return;

        }

        if($('#email').val().trim()==''){

         document.getElementById("emailErr").innerHTML = "Please provide Email";

         document.getElementById("email").focus();

         return;

        }

        if($('#message').val().trim()==''){

         document.getElementById("messageErr").innerHTML = "Please provide Message";

         document.getElementById("message").focus();

         return;

        }

        $("#btnSubmit").prop("disabled", true);

        

   

    //alert(dataString);

     //var form = $(this);

        $.ajax({

            type: "POST",

            url: "send_email.php",

            data: data,

            processData: false,

        contentType: false,

        cache: false,

        success: function(data) { 
 console.log(data);
               $("#mail-status").removeClass('text-danger');

            $("#mail-status").addClass('text-success');

            $("#mail-status").html("We have received your enquiry successfully!");

            $("#btnSubmit").prop("disabled", false);

            $('#name').val('');

            $('#email').val('');

            $('#message').val('');

            },

            error: function(error){

                $("#mail-status").removeClass('text-success');

            $("#mail-status").addClass('text-danger');

            $("#mail-status").html("Something went wrong..Please try again!");

            }

         });

  });

      });

    </script>