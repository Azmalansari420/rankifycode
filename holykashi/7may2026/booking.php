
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
                <h1 class="breadcrumb-title">Booking</h1>
              </div>
              <div class="breadcrumb-menu">
                <ul class="custom-ul">
                  <li>
                    <a href="index.php">Home</a>
                  </li>
                  <li>Booking</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--================= Breadcrumb Area end =================-->

      <!--================= About Area start =================-->
      <style>
/*================ BOOKING SECTION =================*/
.booking-section{
    padding:70px 0;
    background:#f8f9fb;
}

/* MAIN BOX */
.booking-wrapper{
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
}

/* LEFT IMAGE */
.booking-image{
    position:relative;
    height:100%;
}

.booking-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    min-height:600px;
}

/* RIGHT FORM */
.booking-form-area{
    padding:40px;
}

.booking-subtitle{
    color:#e6a500;
    font-weight:600;
    margin-bottom:10px;
    display:block;
}

.booking-title{
    font-size:38px;
    font-weight:700;
    margin-bottom:15px;
    color:#111;
}

.booking-text{
    color:#666;
    margin-bottom:30px;
    line-height:1.8;
}

/* FORM */
.booking-form .form-control,
.booking-form .form-select{
    height:55px;
    border-radius:10px;
    border:1px solid #ddd;
    margin-bottom:20px;
    padding:10px 15px;
    box-shadow:none;
}

.booking-form textarea{
    border-radius:10px;
    border:1px solid #ddd;
    padding:15px;
    min-height:120px;
    resize:none;
    width:100%;
    margin-bottom:20px;
}

/* BUTTON */
.booking-btn{
    background:linear-gradient(45deg,#e6a500,#271a07);
    color:#fff;
    border:none;
    padding:14px 35px;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
    width:100%;
}

.booking-btn:hover{
    opacity:0.9;
}

/* INFO BOX */
.booking-contact{
    margin-top:25px;
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.booking-contact-box{
    background:#f5f5f5;
    padding:15px;
    border-radius:10px;
    flex:1;
    min-width:180px;
}

.booking-contact-box h6{
    margin-bottom:5px;
    color:#111;
    font-weight:700;
}

.booking-contact-box p{
    margin:0;
    color:#666;
    font-size:14px;
}

/* RESPONSIVE */
@media(max-width:991px){

    .booking-image img{
        min-height:350px;
    }

    .booking-title{
        font-size:30px;
    }
}

@media(max-width:767px){

    .booking-form-area{
        padding:25px;
    }

    .booking-title{
        font-size:24px;
    }

    .booking-image img{
        min-height:250px;
    }

    .booking-contact{
        flex-direction:column;
    }
}
</style>

<section class="booking-section">

    <div class="container">

        <div class="booking-wrapper">

            <div class="row g-0 align-items-center">

                <!-- LEFT IMAGE -->
                <div class="col-lg-5">

                    <div class="booking-image">
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e" alt="">
                    </div>

                </div>

                <!-- RIGHT FORM -->
                <div class="col-lg-7">

                    <div class="booking-form-area">

                        <span class="booking-subtitle">
                            Holy Kashi Tour & Travels
                        </span>

                        <h2 class="booking-title">
                            Book Your Trip Now
                        </h2>

                        <p class="booking-text">
                            Plan your spiritual journey with comfort and ease. 
                            Book hotels, cabs, buses, tempo travellers and tour 
                            packages at the best prices.
                        </p>

                        <form class="booking-form" action="booking-mail.php" method="post">

                            <div class="row">

                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Your Name" name="name">
                                </div>

                                <div class="col-md-6">
                                    <input type="tel" class="form-control" placeholder="Phone Number" name="phone">
                                </div>

                                <div class="col-md-6">
                                    <input type="email" class="form-control" placeholder="Email Address" name="email">
                                </div>

                                <div class="col-md-6">
                                    <select class="form-select" name="service">
                                        <option>Select Service</option>
                                        <option>Hotel Booking</option>
                                        <option>Cab Booking</option>
                                        <option>Tempo Traveller</option>
                                        <option>Bus Booking</option>
                                        <option>Tour Package</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <input type="date" class="form-control" name="journey_date">
                                </div>

                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Destination" name="destination">
                                </div>

                            </div>

                            <textarea placeholder="Write Your Message" name="message"></textarea>

                            <button type="submit" class="booking-btn">
                                Book Your Trip
                            </button>

                        </form>

                        <!-- CONTACT -->
                        <div class="booking-contact">

                            <div class="booking-contact-box">
                                <h6>Call Us</h6>
                                <p>+91 7838500847</p>
                            </div>

                            <div class="booking-contact-box">
                                <h6>Email</h6>
                                <p>info@holykashi.com</p>
                            </div>

                            <div class="booking-contact-box">
                                <h6>Location</h6>
                                <p>Varanasi, Uttar Pradesh</p>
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