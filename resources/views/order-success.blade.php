
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed | DivyaMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .success-section {
            background: #fffaf6;
            padding: 65px 0 80px;
            min-height: 75vh;
        }

        .success-container {
            max-width: 850px;
            margin: auto;
        }

        .success-card {
            background: #fff;
            border: 1px solid #f0e2db;
            border-radius: 18px;
            padding: 45px 35px;
            text-align: center;
            box-shadow: 0 12px 35px rgba(59,38,56,.06);
        }

        .success-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 22px;
            background: #eaf8ef;
            color: #26965d;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            animation: successPop .6s ease;
        }

        @keyframes successPop {
            0% { transform: scale(.5); opacity: 0; }
            70% { transform: scale(1.15); }
            100% { transform: scale(1); opacity: 1; }
        }

        .success-card h2 {
            color: #3b2638;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .success-card h2 span {
            color: #ff6b21;
        }

        .success-card > p {
            color: #887b80;
            font-size: 14px;
            line-height: 1.7;
        }

        .order-number-box {
            display: inline-block;
            background: #fff7f0;
            border: 1px dashed #ffb27e;
            border-radius: 9px;
            padding: 13px 25px;
            margin: 18px 0 25px;
        }

        .order-number-box small {
            display: block;
            color: #887b80;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .order-number-box strong {
            display: block;
            color: #3b2638;
            font-size: 20px;
            margin-top: 5px;
        }

        .success-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin: 15px 0 30px;
            text-align: left;
        }

        .success-detail-item {
            background: #fffaf6;
            border: 1px solid #f0e2db;
            border-radius: 9px;
            padding: 15px;
        }

        .success-detail-item span {
            display: block;
            color: #887b80;
            font-size: 10px;
            margin-bottom: 6px;
        }

        .success-detail-item strong {
            color: #3b2638;
            font-size: 13px;
        }

        .success-progress {
            text-align: left;
            background: #fff;
            border: 1px solid #f0e2db;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .success-progress h5 {
            color: #3b2638;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 23px;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
        }

        .progress-steps::before {
            content: "";
            position: absolute;
            height: 3px;
            background: #e9ddd7;
            left: 10%;
            right: 10%;
            top: 17px;
        }

        .progress-step {
            position: relative;
            z-index: 1;
            width: 25%;
            text-align: center;
        }

        .progress-step i {
            display: flex;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            background: #eaf8ef;
            color: #26965d;
            border: 2px solid #26965d;
            margin: 0 auto 9px;
            font-size: 15px;
        }

        .progress-step strong {
            display: block;
            color: #3b2638;
            font-size: 11px;
        }

        .progress-step small {
            color: #887b80;
            font-size: 9px;
        }

        .success-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .success-buttons a {
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-track {
            background: #3b2638;
            color: #fff;
        }

        .btn-track:hover {
            background: #ff6b21;
            color: #fff;
        }

        .btn-shop {
            background: #ff6b21;
            color: #fff;
        }

        .btn-shop:hover {
            background: #3b2638;
            color: #fff;
        }

        .success-help {
            margin-top: 25px;
            color: #887b80;
            font-size: 11px;
        }

        .success-help a {
            color: #ff6b21;
            text-decoration: none;
            font-weight: 600;
        }

        @media(max-width: 575px) {
            .success-section {
                padding: 35px 12px 50px;
            }

            .success-card {
                padding: 30px 16px;
            }

            .success-card h2 {
                font-size: 24px;
            }

            .success-icon {
                width: 75px;
                height: 75px;
                font-size: 37px;
            }

            .success-details {
                grid-template-columns: 1fr;
            }

            .success-detail-item {
                padding: 12px;
            }

            .progress-step strong {
                font-size: 9px;
            }

            .progress-step small {
                font-size: 8px;
            }

            .progress-steps::before {
                left: 12%;
                right: 12%;
            }

            .success-buttons a {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- Add your existing website header here -->

<section class="success-section">
    <div class="container success-container">

        <div class="success-card">

            <div class="success-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <h2>Thank You! <span>Order Placed</span></h2>

            <p>
                Your order has been successfully placed.
                We are getting your items ready for delivery.
            </p>

            <div class="order-number-box">
                <small>YOUR ORDER NUMBER</small>
                <strong>#DM20261127001</strong>
            </div>

            <div class="success-details">

                <div class="success-detail-item">
                    <span>Order Date</span>
                    <strong>27 Nov 2026</strong>
                </div>

                <div class="success-detail-item">
                    <span>Payment Method</span>
                    <strong>Cash on Delivery</strong>
                </div>

                <div class="success-detail-item">
                    <span>Total Amount</span>
                    <strong>₹3,796</strong>
                </div>

            </div>

            <!-- Order Progress -->
            <div class="success-progress">

                <h5>Order Status</h5>

                <div class="progress-steps">

                    <div class="progress-step">
                        <i class="bi bi-check-lg"></i>
                        <strong>Confirmed</strong>
                        <small>Order placed</small>
                    </div>

                    <div class="progress-step">
                        <i class="bi bi-box-seam"></i>
                        <strong>Processing</strong>
                        <small>Preparing items</small>
                    </div>

                    <div class="progress-step">
                        <i class="bi bi-truck"></i>
                        <strong>Shipped</strong>
                        <small>On the way</small>
                    </div>

                    <div class="progress-step">
                        <i class="bi bi-house-check"></i>
                        <strong>Delivered</strong>
                        <small>At your door</small>
                    </div>

                </div>

            </div>

            <div class="success-buttons">

                <a href="{{ route('track') }}" class="btn-track">
                    <i class="bi bi-box-seam"></i>
                    Track Your Order
                </a>

                <a href="{{ route('products') }}" class="btn-shop">
                    <i class="bi bi-bag"></i>
                    Continue Shopping
                </a>

            </div>

            <div class="success-help">
                Need help with your order?
                <a href="{{ route('contact') }}">Contact Support</a>
            </div>

        </div>

    </div>
</section>

<!-- Add your existing website footer here -->

</body>
</html>
