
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
                <h1 class="breadcrumb-title">Our Hotel</h1>
              </div>
              <div class="breadcrumb-menu">
                <ul class="custom-ul">
                  <li>
                    <a href="index.php">Home</a>
                  </li>
                  <li>Our Hotel</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--================= Breadcrumb Area end =================-->

      <!--================= About Area start =================-->
      


      <style>
/*================ HOTEL SECTION ================*/
.hotel-section {
    padding: 70px 0;
    background: #f8f9fa;
}

/* TITLE */
.hotel-title {
    text-align: center;
    margin-bottom: 40px;
}

.hotel-title .sec-subtitle {
    color: #e6a500;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hotel-title .sec-title {
    font-size: 38px;
    font-weight: 700;
    color: #1d1d1d;
}

/* CARD */
.hotel-card {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: 0.3s;
    height: 100%;
}

.hotel-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

/* IMAGE */
.hotel-img {
    position: relative;
    overflow: hidden;
}

.hotel-img img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: 0.4s;
}

.hotel-card:hover .hotel-img img {
    transform: scale(1.08);
}

/* CONTENT */
.hotel-content {
    padding: 20px;
}

.hotel-content h4 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #111;
}

.hotel-location {
    color: #777;
    font-size: 14px;
    margin-bottom: 10px;
}

.hotel-content p {
    font-size: 14px;
    color: #666;
    line-height: 1.7;
}

/* PRICE */
.hotel-price {
    font-size: 20px;
    font-weight: 700;
    color: #e6a500;
    margin: 15px 0;
}

/* BUTTON */
.hotel-btn {
    display: inline-block;
    background: linear-gradient(45deg,#e6a500,#271a07);
    color: #fff;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
}

.hotel-btn:hover {
    color: #fff;
    opacity: 0.9;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .hotel-title .sec-title {
        font-size: 30px;
    }
}

@media (max-width: 768px) {
    .hotel-img img {
        height: 220px;
    }

    .hotel-content h4 {
        font-size: 20px;
    }
}

@media (max-width: 576px) {
    .hotel-section {
        padding: 50px 0;
    }

    .hotel-title .sec-title {
        font-size: 24px;
    }

    .hotel-content {
        padding: 15px;
    }
}
</style>

<section class="hotel-section">

    <div class="container">

        <!-- TITLE -->
        <div class="hotel-title">
            <span class="sec-subtitle">Luxury Stay</span>
            <h2 class="sec-title">Our Featured Hotels</h2>
        </div>

        <div class="row g-4">

            <!-- HOTEL 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="hotel-card">

                    <div class="hotel-img">
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945" alt="">
                    </div>

                    <div class="hotel-content">
                        <h4>Hotel Holy Palace</h4>

                        <div class="hotel-location">
                            📍 Varanasi, Uttar Pradesh
                        </div>

                        <p>
                            Premium rooms with AC, free WiFi, temple view and luxury stay experience.
                        </p>

                        <div class="hotel-price">
                            ₹2,499 / Night
                        </div>

                        <a href="" class="hotel-btn">
                            Book Now
                        </a>
                    </div>

                </div>
            </div>

            <!-- HOTEL 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="hotel-card">

                    <div class="hotel-img">
                        <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa" alt="">
                    </div>

                    <div class="hotel-content">
                        <h4>Ganga View Resort</h4>

                        <div class="hotel-location">
                            📍 Assi Ghat, Varanasi
                        </div>

                        <p>
                            Beautiful Ganga river view rooms with restaurant and premium facilities.
                        </p>

                        <div class="hotel-price">
                            ₹3,999 / Night
                        </div>

                        <a href="" class="hotel-btn">
                            Book Now
                        </a>
                    </div>

                </div>
            </div>

            <!-- HOTEL 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="hotel-card">

                    <div class="hotel-img">
                        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267" alt="">
                    </div>

                    <div class="hotel-content">
                        <h4>Royal Kashi Inn</h4>

                        <div class="hotel-location">
                            📍 Dashashwamedh Ghat
                        </div>

                        <p>
                            Comfortable family stay with modern rooms and 24x7 room service.
                        </p>

                        <div class="hotel-price">
                            ₹2,999 / Night
                        </div>

                        <a href="" class="hotel-btn">
                            Book Now
                        </a>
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