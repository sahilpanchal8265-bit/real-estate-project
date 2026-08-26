
<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<nav class="site-nav" aria-label="Main navigation">
  <div class="container">
    <div class="menu-bg-wrap">
      <div class="site-navigation">

        <a href="index.php" class="logo m-0 float-start">
          Property
        </a>

        <ul
          class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end"
        >

          <li class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
            <a href="index.php">Home</a>
          </li>

          <li class="has-children <?php echo in_array($current_page, ['properties.php', 'property-single.php'], true) ? 'active' : ''; ?>">

            <a href="properties.php">
              Properties
            </a>

            <ul class="dropdown">

              <li>
                <a href="properties.php">
                  Buy Property
                </a>
              </li>

              <li>
                <a href="properties.php?type=sell">
                  Sell Property
                </a>
              </li>
               <li>
                <a href="properties.php?type=rent">
                  rent Property
                </a>
              </li>
            </ul>

          </li>


          <li class="<?php echo $current_page === 'services.php' ? 'active' : ''; ?>">
            <a href="services.php"> 
              Services
            </a>
          </li>n


          <li class="<?php echo $current_page === 'about.php' ? 'active' : ''; ?>">
            <a href="about.php">
              About
            </a>
          </li>


          <li class="<?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">
            <a href="contact.php">
              Contact Us
            </a>
          </li>


          <?php if (isset($_SESSION['user_id'])) { ?>

            <!-- USER IS LOGGED IN -->

            <li>
              <a href="profile.php">
                Profile
              </a>
            </li>

            <li>
              <a href="logout.php">
                Logout
              </a>
            </li>

          <?php } else { ?>

            <!-- USER IS NOT LOGGED IN -->

            <li>
              <a href="login.php">
                Login
              </a>
            </li>

            <li>
              <a href="signup.php">
                Signup
              </a>
            </li>

          <?php } ?>


        </ul>


        <a
          href="#"
          class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
          data-toggle="collapse"
          data-target="#main-navbar"
        >
          <span></span>
        </a>

      </div>
    </div>
  </div>
</nav>