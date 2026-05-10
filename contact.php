<!DOCTYPE html>
<html lang="en">

<head>
  <title>Contact - Novellus</title>
  <?php require_once('includes/site-master.php'); ?>
</head>

<body>
  <?php require_once('includes/header.php'); ?>
  <main>

    <!-- small banner -->
    <section id="small-banner" class="contact">
      <div class="contain">
        <div class="content">
          <h1> Contact Us</h1>
          <p>We’re making work meaningful for everyone, everywhere.</p>
        </div>

      </div>
    </section>

    <!-- contact -->
    <section id="contact">
      <!-- <div class="icon-bg">
        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
          viewBox="0 0 91.000000 86.000000" preserveAspectRatio="none">
          <g transform="translate(0.000000,86.000000) scale(0.100000,-0.100000)" fill="#fff9f5" stroke="none">
            <path d="M179 832 c-61 -32 -115 -100 -151 -191 -30 -76 -33 -286 -5 -342 25
                                            -50 109 -131 170 -164 29 -16 87 -52 130 -82 74 -50 82 -53 140 -53 83 0 145
                                            30 231 111 131 123 216 270 216 376 0 103 -37 169 -136 239 -121 87 -278 134
                                            -442 134 -90 0 -105 -3 -153 -28z"></path>
          </g>
        </svg>
      </div> -->
      <div class="contain">
        <ul class="infoLst flex text-center">
          <li>
            <div class="inner">
              <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
              <h5>Visit the office</h5>
              <span>1711 O Street Sanger,<br>CA 93657 Suite 102</span>
            </div>
          </li>
          <li>
            <div class="inner">
              <div class="icon"><i class="fa-solid fa-phone"></i></div>
              <h5>Phone Number</h5>
              <a href="tel:469-310-8817">469-310-8817</a>
            </div>
          </li>
          <li>
            <div class="inner">
              <div class="icon"><i class="fa-solid fa-envelope"></i></div>
              <h5>Email Address</h5>
              <a href="mailto:info@lmg.com">info@novellusga.com</a>
            </div>
          </li>
        </ul>

        <div class="flex">
          <div class="col">
            <h2>How Can We Help You?</h2>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Maiores pariatur a eius ea similique quod dicta
              ipsa vel quidem repellendus, beatae nulla veniam, quaerat veritatis architecto. Aliquid doloremque
              nesciunt nobis, debitis, quas veniam dolore culpa corrupti maxime cum similique.</p>
            <div class="social">
              <i class="fa-brands fa-facebook-f"></i>
              <i class="fa-brands fa-instagram"></i>
              <i class="fa-brands fa-twitter"></i>
              <i class="fa-brands fa-linkedin-in"></i>
            </div>
          </div>
          <div class="colr">
            <form action="" method="post" autocomplete="off">
              <h3>Let's start the conversation</h3>
              <div class="row formRow">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6">
                  <div class="txtGrp">
                    <input class="txtBox" id="name" name="name" type="text" placeholder="Name">
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6">
                  <div class="txtGrp">
                    <input class="txtBox" id="phone" name="phone" type="text" placeholder="Phone">
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6">
                  <div class="txtGrp">
                    <input class="txtBox" id="subject" name="subject" type="text" placeholder="Subject">
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6">
                  <div class="txtGrp">
                    <input class="txtBox" id="email" name="email" type="email" placeholder="Email Address">
                  </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
                  <div class="txtGrp">
                    <textarea class="txtBox" id="comment" name="msg" placeholder="Comments"></textarea>
                  </div>
                </div>
              </div>
              <div class="bTn formBtn text-center"><button type="submit" class="webBtn ">Submit <i
                    class="spinner hidden"></i></button></div>
              <div class="alertMsg" style="display:none"></div>
            </form>
          </div>
        </div>
      </div>
    </section>

  </main>
  <?php require_once('includes/footer.php'); ?>
</body>

</html>