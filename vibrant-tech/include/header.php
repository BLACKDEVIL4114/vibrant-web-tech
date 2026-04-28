<?php 
include("include/database.php");
?>

<header class="header-menu-area bg-white">
    <div class="header-top pe-150px ps-150px border-bottom border-bottom-gray" style="background:#df7421;">
        <div class="container-fluid">
            <div class="row align-items-center">
             
                <!-- end col-lg-6 -->
                <div class="col-lg-6">
                <div class="header-widget">

                        <ul class="generic-list-item d-flex flex-wrap align-items-center ">
                            <p class="text-light pe-2"> Follow us on : </p> 
                            <li class="d-flex align-items-center pe-2  border-right border-right-gray">
                               <a href="https://www.facebook.com/people/Vibranttechnology0707/61562513876854/?mibextid=LQQJ4d" target="/blanks"> <img src="images/icons/facebook.png" height="21px" width="21px"> </a> 
                            </li>
                            <li class="d-flex align-items-center pe-2  border-right border-right-gray">
                               <a href="https://www.instagram.com/vibrant_technology0707/" target="_blank" >  <img src="images/icons/instagram.png" height="21px" width="21px" >  </a> 
                            </li>
                            <li class="d-flex align-items-center pe-2  border-right border-right-gray">
                               <a href="https://www.linkedin.com/company/vibranttechnology/"> <img src="images/icons/linkedin.png" height="21px" width="21px"> </a> 
                            </li>
                            
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="header-widget">
                        <ul class="generic-list-item d-flex flex-wrap align-items-center fs-14 justify-content-end ">
                            <li class="d-flex align-items-center pe-3 me-3 border-right border-right-gray">
                                <i class="la la-phone me-1 text-light"></i><a href="tel:+917984209583"  class="text-light"> +91 79842 09583</a>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="la la-envelope-o me-1 text-light"></i><a href="mailto:vibranttechology24@gmail.com" class="text-light">
                                    info@vibranttechology.com</a>
                            </li>
                        </ul>
                    </div>
                    <!-- end header-widget -->
                </div>
                <!-- end col-lg-6 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container-fluid -->
    </div>
    <!-- end header-top -->
    <div class="header-menu-content pe-150px ps-150px bg-white">
        <div class="container-fluid">
            <div class="main-menu-content">
                <a href="#" class="down-button"><i class="la la-angle-down"></i></a>
                <div class="row align-items-center">
                    <div class="col-lg-3">
                        <div class="logo-box">
                            <a href="/" class="logo"><img src="images/logo.png" alt="logo" width="165px" ></a>
                            <div class="user-btn-action">
                               

                                <div class="off-canvas-menu-toggle main-menu-toggle icon-element icon-element-sm shadow-sm"
                                    data-toggle="tooltip" data-placement="top" title="Main menu">
                                    <i class="la la-bars"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col-lg-2 -->
                    <div class="col-lg-9">
                        <div class="menu-wrapper">
                            
                            <!-- end menu-category -->
                            <!-- <form method="post">
                                <div class="form-group mb-0">
                                    <input class="form-control form--control ps-3" type="text" name="search"
                                        placeholder="Search for anything" />
                                    <span class="la la-search search-icon"></span>
                                </div>
                            </form> -->
                            <nav class="main-menu">
                                <ul>
                                    <li>
                                        <a href="/">Home </a>
                                     
                                    </li>
                                    <li>
                                        <a href="about.php"> About  </a>
                                     
                                    </li>
                                    <li>
                                    <div class="menu-category">
                                <ul>
                                    <li>
                                        <a href="courses.php"> Courses <i class="la la-angle-down fs-12"></i></a>
                                        <ul class="cat-dropdown-menu">
                                            <li>
                                                <a href="designing.php" >  Designing <i
                                                        class="la la-angle-right"></i></a>
                                                <ul class="sub-menu">
                                                    <li><a href="web-designing-course.php">Web Designing Course</a></li>
                                                    <li><a href="graphic-design-course.php">Graphic Design Course</a></li>
                                                    <li><a href="ui-ux-design-course.php"> UI UX Design Course </a></li>
                                                    <li><a href="css-training-course.php"> CSS Training Course </a></li>
                                                    <li><a href="html-training-course.php"> HTML Training Course </a></li>
                                                   
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="software-development.php">  Software Development <i
                                                        class="la la-angle-right"></i></a>
                                                <ul class="sub-menu">
                                                    <li><a href="python-course.php"> Python Course </a></li>
                                                    <li><a href="php-course.php"> PHP Course </a></li>
                                                    <li><a href="java-course.php">Java Course</a></li>
                                                    <li><a href="react-js-course.php">React Js Course</a></li>
                                                    <li><a href="front-end-developer-course.php">Front End Developer Course</a></li>
                                                    <li><a href="full-stack-development-course.php"> Full Stack Development Course </a></li>
                                                    <li><a href="mern-stack-developer-course.php"> Mern Stack Developer Course </a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="mobile-development.php">Mobile Development <i
                                                        class="la la-angle-right"></i></a>
                                                <ul class="sub-menu">
                                                    <li><a href="android-training-course.php"> Android Training Course </a></li>
                                                    <li><a href="react-native-course.php"> React Native Course </a></li>
                                                    <li><a href="ios-certification-course.php"> iOS  Course </a></li>
                                                    
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="data-science-al-ml.php"> Data Science AI & ML
                                                     <i class="la la-angle-right"></i></a>
                                                <ul class="sub-menu">

                                                    <li><a href="data-analytics-courses.php">  Data Analytics Courses </a></li>
                                                    <li><a href="data-science-course.php">   Data Science Course  </a></li>
                                                  
                                                </ul>
                                            </li>
                                         
                                            <li>
                                                <a href="other-courses.php"> Other Courses <i
                                                        class="la la-angle-right"></i></a>
                                                <ul class="sub-menu">
                                                    <li><a href="digital-marketing-course.php"> Digital Marketing Course </a></li>
                                                    <li><a href="software-engineering.php">  Software Engineering </a></li>
                                                    <li><a href="c-cplus-training-courses.php"> C , C++ ,DBMS </a></li>
                                                    
                                                </ul>
                                            </li>

                                            <li>
                                                <a href="#"> Software Testing <i
                                                        class="la la-angle-right"></i></a>
                                                <ul class="sub-menu">
                                                    <li><a href=" "> Automation Testing </a></li>
                                                    <li><a href=" ">  Manual Testing Course </a></li>
                                                   
                                                    
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    
                                </ul>
                            </div>
                                                            
                        </li>

                        <li>
                                    <div class="menu-category">
                                <ul>
                                    <li>
                                        <a href="courses.php"> Events <i class="la la-angle-down fs-12"></i></a>
                                        <ul class="cat-dropdown-menu">


