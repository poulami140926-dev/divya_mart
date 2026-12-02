@extends('layouts.app')

@section('title', 'Divya Mart')

@section('content')
<!-- PREMIUM CONTACT BANNER -->
    <section class="contact-banner">
      <div class="container">
        <div class="contact-banner-inner">
          <!-- LEFT CONTENT -->
          <div class="contact-banner-content">
            <span class="contact-tag">
              <i class="bi bi-headset"></i>
              WE ARE HERE TO HELP
            </span>

            <h1>Let's Talk <span>With Us</span></h1>

            <p>
              Have questions about electronics, EV products or Puja accessories?
              Our team is always ready to assist you.
            </p>

            <div class="contact-breadcrumb">
              <a href="{{ route('home') }}">Home</a>
              <i class="bi bi-chevron-right"></i>
              <span>Contact Us</span>
            </div>

            <div class="contact-banner-features">
              <div>
                <i class="bi bi-headset"></i>
                <span>Expert Support</span>
              </div>
              <div>
                <i class="bi bi-clock"></i>
                <span>Quick Response</span>
              </div>
            </div>
          </div>

          <!-- RIGHT IMAGE -->
          <div class="contact-banner-image">
            <div class="banner-image-glow"></div>

            <img
              src="{{ asset('img/contact.png') }}"
              alt="DivyaMart Customer Support and Electronics"
            />

            <div class="banner-floating-card">
              <div class="banner-floating-icon">
                <i class="bi bi-chat-heart-fill"></i>
              </div>
              <div>
                <strong>We're Here!</strong>
                <small>How can we help you?</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="contact-form-section">
      <div class="container">
        <div class="contact-form-wrapper">
          <div class="row g-0">
            <!-- LEFT CONTACT DETAILS -->
            <div class="col-lg-5">
              <div class="contact-left-panel">
                <span class="contact-left-tag">
                  <i class="bi bi-headset"></i>
                  CONTACT INFORMATION
                </span>

                <h2>Let's Connect With Us</h2>

                <p class="contact-left-description">
                  Have questions about our products or services? Feel free to
                  contact us. We're always happy to help.
                </p>

                <!-- ADDRESS -->
                <div class="contact-detail-item">
                  <div class="contact-detail-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                  </div>
                  <div class="contact-detail-text">
                    <h6>Our Address</h6>
                    <p>Your Business Address Here, India</p>
                  </div>
                </div>

                <!-- PHONE -->
                <div class="contact-detail-item">
                  <div class="contact-detail-icon">
                    <i class="bi bi-telephone-fill"></i>
                  </div>
                  <div class="contact-detail-text">
                    <h6>Phone Number</h6>
                    <a href="tel:+919876543210"> +91 9876543210 </a>
                  </div>
                </div>

                <!-- EMAIL -->
                <div class="contact-detail-item">
                  <div class="contact-detail-icon">
                    <i class="bi bi-envelope-fill"></i>
                  </div>
                  <div class="contact-detail-text">
                    <h6>Email Address</h6>
                    <a href="mailto:info@divyamart.com"> info@divyamart.com </a>
                  </div>
                </div>

                <!-- BUSINESS HOURS -->
                <div class="contact-detail-item">
                  <div class="contact-detail-icon">
                    <i class="bi bi-clock-fill"></i>
                  </div>
                  <div class="contact-detail-text">
                    <h6>Business Hours</h6>
                    <p>Monday - Saturday</p>
                    <p>10:00 AM - 7:00 PM</p>
                  </div>
                </div>

                <!-- SOCIAL -->
                <div class="contact-social">
                  <span>Follow Us</span>
                  <div class="contact-social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-whatsapp"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <!-- RIGHT CONTACT FORM -->
            <div class="col-lg-7">
              <div class="contact-form-content">
                <div class="form-heading">
                  <span>SEND US A MESSAGE</span>
                  <h3>Get In Touch</h3>
                  <p>
                    Fill out the form below and our team will get back to you
                    shortly.
                  </p>
                </div>

                <form id="contactForm" onsubmit="submitContact(event)">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label>Full Name *</label>
                      <div class="contact-input">
                        <i class="bi bi-person"></i>
                        <input
                          type="text"
                          name="name"
                          placeholder="Enter your name"
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <label>Email Address *</label>
                      <div class="contact-input">
                        <i class="bi bi-envelope"></i>
                        <input
                          type="email"
                          name="email"
                          placeholder="Enter your email"
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <label>Phone Number *</label>
                      <div class="contact-input">
                        <i class="bi bi-telephone"></i>
                        <input
                          type="tel"
                          name="phone"
                          placeholder="Enter phone number"
                          pattern="[0-9+\-\s]{10,16}"
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <label>Subject *</label>
                      <div class="contact-input">
                        <i class="bi bi-list-task"></i>
                        <select name="subject" required>
                          <option value="">Select Subject</option>
                          <option>Product Enquiry</option>
                          <option>Order Related</option>
                          <option>Electronics</option>
                          <option>Astrology Products</option>
                          <option>Puja Accessories</option>
                          <option>Payment Related</option>
                          <option>Return & Refund</option>
                          <option>Other</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-12">
                      <label>Message *</label>
                      <div class="contact-input textarea-input">
                        <i class="bi bi-chat-left-text"></i>
                        <textarea
                          name="message"
                          rows="5"
                          placeholder="Write your message..."
                          required
                        ></textarea>
                      </div>
                    </div>

                    <div class="col-12">
                      <button type="submit" class="contact-submit-btn">
                        SEND MESSAGE
                        <i class="bi bi-arrow-right"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- YOUR EXISTING FOOTER HERE -->
@endsection
