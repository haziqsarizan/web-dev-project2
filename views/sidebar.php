      <div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
        <div class="p-4">
          <a href="index.php" class="navbar-brand d-flex align-items-center">
              <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center"
                style="width: 50px; height: 50px;">
                <i class="bi bi-cup-hot text-white fs-4"></i>
              </div>
            <h5 class="mb-0 ms-2">ZEcafé &amp; Co.</h5>
          </a>
 
          <hr>
           
          <ul class="mynav nav nav-pills flex-column">
            <li class="nav-item mb-3 mt-2">
              <a href="<?= BASE_URL ?>index.php" class="text-decoration-none text-white">
                <i class="bi bi-house-fill me-2"></i>
                Home
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="" class="text-decoration-none text-white">
                <i class="bi bi-bar-chart-line-fill me-2"></i>
                Dashboard
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white" class="text-decoration-none text-white">
                <i class="bi bi-box-seam-fill me-2"></i>
                Products
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
                <i class="bi bi-people-fill me-2"></i>
                Customers
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
                <i class="bi bi-person-badge-fill me-2"></i>
                Staffs
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
                <i class="bi bi-cart-fill me-2"></i>
                Orders
              </a>
            </li>
          </ul>
 
          <hr>
             
          <div class="dropdown">
            <a href="#" class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle" data-bs-toggle="dropdown">
                 
              <div class="rounded-circle bg-secondary text-center d-inline-block align-middle"
                style="width: 50px; height: 50px; line-height: 50px;">
                <i class="bi bi-person-fill text-white fs-4"></i>
              </div>
               
              <div class="d-inline-block align-middle ms-2 text-start">
                <h6 class="mb-0 text-nowrap">haziq</h6>
                <small class="text-white-50 text-nowrap d-block">a219143@siswa.ukm.edu.my</small>
              </div>
                 
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="">Logout</a></li>
            </ul>
          </div>
 
        </div>
      </div>