<?php
$qry_category="SELECT * FROM category where status=1";
$result_category=$conn->query($qry_category);
while($row_category=$result_category->fetch_array())
{ ?>
<li>
                                                <a href="<?=preg_replace('!\s+!', '-',preg_replace("/[^A-Za-z0-9 \s+]/",' ',$row_category['alias']));?>" > <?=$row_category['name'];?> </a>
                                             
                                            </li>

<?php } ?>                                        
                                         
                                        

                                       
                                        </ul>
                                    </li>
                                    
                                </ul>
                            </div>
                                                            
                        </li>

                        
                                    <li>
                                        <a href="placement.php">  Placement </a>
                                      
                                    </li>
                                   
                                    <li class="mega-menu-has">
                                        <a href="contact.php"> contact</a>
                                     
                                    </li>
                                   
                                </ul>
                                <!-- end ul -->
                            </nav>
                            <!-- end main-menu -->
                          
                            <!-- end shop-cart -->
                            <!-- <div class="nav-right-button">
                                <a href="inquiry-now.php" class="btn theme-btn d-none d-lg-inline-block"><i
                                        class="la la-user-plus me-1"></i> Inquiry Now </a>
                            </div> -->
                            <!-- end nav-right-button -->
                        </div>
                        <!-- end menu-wrapper -->
                    </div>
                    <!-- end col-lg-10 -->
                </div>
                <!-- end row -->
            </div>
        </div>
        <!-- end container-fluid -->
    </div>
    <!-- end header-menu-content -->
    <div class="off-canvas-menu custom-scrollbar-styled main-off-canvas-menu">
        <div class="off-canvas-menu-close main-menu-close icon-element icon-element-sm shadow-sm" data-toggle="tooltip"
            data-placement="left" title="Close menu">
            <i class="la la-times"></i>
        </div>
        <!-- end off-canvas-menu-close -->
        <ul class="generic-list-item off-canvas-menu-list pt-90px">
            <li>
                <a href="/">Home</a>
               
            </li>
            <li> <a href="about.php"> About</a></li>
            
            
            <li>
                <a href="#"> Course </a>
                <ul class="sub-menu">
                    <li><a href="web-designing-course.php"> Web Designing Course </a></li>
                    <li><a href="graphic-design-course.php">  Graphic Design Course </a></li>
                    <li><a href="ui-ux-design-course.php"> UI UX Design Course </a></li>
                    <li> <a href="css-training-course.php"> CSS Training Course </a></li>
                    <li><a href="html-training-course.php"> HTML Training Course </a></li>
                    <li><a href="python-course.php"> Python Course </a></li>
                    <li> <a href="php-course.php"> PHP Course </a></li>
                    <li> <a href="java-course.php"> Java Course </a></li>
                    <li> <a href="react-js-course.php"> React JS Course </a></li>
                    <li> <a href="front-end-developer-course.php"> Front End Developer Course </a></li>
                    <li> <a href="full-stack-development-course.php"> Full Stack Development Course </a></li>
                    <li> <a href="mern-stack-developer-course.php"> MERN Stack Developer Course </a></li>
                    <li> <a href="android-training-course.php"> Android Training Course </a></li>
                    <li> <a href="react-native-course.php"> React Native Course </a></li>
                    <li> <a href="ios-certification-course.php"> iOS Certification Course </a></li>
                    <li> <a href="data-analytics-courses.php"> Data Analytics Courses </a></li>
                    <li> <a href="data-science-course.php"> Data Science Course </a></li>
                    <li> <a href="digital-marketing-course.php"> Digital Marketing Course </a></li>
                    <li> <a href="data-science-course.php"> Data Science Course </a></li>
                    <li> <a href="software-engineering.php"> Software Engineering Course </a></li>
                    <li> <a href="c-cplus-training-courses.php"> C, C++, and DBMS Courses </a></li>
                    <li> <a href=" "> Automation Testing </a></li>
                    <li> <a href=" "> Manual Testing  </a></li>
                  
                    
                </ul>
            </li>

      


           

           
            <li><a href="placement.php">  Pacement </a> </li>

           
            <li><a href="events.php">  events </a> </li>

            <li><a href="contact.php">   contact </a> </li>
              
          
        </ul>
    </div>
    <!-- end off-canvas-menu -->
    
    <!-- end off-canvas-menu -->
    <div class="mobile-search-form">
        <div class="d-flex align-items-center">
            <form method="post" class="flex-grow-1 me-3">
                <div class="form-group mb-0">
                    <input class="form-control form--control ps-3" type="text" name="search"
                        placeholder="Search for anything" />
                    <span class="la la-search search-icon"></span>
                </div>
            </form>
            <div class="search-bar-close icon-element icon-element-sm shadow-sm">
                <i class="la la-times"></i>
            </div>
            <!-- end off-canvas-menu-close -->
        </div>
    </div>
    <!-- end mobile-search-form -->
    <div class="body-overlay"></div>
</header>