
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
                <h1 class="breadcrumb-title">Hotel Details</h1>
              </div>
              <div class="breadcrumb-menu">
                <ul class="custom-ul">
                  <li>
                    <a href="index.php">Home</a>
                  </li>
                  <li>Hotel Details</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--================= Breadcrumb Area end =================-->
      
<style>

.hotel-details-section{
    background:#f7f8fc;
}

.hotel-top-area{
    margin-bottom:20px;
}

.hotel-title{
    font-size:38px;
    font-weight:700;
    margin-bottom:10px;
}

.hotel-location{
    color:#777;
    font-size:15px;
}

.hotel-location i{
    color:#e6a500;
    margin-right:5px;
}

.hotel-slider{
    overflow:hidden;
    border-radius:15px;
    margin-bottom:25px;
}

.hotel-slider img{
    height:500px;
    object-fit:cover;
}

.hotel-content-box{
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.hotel-price-area{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:15px;
}

.starting{
    color:#777;
    font-size:14px;
}

.hotel-price-area h3{
    font-size:34px;
    margin:0;
    color:#e6a500;
    font-weight:700;
}

.hotel-price-area h3 span{
    font-size:16px;
    color:#777;
}

.book-btn{
    background:linear-gradient(45deg,#e6a500,#271a07);
    color:#fff;
    padding:14px 30px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
}

.book-btn:hover{
    color:#fff;
}

.hotel-description{
    margin-bottom:30px;
}

.hotel-description h4,
.hotel-amenities h4,
.room-details h4{
    margin-bottom:15px;
    font-size:24px;
    font-weight:700;
}

.hotel-description p{
    line-height:1.8;
    color:#666;
}

.hotel-amenities{
    margin-bottom:30px;
}

.amenity-item{
    background:#f7f7f7;
    padding:14px;
    border-radius:10px;
    margin-bottom:15px;
    font-weight:500;
}

.amenity-item i{
    color:#e6a500;
    margin-right:8px;
}

.room-details ul{
    padding-left:18px;
}

.room-details ul li{
    margin-bottom:10px;
    color:#555;
}

.booking-sidebar{
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    position:sticky;
    top:100px;
}

.booking-sidebar h4{
    margin-bottom:25px;
    font-size:28px;
    font-weight:700;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    margin-bottom:8px;
    font-weight:600;
    display:block;
}

.form-control{
    height:50px;
    border-radius:8px;
    border:1px solid #ddd;
}

.sidebar-book-btn{
    width:100%;
    border:none;
    background:linear-gradient(45deg,#e6a500,#271a07);
    color:#fff;
    height:52px;
    border-radius:8px;
    font-weight:600;
    margin-top:10px;
}

.hotel-help-box{
    margin-top:30px;
    padding-top:25px;
    border-top:1px solid #eee;
}

.hotel-help-box h5{
    margin-bottom:15px;
    font-size:20px;
}

.hotel-help-box a{
    display:block;
    margin-bottom:12px;
    color:#444;
    text-decoration:none;
    font-weight:500;
}

.hotel-help-box i{
    color:#e6a500;
    margin-right:8px;
}

/* RESPONSIVE */

@media(max-width:991px){

    .hotel-title{
        font-size:28px;
    }

    .hotel-slider img{
        height:320px;
    }

    .booking-sidebar{
        position:relative;
        top:0;
    }
}

@media(max-width:767px){

    .hotel-content-box{
        padding:20px;
    }

    .hotel-price-area{
        flex-direction:column;
        align-items:flex-start;
    }

    .hotel-slider img{
        height:240px;
    }

    .hotel-title{
        font-size:24px;
    }

    .hotel-description h4,
    .hotel-amenities h4,
    .room-details h4{
        font-size:20px;
    }

}

</style>

      <!--================= Hotel Details Section Start =================-->
      <section class="hotel-details-section space">
         <div class="container">
            <div class="row g-4">

               <!-- LEFT SIDE -->
               <div class="col-lg-8">

                  <!-- HOTEL TITLE -->
                  <div class="hotel-top-area">
                     <h2 class="hotel-title">
                        Hotel Watson Inn - Varanasi
                     </h2>

                     <div class="hotel-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Near Kashi Vishwanath Temple, Varanasi
                     </div>
                  </div>

                  <!-- IMAGE SLIDER -->
                  <div id="hotelSlider" class="carousel slide hotel-slider" data-bs-ride="carousel">

                     <div class="carousel-inner">

                        <div class="carousel-item active">
                           <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1400&auto=format&fit=crop" class="d-block w-100" alt="">
                        </div>

                        <div class="carousel-item">
                           <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?q=80&w=1400&auto=format&fit=crop" class="d-block w-100" alt="">
                        </div>

                        <div class="carousel-item">
                           <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1400&auto=format&fit=crop" class="d-block w-100" alt="">
                        </div>

                        <div class="carousel-item">
                           <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=1400&auto=format&fit=crop" class="d-block w-100" alt="">
                        </div>

                     </div>

                     <!-- BUTTONS -->
                     <button class="carousel-control-prev" type="button" data-bs-target="#hotelSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                     </button>

                     <button class="carousel-control-next" type="button" data-bs-target="#hotelSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                     </button>

                  </div>

                  <!-- HOTEL INFO -->
                  <div class="hotel-content-box">

                     <div class="hotel-price-area">
                        <div>
                           <span class="starting">Starting From</span>
                           <h3>₹2,499 <span>/ Night</span></h3>
                        </div>

                        <a href="#booknow" class="book-btn">
                           Book Now
                        </a>
                     </div>

                     <div class="hotel-description">
                        <h4>About Hotel</h4>

                        <p>
                           Experience luxury and comfort at Hotel Watson Inn,
                           located near the sacred Kashi Vishwanath Temple.
                           Enjoy spacious AC rooms, free WiFi, delicious food,
                           and premium hospitality for your spiritual and family trip.
                        </p>
                     </div>

                     <!-- AMENITIES -->
                     <div class="hotel-amenities">

                        <h4>Hotel Amenities</h4>

                        <div class="row">

                           <div class="col-md-4 col-6">
                              <div class="amenity-item">
                                 <i class="fas fa-wifi"></i>
                                 Free WiFi
                              </div>
                           </div>

                           <div class="col-md-4 col-6">
                              <div class="amenity-item">
                                 <i class="fas fa-snowflake"></i>
                                 Air Conditioner
                              </div>
                           </div>

                           <div class="col-md-4 col-6">
                              <div class="amenity-item">
                                 <i class="fas fa-utensils"></i>
                                 Restaurant
                              </div>
                           </div>

                           <div class="col-md-4 col-6">
                              <div class="amenity-item">
                                 <i class="fas fa-parking"></i>
                                 Free Parking
                              </div>
                           </div>

                           <div class="col-md-4 col-6">
                              <div class="amenity-item">
                                 <i class="fas fa-tv"></i>
                                 Smart TV
                              </div>
                           </div>

                           <div class="col-md-4 col-6">
                              <div class="amenity-item">
                                 <i class="fas fa-concierge-bell"></i>
                                 Room Service
                              </div>
                           </div>

                        </div>

                     </div>

                     <!-- ROOM DETAILS -->
                     <div class="room-details">

                        <h4>Room Details</h4>

                        <ul>
                           <li>✔ Deluxe AC Room</li>
                           <li>✔ King Size Bed</li>
                           <li>✔ Attached Bathroom</li>
                           <li>✔ Hot & Cold Water</li>
                           <li>✔ Temple View Rooms Available</li>
                        </ul>

                     </div>

                  </div>

               </div>

               <!-- RIGHT SIDE -->
               <div class="col-lg-4">

                  <div class="booking-sidebar" id="booknow">

                     <h4>Quick Booking</h4>

                     <form action="hotel-booking-mail.php" method="post">

                        <div class="form-group">
                           <label>Your Name</label>
                           <input type="text" class="form-control" placeholder="Enter Name">
                        </div>

                        <div class="form-group">
                           <label>Phone Number</label>
                           <input type="text" class="form-control" placeholder="Enter Number">
                        </div>

                        <div class="form-group">
                           <label>Check In</label>
                           <input type="date" class="form-control">
                        </div>

                        <div class="form-group">
                           <label>Check Out</label>
                           <input type="date" class="form-control">
                        </div>

                        <div class="form-group">
                           <label>Guests</label>
                           <select class="form-control">
                              <option>1 Guest</option>
                              <option>2 Guests</option>
                              <option>3 Guests</option>
                              <option>4 Guests</option>
                           </select>
                        </div>

                        <button type="submit" class="sidebar-book-btn">
                           Confirm Booking
                        </button>

                     </form>

                     <!-- CONTACT -->
                     <div class="hotel-help-box">

                        <h5>Need Help?</h5>

                        <a href="tel:+916398987195">
                           <i class="fas fa-phone-alt"></i>
                           +91 63989 87195
                        </a>

                        <a href="https://wa.me/916398987195" target="_blank">
                           <i class="fab fa-whatsapp"></i>
                           WhatsApp Support
                        </a>

                     </div>

                  </div>

               </div>

            </div>
         </div>
      </section>
<!--================= Hotel Details Section End =================-->



     
     
      <!--================= Awards Area end =================-->
    </main>
    <!-- ================= Footer Start ================= -->


<?php include('footer.php'); ?>