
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
                <h1 class="breadcrumb-title">Payment</h1>
              </div>
              <div class="breadcrumb-menu">
                <ul class="custom-ul">
                  <li>
                    <a href="index.php">Home</a>
                  </li>
                  <li>Payment</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--================= Breadcrumb Area end =================-->

      <style>
        /* BOX */
.payment-box {
    border-radius: 12px;
}

/* LIST */
.payment-list li {
    padding: 6px 0;
    border-bottom: 1px dashed #ddd;
    font-size: 15px;
}

/* UPI TEXT */
.upi-id {
    font-size: 16px;
    font-weight: 500;
}

/* BUTTON */
.gradient-btn {
    background: linear-gradient(45deg, #e6a500, #271a07);
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
}

/* MOBILE */
@media (max-width: 768px) {
    .payment-box {
        text-align: center;
    }
}
      </style>

      <!--================= About Area start =================-->
      <section class="vs-about position-relative space bg-light">
        <div class="container">
          <div class="row g-4 align-items-center">

            <!-- LEFT: BANK DETAILS -->
            <div class="col-md-6">
              <div class="payment-box shadow p-4 rounded bg-white">

                <h4 class="mb-3">Bank Account Details</h4>

                <ul class="list-unstyled payment-list">
                  <li><strong>Account Name:</strong> Holy Kashi Tour & Travels</li>
                  <li><strong>Bank Name:</strong> State Bank of India</li>
                  <li><strong>Account Number:</strong> 12345678901</li>
                  <li><strong>IFSC Code:</strong> SBIN0001234</li>
                  <li><strong>Branch:</strong> Varanasi</li>
                </ul>

                <div class="alert alert-warning mt-3">
                  ⚠️ Please confirm payment on call after transfer
                </div>

              </div>
            </div>

            <!-- RIGHT: QR / UPI -->
            <div class="col-md-6 text-center">
              <div class="payment-box shadow p-4 rounded bg-white">

                <h4 class="mb-3">Pay via UPI</h4>

                <!-- QR IMAGE -->
                <img 
                  src="https://hexdocs.pm/qr_code/2.2.1/docs/qrcode.svg" 
                  alt="UPI QR Code" 
                  style="max-width: 220px; width: 100%;"
                  class="mb-3"
                />

                <!-- UPI ID -->
                <p class="upi-id">
                  UPI ID: <strong>holykashi@upi</strong>
                </p>

                <button class="btn gradient-btn text-white mt-2"
                  onclick="copyUPI()">
                  Copy UPI ID
                </button>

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

<script>
function copyUPI() {
  navigator.clipboard.writeText("holykashi@upi");
  alert("UPI ID Copied!");
}
</script>