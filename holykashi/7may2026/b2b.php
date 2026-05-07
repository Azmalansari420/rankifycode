
<?php include('header.php'); ?>

      <section
        class="vs-breadcrumb"
        data-bg-src="assets/img/bg/breadcrumb-bg-2.png"
      >
        <img
          src="assets/img/icons/cloud.png"
          alt="vs-breadcrumb-icon"
          class="vs-breadcrumb-icon-1 animate-parachute"
        />
        <img
          src="assets/img/icons/ballon-sclation.png"
          alt="vs-breadcrumb-icon"
          class="vs-breadcrumb-icon-2 animate-parachute"
        />
        <div class="container">
          <div class="row text-center">
            <div class="col-12">
              <div class="breadcrumb-content">
                <h1 class="breadcrumb-title">B2B Rates</h1>
              </div>
              <div class="breadcrumb-menu">
                <ul class="custom-ul">
                  <li>
                    <a href="index.php">Home</a>
                  </li>
                  <li>B2B Rates</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--================= Breadcrumb Area end =================-->

      <!--================= About Area start =================-->
      
      <style>
/*================ B2B CONNECT =================*/
.b2b-connect-section{
    padding:80px 0;
    background:#f5f7fb;
}

/* BOX */
.b2b-connect-box{
    background:#fff;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 12px 35px rgba(0,0,0,0.08);
}

/* LEFT IMAGE */
.b2b-connect-image{
    position:relative;
    height:100%;
}

.b2b-connect-image img{
    width:100%;
    height:100%;
    min-height:650px;
    object-fit:cover;
}

/* OVERLAY */
.b2b-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0.2));
}

.b2b-overlay-content{
    position:absolute;
    bottom:40px;
    left:35px;
    color:#fff;
    z-index:2;
}

.b2b-overlay-content h2{
    font-size:40px;
    font-weight:700;
    margin-bottom:10px;
}

.b2b-overlay-content p{
    font-size:16px;
    line-height:1.8;
}

/* RIGHT CONTENT */
.b2b-connect-content{
    padding:50px;
}

.b2b-subtitle{
    color:#e6a500;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:1px;
    margin-bottom:10px;
    display:block;
}

.b2b-title{
    font-size:40px;
    font-weight:700;
    color:#111;
    margin-bottom:20px;
}

.b2b-text{
    color:#666;
    line-height:1.9;
    margin-bottom:25px;
}

/* FEATURES */
.b2b-feature-list{
    margin:0;
    padding:0;
    list-style:none;
}

.b2b-feature-list li{
    margin-bottom:14px;
    color:#333;
    font-size:16px;
    display:flex;
    align-items:center;
}

.b2b-feature-list li i{
    width:32px;
    height:32px;
    background:#e6a500;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-right:12px;
    font-size:14px;
}

/* BUTTONS */
.b2b-btn-group{
    margin-top:35px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.b2b-btn{
    padding:14px 28px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.b2b-primary-btn{
    background:linear-gradient(45deg,#e6a500,#271a07);
    color:#fff;
}

.b2b-outline-btn{
    border:2px solid #e6a500;
    color:#111;
}

.b2b-primary-btn:hover,
.b2b-outline-btn:hover{
    opacity:0.9;
    color:#fff;
}

/* INFO CARDS */
.b2b-info-grid{
    margin-top:40px;
}

.b2b-info-card{
    background:#f8f8f8;
    border-radius:14px;
    padding:20px;
    text-align:center;
    height:100%;
    transition:0.3s;
}

.b2b-info-card:hover{
    background:#fff7e5;
    transform:translateY(-5px);
}

.b2b-info-card h4{
    font-size:30px;
    font-weight:700;
    color:#e6a500;
    margin-bottom:10px;
}

.b2b-info-card p{
    margin:0;
    color:#555;
    font-size:15px;
}

/* RESPONSIVE */
@media(max-width:991px){

    .b2b-connect-content{
        padding:35px;
    }

    .b2b-title{
        font-size:30px;
    }

    .b2b-overlay-content h2{
        font-size:30px;
    }

    .b2b-connect-image img{
        min-height:350px;
    }
}

@media(max-width:767px){

    .b2b-connect-content{
        padding:25px;
    }

    .b2b-title{
        font-size:24px;
    }

    .b2b-overlay-content{
        left:20px;
        bottom:20px;
    }

    .b2b-overlay-content h2{
        font-size:24px;
    }

    .b2b-connect-image img{
        min-height:250px;
    }

    .b2b-btn-group{
        flex-direction:column;
    }

    .b2b-btn{
        width:100%;
        text-align:center;
    }
}
</style>

<section class="b2b-connect-section">

    <div class="container">

        <div class="b2b-connect-box">

            <div class="row g-0 align-items-center">

                <!-- LEFT IMAGE -->
                <div class="col-lg-5">

                    <div class="b2b-connect-image">

                        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee" alt="">

                        <div class="b2b-overlay"></div>

                        <div class="b2b-overlay-content">
                            <h2>B2B Connect</h2>

                            <p>
                                Grow your travel business with 
                                Holy Kashi Tour & Travels
                            </p>
                        </div>

                    </div>

                </div>

                <!-- RIGHT CONTENT -->
                <div class="col-lg-7">

                    <div class="b2b-connect-content">

                        <span class="b2b-subtitle">
                            Partner With Us
                        </span>

                        <h2 class="b2b-title">
                            India's Trusted B2B Travel Partner
                        </h2>

                        <p class="b2b-text">
                            Join Holy Kashi Tour & Travels B2B Connect program 
                            and get access to exclusive hotel deals, tour packages, 
                            cab booking, tempo traveller services, group departures 
                            and premium travel solutions at special partner rates.
                        </p>

                        <!-- FEATURES -->
                        <ul class="b2b-feature-list">

                            <li>
                                <i class="fa-solid fa-check"></i>
                                Exclusive B2B Hotel & Package Rates
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                Dedicated Travel Support Team
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                Instant Booking Assistance
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                Group Tours & Corporate Travel Solutions
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                Cab, Bus & Tempo Traveller Services
                            </li>

                        </ul>

                        <!-- BUTTONS -->
                        <div class="b2b-btn-group">

                            <a href="contact.php" class="b2b-btn b2b-primary-btn">
                                Become A Partner
                            </a>

                            <a href="tel:+917838500847" class="b2b-btn b2b-outline-btn">
                                Call Now
                            </a>

                        </div>

                        <!-- INFO -->
                        <div class="row g-3 b2b-info-grid">

                            <div class="col-md-4">
                                <div class="b2b-info-card">
                                    <h4>500+</h4>
                                    <p>Travel Partners</p>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="b2b-info-card">
                                    <h4>24x7</h4>
                                    <p>Partner Support</p>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="b2b-info-card">
                                    <h4>100%</h4>
                                    <p>Trusted Services</p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
      <!--================= About Area end =================-->

     
     
      <!--================= Awards Area end =================-->
    </main>
    <!-- ================= Footer Start ================= -->


<?php include('footer.php'); ?>