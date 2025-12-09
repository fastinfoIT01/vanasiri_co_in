<section class="new_footer">
   <div class="container">
      <div class="footer_logo text-center">
         <a href="index.php"><img src="assets/images/logo_footer.webp" alt="logo" class="img-fluid"></a>
      </div>
      <div class="footer_logo_inner">
         <div class="row">
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
               <div class="footer_logo_inner_left">
                  <p>Pure. Fresh. Traditional. Packed after you order, delivered<span>directly to you</span></p>
               </div>
            </div>
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="footer_logo_inner_right">
                  <h5>Contact</h5>
                  <div class="number">
                     <a href="tel:9108900765"><i class="fa-solid fa-phone"></i> 9108900765</a>
                  </div>
                  <div class="number">
                     <a href="mailto:vanasiri91@gmail.com"><i class="fa-solid fa-envelope"></i> vanasiri91@gmail.com</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<section class="copyright">
    <div class="container">
      <div class="copyright_inner text-center">
         <p>© Copyright Vanasiri - All Rights Reserved</p>
      </div>
    </div>
</section>
   
   
   <script src="assets/js/bootstrap.min.js"></script>
   <script type='text/javascript' src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" integrity="sha512-pumBsjNRGGqkPzKHndZMaAG+bir374sORyzM3uulLV14lN5LyykqNk8eEeUlUkB3U0M4FApyaHraT65ihJhDpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
   <script src="assets/js/main.js"></script>



   <script type="text/javascript">
      $('#main-slider99').owlCarousel({
         loop: true,
         dots: true,
         autoplay: true,
         autoplayTimeout: 900,
         autoplayHoverPause: true,
         responsiveClass: true,
         navText: [
            '<i class="fa fa-angle-left" aria-hidden="true"></i>',
            '<i class="fa fa-angle-right" aria-hidden="true"></i>'
         ],
         responsive: {
              0: {             
            items: 1,
            nav: false
         },
         504: {           
            items: 2,
            nav: false
         },
         1400: {          
            items: 2,
            nav: false,
            dots: true
         }
         }

      });
   </script>

    <script type="text/javascript">
      $('#main-slider').owlCarousel({
         loop: true,
         dots: true,
         autoplay: true,
         autoplayTimeout: 1500,
         autoplayHoverPause: true,
         responsiveClass: true,
         navText: [
            '<i class="fa-solid fa-arrow-left"></i>',
            '<i class="fa-solid fa-arrow-right"></i>'
         ],
         responsive: {
              0: {             
            items: 1,
            nav: false
         },
         504: {           
            items: 1,
            nav: false
         },
         1400: {          
            items: 1,
            nav: false,
            dots: true
         }
         }

      });
   </script>


</body>

</html>