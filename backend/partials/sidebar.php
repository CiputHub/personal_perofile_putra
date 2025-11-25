   <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            
                            <a class="nav-link <?= ($activePage == 'dashboard') ? 'active' : '' ?>"href="../dashboard/index.php">
                                <div class="sb-nav-link-icon" class><i class="fa-solid fa-house-chimney"></i></i></div>
                                Dashboard
                            </a>
                            <a class="nav-link <?= ($activePage == 'about') ? 'active' : '' ?>" href="../about/index.php">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-address-card"></i></div>
                                About
                            </a>
                            <a class="nav-link <?= ($activePage == 'blog') ? 'active' : '' ?>" href="../blog/index.php">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-newspaper"></i></i></div>
                                Blog
                            </a>
                            <a class="nav-link <?= ($activePage == 'contact') ? 'active' : '' ?>" href="../contact/index.php">
                                <div class="sb-nav-link-icon"><i class="fa fa-phone"></i></div>
                                Contact
                            </a>
                            <a class="nav-link <?= ($activePage == 'project') ? 'active' : '' ?>" href="../project/index.php">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-graduation-cap"></i></i></div>
                                Project
                            </a>
                            <a class="nav-link <?= ($activePage == 'resume') ? 'active' : '' ?>" href="../resume/index.php">
                                <div class="sb-nav-link-icon"><i class="fa fa-file-text"></i></div>
                                Resume
                            </a>
                            <a class="nav-link <?= ($activePage == 'service') ? 'active' : '' ?>" href="../service/index.php">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-server"></i></div>
                                Service
                            </a>
                            <a class="nav-link <?= ($activePage == 'skill') ? 'active' : '' ?>" href="../skill/index.php">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                                Skill
                            </a>
                            <a class="nav-link <?= ($activePage == 'socmeds') ? 'active' : '' ?>" href="../socmeds/index.php">
                                <div class="sb-nav-link-icon"><i class="fa-brands fa-instagram"></i></i></div>
                                Socmeds
                            </a>
                            
                            
                            
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="login.html">Login</a>
                                            <a class="nav-link" href="register.html">Register</a>
                                            <a class="nav-link" href="password.html">Forgot Password</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">401 Page</a>
                                            <a class="nav-link" href="404.html">404 Page</a>
                                            <a class="nav-link" href="500.html">500 Page</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <!-- <div class="small">Logged in as:</div>
                        Start Bootstrap -->
                    </div>
                </nav>
            </div>