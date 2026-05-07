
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
                <h1 class="breadcrumb-title">Tempo Traveler</h1>
              </div>
              <div class="breadcrumb-menu">
                <ul class="custom-ul">
                  <li>
                    <a href="index.php">Home</a>
                  </li>
                  <li>Tempo Traveler</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--================= Breadcrumb Area end =================-->



      <style>
        .title-area {
    margin-bottom: 15px;
}
        /* HERO BACKGROUND */
.hero-wrapper {
    position: relative;
    height: 450px;
    border-radius: 15px;
    overflow: hidden;

    background: url('assets/temp-tra.png') center center/cover no-repeat;
}

/* DARK OVERLAY (same like screenshot) */
.hero-wrapper::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.3);
}

/* CONTENT */
.hero-overlay {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
    padding: 30px;
    justify-content: center;
}

/* FORM */
.form-box {
    background: #fff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

/* TEXT */
.hero-text-main h1 {
    font-size: 52px;
    font-weight: 800;
    color: #fff;

    text-align: center;
}

.section_70 {
    padding: 40px 0;
}

.hero-text-main span {
    color: #e6a500;
}

/* BUTTON */
.gradient-btn {
    background: linear-gradient(45deg, #e6a500, #271a07);
    border: none;
}

/* MOBILE */
@media (max-width: 768px) {
    .hero-wrapper {
        height: auto;
        padding: 40px 15px;
    }

    .hero-overlay {
        padding: 0;
    }

    .hero-text-main {
        text-align: center;
        margin-top: 20px;
    }

    .hero-text-main h1 {
        font-size: 28px;
    }
}


/* TAGLINE SECTION */
.vrindavan-tagline {
    margin-top: 25px;
    border-radius: 8px;
    padding: 14px 20px;
    text-align: center;

    background: linear-gradient(45deg, #e6a500, #271a07);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* TEXT */
.vrindavan-tagline p {
    margin: 0;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 768px) {
    .vrindavan-tagline {
        padding: 12px;
    }

    .vrindavan-tagline p {
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .vrindavan-tagline p {
        font-size: 13px;
        line-height: 1.4;
    }
}
      </style>

      <!--================= About Area start =================-->
      <section class="gauto-about-area section_70">
          <div class="container">

              <!-- HERO -->
              <div class="hero-wrapper">

                  <!-- OVERLAY CONTENT -->
                  <div class="hero-overlay">

                      <div class="row align-items-center h-100 w-100">

                          <!-- FORM -->
                          <div class="col-lg-4 col-md-5">
                              <div class="form-box">
                                  <h5 class="mb-3">Get A Quick Call</h5>

                                  <form method="post" action="tempo-mail.php">
                                      <input type="text" class="form-control mb-2" placeholder="Name *" name="name">
                                      <input type="text" class="form-control mb-2" placeholder="Mob No *" name="number"> 
                                      <input type="date" class="form-control mb-3" placeholder="Date of Journey *" name="Journey_date">

                                      <button class="btn w-100 gradient-btn text-white" type="submit">
                                          SUBMIT
                                      </button>
                                  </form>
                              </div>
                          </div>

                          <!-- TEXT -->
                          <div class="col-lg-8 col-md-7 text-end">
                              <div class="hero-text-main">
                                  <h1>
                                      <span>Holy Kashi</span><br>
                                      Car Rental
                                  </h1>
                              </div>
                          </div>

                      </div>

                  </div>
              </div>

              <div class="vrindavan-tagline">
              <p>Turning Miles into Smiles with Holy Kashi Car Rental</p>
          </div>

          </div>
      </section>
      <!--================= About Area end =================-->


      <style>
  /* SECTION */
.luxury-section {
    padding: 40px 0;
    text-align: center;
}

/* DIVIDER */
.luxury-divider {
    position: relative;
    margin-bottom: 10px;
}

.luxury-divider span {
    background: #fff;
    padding: 0 15px;
    font-size: 14px;
    color: #777;
    position: relative;
    z-index: 2;
}

.luxury-divider::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    height: 1px;
    background: #ddd;
    transform: translateY(-50%);
}

/* HEADING */
.luxury-heading {
    font-size: 24px;
    font-weight: 700;
    color: #0d2b4c;
}

/* ================= CARD ================= */

.vehicle-card {
    border: 1px solid #f1b5b5;
    border-radius: 12px;
    padding: 10px;
    text-align: center;
    background: #fff;
    transition: 0.3s;
    height: 100%;
}

.vehicle-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* IMAGE */
.vehicle-card img {
    max-height: 170px;
    object-fit: contain;
    margin-bottom: 5px;
}

/* TITLE */
.vehicle-card h6 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 10px;
}

/* LIST */
.vehicle-card ul {
    text-align: left;
    padding-left: 18px;
    font-size: 13px;
    margin-bottom: 15px;
}

/* BUTTON GROUP */
.btn-group {
    display: flex;
    justify-content: space-between;
    gap: 5px;
}

/* BUTTONS */
.btn-group a {
    flex: 1;
    font-size: 12px;
    padding: 6px;
    border-radius: 5px;
    text-decoration: none;
    color: #fff;
}

/* COLORS */
.call-btn {
    background: #6a0dad;
}

.enquiry-btn {
    background: #2196f3;
}

.whatsapp-btn {
    background: #25d366;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 992px) {
    .luxury-heading {
        font-size: 20px;
    }
}

@media (max-width: 768px) {
    .vehicle-card {
        padding: 15px;
    }

    .vehicle-card h6 {
        font-size: 13px;
    }

    .btn-group {
        flex-direction: row;
    }

    .btn-group a {
        margin-bottom: 5px;
    }
}
a.call-btn {
    background: #6a0dad;
}
@media (max-width: 480px) {
    .luxury-heading {
        font-size: 18px;
    }

    .vehicle-card ul {
        font-size: 12px;
    }
}
</style>


      <section class="vs-about position-relative space pt-2">  
        <div class="container">
          <div class="row g-4 align-items-center">
            <!-- Left Content -->
            <div class="col-md-12 order-1 order-md-0">
              <div class="about-info-area">
                
                <div class="title-area text-center">
                  <span class="sec-subtitle text-capitalize">
                    Luxury Vehicle Rentals
                  </span>
                  <h2 class="sec-title">Book Your Tempo Travelers & Busses</h2>
                </div>
              </div>
            </div>
            <!-- CARDS -->
            <div class="row mt-4">

                <!-- CARD 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/12seat.png" alt="">
                        <h6>12 SEATER MAHARAJA TRAVELLER</h6>

                        <ul>
                            <li>Comfortable And Pushback Seats</li>
                            <li>AC + ICE Box</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/12seat.png" alt="">
                        <h6>14 SEATER MAHARAJA TRAVELLER</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

                <!-- CARD 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/12seat.png" alt="">
                        <h6>16 SEATER TRAVELLER</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>
                <!-- CARD 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/12seat.png" alt="">
                        <h6>20 SEATER TRAVELLER</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>
                <!-- CARD 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/12seat.png" alt="">
                        <h6>26 SEATER TRAVELLER</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/urbania.png" alt="">
                        <h6>12 SEATER URBANIA</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/urbania.png" alt="">
                        <h6>12 SEATER MAHARAJA URBANIA</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/urbania.png" alt="">
                        <h6>16 SEATER MAHARAJA URBANIA</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/minibus.png" alt="">
                        <h6>27 SEATER MINI BUS</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/minibus.png" alt="">
                        <h6>29 SEATER MINI BUS</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/45seat.jpg" alt="">
                        <h6>45 SEATER BUS</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/45seat.jpg" alt="">
                        <h6>49 SEATER BUS</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/53.png" alt="">
                        <h6>53 SEATER BUS</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/53.png" alt="">
                        <h6>56 SEATER BUS</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="vehicle-card">
                        <img src="assets/53.png" alt="">
                        <h6>61 SEATER BUS</h6>

                        <ul>
                            <li>Comfortable Seats</li>
                            <li>Ample Space for Luggage</li>
                        </ul>

                        <div class="btn-group">
                            <a href="tel:+916398987195" class="call-btn">Call Now</a>
                            <a href="javascript:void(0);" 
                               data-bs-toggle="modal" 
                               data-bs-target="#exampleModal" 
                               class="enquiry-btn">
                               Enquiry
                            </a>
                            <a href="https://wa.me/+916398987195" target="_blank" class="whatsapp-btn">Whatsapp</a>
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>
      </section>


      
    <section class="vs-about position-relative space pt-2">  
      <div class="container">
        <div class="row g-4 align-items-center">

          <!-- Image -->
          <div class="col-md-6 order-1 order-md-0">
            <div class="about-thumb text-center fade-anim" data-direction="right">
              <img 
                src="https://www.vpltravels.com/wp-content/uploads/2024/05/Car-Rental-Chennai.webp" 
                alt="Car Rental Service" 
                class="w-100 rounded"
              />
            </div>
          </div>

          <!-- Content -->
          <div class="col-md-6 order-0 order-md-1">
            <div class="about-info-area">
              
              <div class="title-area">
                <span class="sec-subtitle text-capitalize">
                  Vrindavan Car Rental
                </span>
                <h2 class="sec-title">
                  Comfortable & Reliable Travel Services
                </h2>
              </div>

              <div class="about-info">
                <p>
                  Welcome to <strong>Vrindavan Car Rental</strong>. We provide
                  tempo travellers, buses, and luxury cars for all your travel needs.
                  Whether you are planning a family trip, group tour, or corporate यात्रा,
                  we have the perfect vehicle for you.
                </p>

                <p>
                  Our vehicles are well-maintained and equipped with modern amenities
                  like AC, pushback seats, and ample luggage space to ensure a smooth
                  and comfortable journey.
                </p>

              </div>
            </div>
          </div>

        </div>
      </div>
    </section>










     
     
      <!--================= Awards Area end =================-->
    </main>
    <!-- ================= Footer Start ================= -->


<?php include('footer.php'); ?>

<style>
  /* MODAL BOX */
.custom-modal {
    border-radius: 15px;
    overflow: hidden;
    border: none;
}

/* HEADER */
.custom-modal .modal-header {
    background: linear-gradient(45deg, #e6a500, #271a07);
    color: #fff;
    border: none;
}

.custom-modal .modal-title {
    font-weight: 600;
}

/* CLOSE BUTTON WHITE */
.btn-close {
    filter: invert(1);
    opacity: 1;
}

/* BODY */
.custom-modal .modal-body {
    padding: 25px;
}

/* INPUT */
.custom-modal .form-control {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #ddd;
}

.custom-modal .form-control:focus {
    border-color: #e6a500;
    box-shadow: 0 0 5px rgba(230,165,0,0.4);
}

/* BUTTON */
.gradient-btn {
    background: linear-gradient(45deg, #e6a500, #271a07);
    border: none;
    padding: 10px;
    border-radius: 8px;
    font-weight: 600;
}

.modal-dialog-centered {
    display: flex;
    align-items: center;
    min-height: max-content;
}

.modal.show .modal-dialog {
    background: white;
}
/* MOBILE */
@media (max-width: 576px) {
    .custom-modal .modal-body {
        padding: 15px;
    }
}
</style>

  <div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content custom-modal">

        <!-- HEADER -->
        <div class="modal-header">
          <h5 class="modal-title">Book Your Taxi Online</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- BODY -->
        <div class="modal-body">
          <form action="tempo-mail.php" method="post">

            <div class="row">
              <div class="col-md-6 mb-3">
                <label>Your Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter Name">
              </div>

              <div class="col-md-6 mb-3">
                <label>Phone No</label>
                <input type="tel" name="number" class="form-control" placeholder="Enter Phone">
              </div>

              <div class="col-md-12 mb-3">
                <label>Date of Journey</label>
                <input type="date" name="Journey_date" class="form-control">
              </div>
            </div>

            <div class="text-center mt-3">
              <button type="submit" class="btn gradient-btn w-100 text-white">
                Book Taxi
              </button>
            </div>

          </form>
        </div>

      </div>
    </div>
  </div>