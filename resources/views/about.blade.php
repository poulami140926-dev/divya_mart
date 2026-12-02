@extends('layouts.app')

@section('title', 'DivyaMart - Electronics & Puja Store')

@section('content')
<!-- ABOUT PAGE BANNER -->
    <section class="about-banner">
      <div class="container">
        <div class="about-banner-inner">
          <div class="about-banner-content">
            <span class="about-tag">
              <i class="bi bi-stars"></i>
              ABOUT DIVYAMART
            </span>

            <h1>
              Your Trusted Destination
              <span>For Everything You Love</span>
            </h1>

            <p>
              From modern electronics to astrology and Puja accessories,
              DivyaMart brings quality, convenience and trust together under one
              roof.
            </p>

            <div class="about-breadcrumb">
              <a href="{{ route('home') }}">Home</a>
              <i class="bi bi-chevron-right"></i>
              <span>About Us</span>
            </div>
          </div>

          <div class="about-banner-image">
            <div class="about-image-glow"></div>
            <img src="{{ asset('img/abt.png') }}" alt="DivyaMart Shopping Experience" />
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT INTRO -->
    <section class="about-intro-section">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <div class="about-intro-image">
              <img src="{{ asset('img/abt2.png') }}" alt="About DivyaMart" />

              <div class="about-image-badge">
                <i class="bi bi-heart-fill"></i>
                <div>
                  <strong>Customer First</strong>
                  <small>Your happiness matters</small>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="about-intro-content">
              <span class="about-section-tag"> WHO WE ARE </span>

              <h2>
                Welcome To
                <span>DivyaMart</span>
              </h2>

              <p>
                DivyaMart is your online shopping destination for electronics,
                astrology products and Puja accessories. We aim to make shopping
                simple, convenient and enjoyable.
              </p>

              <p>
                Whether you are looking for everyday electronic essentials,
                useful gadgets, spiritual products or Puja accessories, we bring
                different shopping needs together in one convenient place.
              </p>

              <p>
                Our focus is on product quality, customer satisfaction and a
                smooth shopping experience.
              </p>

              <a href="{{ route('products') }}" class="about-shop-btn">
                EXPLORE OUR PRODUCTS
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- OUR MISSION VISION -->

    <section class="about-mission-section">
      <div class="container">
        <div class="about-heading">
          <span>OUR PURPOSE</span>
          <h2>What Drives DivyaMart</h2>
          <p>Our values shape everything we do.</p>
        </div>

        <div class="row g-4">
          <!-- MISSION -->
          <div class="col-md-6">
            <div class="about-purpose-card mission-card">
              <div class="purpose-card-top">
                <div class="purpose-icon">
                  <i class="bi bi-bullseye"></i>
                </div>
                <span class="purpose-number">01</span>
              </div>

              <span class="purpose-label">OUR MISSION</span>
              <h3>Making Shopping Better</h3>

              <p>
                To make quality products accessible through a convenient
                shopping experience, offering a diverse range of electronics,
                astrology and Puja accessories while keeping customer
                satisfaction at the centre of everything we do.
              </p>

              <div class="purpose-bottom">
                <span>Quality</span>
                <span>Convenience</span>
                <span>Trust</span>
              </div>

              <i class="bi bi-bullseye purpose-watermark"></i>
            </div>
          </div>

          <!-- VISION -->
          <div class="col-md-6">
            <div class="about-purpose-card vision-card">
              <div class="purpose-card-top">
                <div class="purpose-icon">
                  <i class="bi bi-eye"></i>
                </div>
                <span class="purpose-number">02</span>
              </div>

              <span class="purpose-label">OUR VISION</span>
              <h3>Building Lasting Trust</h3>

              <p>
                To become a trusted shopping destination where customers can
                discover useful products, enjoy convenient shopping and build
                lasting relationships with a brand they can rely on.
              </p>

              <div class="purpose-bottom">
                <span>Growth</span>
                <span>Innovation</span>
                <span>Relationships</span>
              </div>

              <i class="bi bi-eye purpose-watermark"></i>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- OUR CATEGORIES -->
    <section class="about-category-section">
      <div class="container">
        <div class="about-heading">
          <span>EXPLORE DIVYAMART</span>
          <h2>Everything Under One Roof</h2>
          <p>Discover our different shopping categories.</p>
        </div>

        <div class="row g-4">
          <div class="col-md-4">
            <div class="about-category-card">
              <div class="about-category-image">
                <img src="{{ asset('img/e1.png') }}" />
              </div>
              <h4>Electronics</h4>
              <p>
                Explore gadgets, electronic accessories and everyday technology
                essentials.
              </p>
              <a href="{{ route('products') }}">
                Explore Products
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-md-4">
            <div class="about-category-card">
              <div class="about-category-image">
                <img src="{{ asset('img/a1.png') }}" />
              </div>
              <h4>Astrology</h4>
              <p>
                Discover astrology-related products and spiritual essentials.
              </p>
              <a href="{{ route('products') }}">
                Explore Products
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-md-4">
            <div class="about-category-card">
              <div class="about-category-image">
                <img src="{{ asset('img/p1.png') }}" />
              </div>
              <h4>Puja Accessories</h4>
              <p>
                Find accessories and essentials for your Puja and devotional
                needs.
              </p>
              <a href="{{ route('products') }}">
                Explore Products
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- WHY CHOOSE US -->

    <section class="about-choose-section">
      <div class="container">
        <div class="row align-items-center g-5">
          <!-- LEFT CONTENT -->
          <div class="col-lg-6">
            <div class="about-choose-content">
              <span class="choose-tag">
                <i class="bi bi-stars"></i>
                WHY DIVYAMART
              </span>

              <h2>Why Choose <span>DivyaMart?</span></h2>

              <p class="choose-intro">
                We bring convenience, quality and variety together to make your
                shopping experience simple and enjoyable.
              </p>

              <div class="choose-feature-list">
                <div class="choose-feature-item">
                  <div class="choose-feature-icon">
                    <i class="bi bi-bag-check-fill"></i>
                  </div>
                  <div>
                    <h5>Wide Product Range</h5>
                    <p>
                      Explore electronics, gadgets, astrology and Puja
                      accessories all in one place.
                    </p>
                  </div>
                  <i class="bi bi-arrow-up-right feature-arrow"></i>
                </div>

                <div class="choose-feature-item">
                  <div class="choose-feature-icon">
                    <i class="bi bi-shield-check"></i>
                  </div>
                  <div>
                    <h5>Quality Focus</h5>
                    <p>
                      We focus on useful products with attention to quality and
                      value.
                    </p>
                  </div>
                  <i class="bi bi-arrow-up-right feature-arrow"></i>
                </div>

                <div class="choose-feature-item">
                  <div class="choose-feature-icon">
                    <i class="bi bi-headset"></i>
                  </div>
                  <div>
                    <h5>Customer Support</h5>
                    <p>
                      Our team is ready to assist you with product and order
                      enquiries.
                    </p>
                  </div>
                  <i class="bi bi-arrow-up-right feature-arrow"></i>
                </div>

                <div class="choose-feature-item">
                  <div class="choose-feature-icon">
                    <i class="bi bi-phone-fill"></i>
                  </div>
                  <div>
                    <h5>Easy Shopping</h5>
                    <p>
                      Enjoy a simple, convenient and responsive online shopping
                      experience.
                    </p>
                  </div>
                  <i class="bi bi-arrow-up-right feature-arrow"></i>
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT IMAGE -->
          <div class="col-lg-6">
            <div class="about-choose-image">
              <div class="choose-image-bg"></div>

              <img src="{{ asset('img/why.png') }}" alt="Why Choose DivyaMart" />

              <div class="choose-floating-card">
                <div class="choose-floating-icon">
                  <i class="bi bi-heart-fill"></i>
                </div>
                <div>
                  <strong>Shopping Made Easy</strong>
                  <small>Everything under one roof</small>
                </div>
              </div>

              <div class="choose-image-decoration">
                <i class="bi bi-stars"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT CTA -->
    <section class="about-cta-section">
      <div class="container">
        <div class="about-cta-content">
          <div>
            <span>START YOUR SHOPPING JOURNEY</span>
            <h2>Discover Something Special Today!</h2>
            <p>
              Explore our collection and find products that match your everyday
              needs.
            </p>
          </div>

          <a href="{{ route('products') }}" class="about-cta-btn">
            SHOP NOW
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </section>
@endsection
