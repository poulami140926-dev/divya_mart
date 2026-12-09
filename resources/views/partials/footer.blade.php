    <!-- FOOTER -->

    <footer class="premium-footer">
      <!-- NEWSLETTER -->


      <!-- MAIN FOOTER -->
      <div class="footer-main">
        <div class="container">
          <div class="row g-4">
            <!-- BRAND -->
            <div class="col-lg-4 col-md-6">
              <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="DivyaMart Logo" />
              </a>

              <p class="footer-description">
                Your ultimate destination for smart electronics, innovative EV
                accessories, home appliances and premium puja electronics.
                Bringing technology closer to your everyday life.
              </p>

              <div class="footer-contact">
                <div>
                  <i class="bi bi-geo-alt-fill"></i>
                  <span>India</span>
                </div>
                <div>
                  <i class="bi bi-telephone-fill"></i>
                  <span>+91 9876543210</span>
                </div>
                <div>
                  <i class="bi bi-envelope-fill"></i>
                  <span>info@DivyaMart.com</span>
                </div>
              </div>

              <div class="footer-social">
                <a href="#" aria-label="Facebook"
                  ><i class="bi bi-facebook"></i
                ></a>
                <a href="#" aria-label="Instagram"
                  ><i class="bi bi-instagram"></i
                ></a>
                <a href="#" aria-label="YouTube"
                  ><i class="bi bi-youtube"></i
                ></a>
                <a href="#" aria-label="WhatsApp"
                  ><i class="bi bi-whatsapp"></i
                ></a>
                <a href="#" aria-label="Twitter"
                  ><i class="bi bi-twitter-x"></i
                ></a>
              </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="col-6 col-lg-2 col-md-3">
              <h5 class="footer-heading">Quick Links</h5>

              <ul class="footer-links">
                <li>
                  <a href="{{ route('home') }}"><i class="bi bi-chevron-right"></i> Home</a>
                </li>
                <li>
                  <a href="{{ route('about') }}"><i class="bi bi-chevron-right"></i> About Us</a>
                </li>
                <li>
                  <a href="{{ route('products') }}"
                    ><i class="bi bi-chevron-right"></i> All Products</a
                  >
                </li>
                <li>
                  <a href="{{ route('products') }}"
                    ><i class="bi bi-chevron-right"></i> New Arrivals</a
                  >
                </li>
                <li>
                  <a href="{{ route('products') }}"
                    ><i class="bi bi-chevron-right"></i> Best Sellers</a
                  >
                </li>
                <li>
                  <a href="{{ route('contact') }}"><i class="bi bi-chevron-right"></i> Contact Us</a>
                </li>
                <li>
                  <a href="{{ route('seller.join') }}"><i class="bi bi-chevron-right"></i> Join as Seller</a>
                </li>
              </ul>
            </div>

            <!-- CATEGORIES -->
            <div class="col-6 col-lg-3 col-md-3">
              <h5 class="footer-heading">Our Categories</h5>

              <ul class="footer-links">
                <li>
                  <a href="{{ route('products') }}"
                    ><i class="bi bi-chevron-right"></i> Mobile & Gadgets</a
                  >
                </li>
                <li>
                  <a href="{{ route('products') }}"
                    ><i class="bi bi-chevron-right"></i> Computer & Laptop</a
                  >
                </li>
                <li>
                  <a href="{{ route('products') }}"
                    ><i class="bi bi-chevron-right"></i> Home Electronics</a
                  >
                </li>
                <li>
                  <a href="{{ route('products.ev') }}"
                    ><i class="bi bi-chevron-right"></i> EV Accessories</a
                  >
                </li>
                <li>
                  <a href="{{ route('products.puja') }}"
                    ><i class="bi bi-chevron-right"></i> Puja Electronics</a
                  >
                </li>
                <li>
                  <a href="{{ route('products') }}"
                    ><i class="bi bi-chevron-right"></i> Sound & Lighting</a
                  >
                </li>
              </ul>
            </div>

            <!-- SUPPORT -->
            <div class="col-lg-3 col-md-6">
              <h5 class="footer-heading">Customer Support</h5>

              <ul class="footer-links">
                <li>
                  <a href="{{ auth()->guard('web')->check() ? route('account') : route('login') }}"><i class="bi bi-chevron-right"></i> My Account</a>
                </li>
                <li>
                  <a href="{{ route('track') }}"
                    ><i class="bi bi-chevron-right"></i> Track My Order</a
                  >
                </li>
                <li>
                  <a href="{{ route('shopping-guide') }}"
                    ><i class="bi bi-chevron-right"></i> Shopping Guide</a
                  >
                </li>
                <li>
                  <a href="{{ route('return-refund') }}"
                    ><i class="bi bi-chevron-right"></i> Return & Refund</a
                  >
                </li>
                <li>
                  <a href="{{ route('privacy-policy') }}"
                    ><i class="bi bi-chevron-right"></i> Privacy Policy</a
                  >
                </li>
                <li>
                  <a href="{{ route('terms-and-conditions') }}"
                    ><i class="bi bi-chevron-right"></i> Terms & Conditions</a
                  >
                </li>
              </ul>

              <div class="footer-help">
                <i class="bi bi-headset"></i>
                <div>
                  <small>Need Help?</small>
                  <h6>+91 9876543210</h6>
                </div>
              </div>

              <a href="{{ route('seller.join') }}" class="footer-help footer-seller-link">
                <i class="bi bi-shop-window"></i>
                <div>
                  <small>Grow With DivyaMart</small>
                  <h6>Join as Seller <i class="bi bi-arrow-right"></i></h6>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- FOOTER BENEFITS -->
      <div class="footer-benefits">
        <div class="container">
          <div class="row g-3">
            <div class="col-6 col-md-3">
              <div class="benefit-item">
                <i class="bi bi-truck"></i>
                <div>
                  <h6>Fast Delivery</h6>
                  <p>Across India</p>
                </div>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <div class="benefit-item">
                <i class="bi bi-shield-check"></i>
                <div>
                  <h6>Secure Payment</h6>
                  <p>Safe Transactions</p>
                </div>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <div class="benefit-item">
                <i class="bi bi-arrow-repeat"></i>
                <div>
                  <h6>Easy Returns</h6>
                  <p>Simple Return Policy</p>
                </div>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <div class="benefit-item">
                <i class="bi bi-headset"></i>
                <div>
                  <h6>24/7 Support</h6>
                  <p>Always Here To Help</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- COPYRIGHT -->
      <div class="footer-bottom">
        <div class="container">
          <div class="row align-items-center g-3">
            <div class="col-md-6 text-center text-md-start">
              <p>© 2026 <strong>DivyaMart</strong>. All Rights Reserved.</p>
            </div>

            <div class="col-md-6 text-center text-md-end">
              <span class="payment-label">WE ACCEPT</span>

              <span class="payment-icons">
                <i class="bi bi-credit-card-2-front"></i>
                <i class="bi bi-paypal"></i>
                <i class="bi bi-wallet2"></i>
                <i class="bi bi-currency-rupee"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </footer>
