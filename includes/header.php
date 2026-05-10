<header class="ease">
  <div class="contain">
    <div class="logo ease">
      <a href="index.php">
        <img src="images/logo.png" alt="">
      </a>
    </div>
    <div class="toggle"><span></span></div>
    <nav class="ease">
      <ul id="nav">
        <li class=" <?php if ($page == "") {
                                echo 'active';
                            } ?>">
          <a href="about.php">About Us</a>

        </li>
        <li class=" <?php if ($page == "") {
                                echo 'active';
                            } ?>">
          <a href="business-insurance.php">Business Insurance</a>

        </li>
        <li class=" <?php if ($page == "") {
                                echo 'active';
                            } ?>">
          <a href="employe-benefits.php">Employes Benefits</a>

        </li>
        <li class=" <?php if ($page == "") {
                                echo 'active';
                            } ?>">
          <a href="risk-managment.php">Risk Managment</a>

        </li>
      </ul>
      <ul id="cta">
        <li class="<?php if ($page == "contact") {
                                echo 'active';
                            } ?>">
          <a href="contact.php" class="webBtn">Contact Us</a>
        </li>
      </ul>
    </nav>
    <div class="clearfix"></div>
  </div>
</header>
<!-- header -->