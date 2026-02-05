
function welcomeUser() {
  setTimeout(() => {
    const welcomeEl = document.getElementById("welcomeMessage");
    if (welcomeEl) {
      welcomeEl.innerHTML = " Welcome to <b>A & A Naturals</b> — Discover the beauty of nature!";
    }
  }, 2000);
}

function showDate() {
  const dateEl = document.getElementById("todayDate");
  if (dateEl) {
    const today = new Date();
    dateEl.innerText = "  " + today.toDateString();
  }
}


const offers = [
  " 20% off on Honey Products!",
  " Buy 1 Get 1 Free on Herbal Soaps!",
  " Flat 25% off on Organic Tea!",
  " Free Shipping on orders above Rs. 1500!"
];
let index = 0;
let offerInterval;

function startOffers() {
  const offerEl = document.getElementById("offer");
  if (!offerEl) return;

  offerInterval = setInterval(() => {
    offerEl.innerText = offers[index];
    index = (index + 1) % offers.length;
  }, 3000);
}

function stopOffers() {
  clearInterval(offerInterval);
  const offerEl = document.getElementById("offer");
  if (offerEl) {
    offerEl.innerText = "Offer updates stopped. Check back later!";
  }
}
function showBenefits() {
  const benefitsEl = document.getElementById("benefits");
  if (!benefitsEl) return;

  const benefits = [
    "No harmful chemicals",
    "Eco-friendly ingredients",
    "Safe for all skin types",
    "Cruelty-free production"
  ];

  let text = "<b> Benefits of Our Organic Products:</b><ul>";
  benefits.forEach(b => text += `<li>${b}</li>`);
  text += "</ul>";

  benefitsEl.innerHTML = text;
}

function showProductDetails(name, price) {
  const infoEl = document.getElementById("productInfo");
  if (!infoEl) return;

  let msg = `You selected <b>${name}</b> priced at Rs ${price}/-.<br>`;
  msg += price > 1000
    ? " <b>Premium Product!</b> Perfect for natural luxury."
    : " <b>Affordable & Natural!</b> Great value for money.";

  infoEl.innerHTML = msg;
}



// jQuery Enhancements & Button Animations

function applyButtonAnimations() {
  $(".animated-btn").hover(
    function () {
      $(this).stop().animate({ 
        padding: "14px 22px",
        opacity: 0.9
      }, 200).css("box-shadow", "0 5px 15px rgba(0,0,0,0.3)")
        .css("transform", "scale(1.05)");
    },
    function () {
      $(this).stop().animate({ 
        padding: "10px 18px",
        opacity: 1
      }, 200).css("box-shadow", "0 2px 5px rgba(0,0,0,0.1)")
        .css("transform", "scale(1)");
    }
  );

  $(".animated-btn").off("mousedown mouseup").mousedown(function () {
    $(this).css("transform", "scale(0.95)").css("box-shadow", "0 2px 5px rgba(0,0,0,0.1)");
  }).mouseup(function () {
    $(this).css("transform", "scale(1.05)").css("box-shadow", "0 5px 15px rgba(0,0,0,0.3)");
  });

  $(".animated-btn").css({opacity: 0}).animate({opacity: 1}, 1000);
}

$(document).ready(function () {
  applyButtonAnimations();

  //  dynamically added products
  setTimeout(() => {
    const newProduct = `
  <div class="product-container" style="border:1px solid #ccc; padding:15px; border-radius:12px; width:200px; background:#f8fff8; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
    <img src="5.jpg" alt="Chamomile Rose mask" style="width:100%; border-radius:10px;">
    <p><strong>Chamomile Rose</strong></p>
    <p>Rs 950/-</p>
    <button 
      class="animated-btn"
      onclick="showProductDetails('Chamomile Rose', 950)" 
      style="background-color:#4CAF50; color:white; border:none; padding:8px 15px; border-radius:8px; cursor:pointer;">
      View Details
    </button>
  </div>
`;
    $(".products-wrapper").append(newProduct);
    applyButtonAnimations();
  }, 5000);
});
