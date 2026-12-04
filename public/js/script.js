
document.addEventListener("DOMContentLoaded", function () {

    const revealElements = document.querySelectorAll(
        ".category-section, .promo-card, .products-section, .service-box, .section-heading"
    );

    revealElements.forEach(function (element) {
        element.classList.add("reveal");
    });

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add("active");

                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.12
    });

    revealElements.forEach(function (element) {
        observer.observe(element);
    });

});


let cartCount = 0;

function addCart() {
    cartCount++;
    document.getElementById("cartCount").innerText = cartCount;
    const mobileCartCount = document.getElementById("mobileCartCount");
    if (mobileCartCount) {
        mobileCartCount.innerText = cartCount;
    }
}

// IMAGE GALLERY

const mainImage = document.getElementById("mainProductImage");
let zoomLevel = 1;

function changeImage(element) {
    mainImage.src = element.src.replace("w=200", "w=900");

    document.querySelectorAll(".product-thumbnails img").forEach((img) => {
        img.classList.remove("active");
    });

    element.classList.add("active");
    resetZoom();
}

// ZOOM IN / OUT

function zoomIn() {
    zoomLevel = Math.min(zoomLevel + 0.2, 2.5);
    mainImage.style.transform = `scale(${zoomLevel})`;
}

function zoomOut() {
    zoomLevel = Math.max(zoomLevel - 0.2, 1);
    mainImage.style.transform = `scale(${zoomLevel})`;
}

function resetZoom() {
    zoomLevel = 1;
    mainImage.style.transform = "scale(1)";
}

// QUANTITY

function changeQty(value) {
    const qty = document.getElementById("quantity");
    let current = parseInt(qty.value) || 1;

    current += value;
    qty.value = Math.max(1, Math.min(current, 99));
}

// WISHLIST

function toggleWishlist(button) {
    const icon = button.querySelector("i");
    icon.classList.toggle("bi-heart");
    icon.classList.toggle("bi-heart-fill");
}

// CART

function addCart() {
    const qty = document.getElementById("quantity");
    alert("Product added to cart! Quantity: " + (qty ? qty.value : 1));
}

function buyNow() {
    alert("Redirecting to checkout...");
}

// RELATED PRODUCTS SLIDER

function slideRelated(direction) {
    const slider = document.getElementById("relatedSlider");

    const item = slider.querySelector(".related-item");
    if (!item) return;

    const gap = parseFloat(getComputedStyle(slider).gap) || 0;
    const distance = item.getBoundingClientRect().width + gap;

    slider.scrollBy({
        left: distance * direction,
        behavior: "smooth",
    });
}
function togglePassword(id,button) {

    const input = document.getElementById(id);
    const icon = button.querySelector("i");

    if(input.type === "password") {

        input.type = "text";

        icon.classList.replace("bi-eye","bi-eye-slash");

    } else {

        input.type = "password";

        icon.classList.replace("bi-eye-slash","bi-eye");

    }

}
document.querySelectorAll('.wishlist-remove').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const card = this.closest('.col-xl-3');

        if (card) {
            card.remove();
        }

        updateWishlistCount();
    });
});

document.querySelector('.clear-wishlist')?.addEventListener('click', function () {
    if (confirm('Are you sure you want to clear your wishlist?')) {
        document.querySelectorAll('.wishlist-section .col-xl-3')
            .forEach(card => card.remove());

        updateWishlistCount();
    }
});

function updateWishlistCount() {
    const count = document.querySelectorAll('.wishlist-card').length;

    document.querySelector('.wishlist-count span').textContent =
        count + ' Items Saved';

    document.querySelector('.wishlist-toolbar strong').textContent =
        count + ' Products';

    document.querySelector('.wishlist-toolbar > span').innerHTML =
        '<strong>' + count + ' Products</strong> in your wishlist';
}
document.addEventListener("DOMContentLoaded", function () {

    function calculateCart() {
        let subtotal = 0;
        let totalItems = 0;

        document.querySelectorAll(".cart-item").forEach(function (item) {
            const price = parseFloat(
                item.querySelector(".cart-product-price")
                    .textContent.replace(/[₹,]/g, "")
            ) || 0;

            const qtyInput = item.querySelector(".cart-quantity input");
            const qty = Math.max(1, parseInt(qtyInput.value) || 1);

            qtyInput.value = qty;

            const itemTotal = price * qty;
            subtotal += itemTotal;
            totalItems += qty;

            item.querySelector(".cart-subtotal").textContent =
                "₹" + itemTotal.toLocaleString("en-IN");
        });

        const discount = subtotal >= 2000 ? 200 : 0;
        const shipping = subtotal > 0 ? 0 : 0;
        const tax = 0;
        const total = subtotal - discount + shipping + tax;

        document.querySelector(".summary-row:nth-child(1) span").textContent =
            "Subtotal (" + totalItems + " Items)";

        document.querySelector(".summary-row:nth-child(1) strong").textContent =
            "₹" + subtotal.toLocaleString("en-IN");

        document.querySelector(".discount-value").textContent =
            "− ₹" + discount.toLocaleString("en-IN");

        document.querySelector(".summary-total strong").textContent =
            "₹" + total.toLocaleString("en-IN");

        document.querySelector(".cart-heading p").textContent =
            totalItems + " items are waiting for you.";
    }

    document.querySelectorAll(".cart-item").forEach(function (item) {

        const input = item.querySelector("input");
        const minus = item.querySelector(".qty-minus");
        const plus = item.querySelector(".qty-plus");

        plus.addEventListener("click", function () {
            input.value = (parseInt(input.value) || 1) + 1;
            calculateCart();
        });

        minus.addEventListener("click", function () {
            input.value = Math.max(1, (parseInt(input.value) || 1) - 1);
            calculateCart();
        });

        input.addEventListener("change", calculateCart);

        item.querySelector(".cart-remove").addEventListener("click", function () {
            item.remove();
            calculateCart();
        });
    });

    document.querySelector(".cart-clear-btn").addEventListener("click", function () {
        if (confirm("Are you sure you want to clear your cart?")) {
            document.querySelectorAll(".cart-item").forEach(item => item.remove());
            calculateCart();
        }
    });

    calculateCart();
});
document.getElementById("checkoutForm").addEventListener("submit", function(e) {
    e.preventDefault();

    if (!this.checkValidity()) {
        this.reportValidity();
        return;
    }

    alert("Demo checkout submitted. Connect your order API to place the order.");
});