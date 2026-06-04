
document.getElementById("sortSelect").addEventListener("change", function () {

    const sortValue = this.value;
    const productGrid = document.getElementById("productGrid");
    const products = Array.from(productGrid.getElementsByClassName("product-card"));

    products.sort(function (a, b) {

        let priceA = parseInt(a.dataset.price);
        let priceB = parseInt(b.dataset.price);

        if (sortValue === "low") {
            return priceA - priceB;
        } 
        else if (sortValue === "high") {
            return priceB - priceA;
        } 
        else {
            return 0;
        }
    });

    products.forEach(function(product){
        productGrid.appendChild(product);
    });

});


// Example interaction


const icons = document.querySelectorAll(".icon");

icons.forEach(icon => {
    icon.addEventListener("click", () => {
        alert("Feature coming soon 😌");
    });
});


const slider = document.getElementById("slider");
const leftBtn = document.querySelector(".left");
const rightBtn = document.querySelector(".right");

rightBtn.addEventListener("click", () => {
    slider.scrollBy({
        left: 200,
        behavior: "smooth"
    });
});

leftBtn.addEventListener("click", () => {
    slider.scrollBy({
        left: -200,
        behavior: "smooth"
    });
});

const sortDropdown = document.querySelector("select");
const grid = document.getElementById("productGrid");

sortDropdown.addEventListener("change", () => {

    const products = Array.from(document.querySelectorAll(".product-card"));

    if (sortDropdown.value.includes("Low")) {
        products.sort((a, b) => 
            a.dataset.price - b.dataset.price
        );
    }

    if (sortDropdown.value.includes("High")) {
        products.sort((a, b) => 
            b.dataset.price - a.dataset.price
        );
    }

    if (sortDropdown.value.includes("Rating")) {
        products.sort((a, b) => 
            b.dataset.rating - a.dataset.rating
        );
    }

    grid.innerHTML = "";
    products.forEach(product => grid.appendChild(product));
});



// =============================================
// STEP 8: script.js — for your bestseller TEXT.html
// This replaces hardcoded product cards with
// live data loaded from your MySQL database.
// Save as: C:/xampp/htdocs/AmrutaSaree/bestseller/script.js
// =============================================

// ---- Load sarees from database ----
async function loadSarees(category, sort) {
  category = category || 'Paithani'; // change this per page
  sort     = sort     || 'newest';

  try {
    const url = `../get_sarees.php?category=${category}&sort=${sort}`;
    const response = await fetch(url);
    const sarees   = await response.json();

    const grid = document.getElementById('productGrid');
    grid.innerHTML = ''; // clear existing hardcoded cards

    if (sarees.length === 0) {
      grid.innerHTML = '<p style="padding:40px;color:#999;">No sarees found.</p>';
      return;
    }

    sarees.forEach(function(saree) {
      const card = document.createElement('div');
      card.className   = 'product-card';
      card.dataset.id      = saree.id;
      card.dataset.name    = saree.name;
      card.dataset.price   = saree.price;
      card.dataset.rating  = 4;

      // Build star rating display
      const stars = '⭐'.repeat(4);

      card.innerHTML = `
        <img src="../${saree.photo_url}"
             alt="${saree.name}"
             onerror="this.src='../paithani/Psaree1.avif'">
        <h3>${saree.name}</h3>
        <p class="price">&#x20B9;${parseInt(saree.price).toLocaleString('en-IN')}</p>
        <p class="rating">${stars} &nbsp; Stock: ${saree.stock}</p>
      `;

      grid.appendChild(card);
    });

    // Update product count
    const countEl = document.querySelector('.product-count');
    if (countEl) countEl.textContent = sarees.length + ' products';

    if (typeof renderAddButtons === 'function') renderAddButtons();
    if (typeof updateCartCounter === 'function') updateCartCounter();
    if (typeof updateFavoriteCounter === 'function') updateFavoriteCounter();

  } catch (err) {
    console.error('Could not load sarees:', err);
    // If database not set up yet, keep the existing hardcoded HTML as fallback
  }
}

// ---- Sort dropdown ----
// Works for both database mode AND hardcoded card mode
const sortSelect = document.getElementById('sortSelect');
if (sortSelect) {
  sortSelect.addEventListener('change', function () {
    const map = {
      'newest'   : 'newest',
      'low'      : 'price_low',
      'high'     : 'price_high',
    };
    loadSarees('Paithani', map[this.value] || 'newest');
  });
} else {
  // Fallback sort for hardcoded cards (your original code)
  document.querySelector('select')?.addEventListener('change', function () {
    const products = Array.from(document.querySelectorAll('.product-card'));
    if (this.value.includes('Low'))    products.sort((a,b) => a.dataset.price - b.dataset.price);
    if (this.value.includes('High'))   products.sort((a,b) => b.dataset.price - a.dataset.price);
    const grid = document.getElementById('productGrid');
    grid.innerHTML = '';
    products.forEach(p => grid.appendChild(p));
  });
}

// ---- Category slider (your existing code) ----
const slider   = document.getElementById('slider');
const leftBtn  = document.querySelector('.slide-btn.left');
const rightBtn = document.querySelector('.slide-btn.right');

if (rightBtn) rightBtn.addEventListener('click', () => slider.scrollBy({ left: 200, behavior: 'smooth' }));
if (leftBtn)  leftBtn.addEventListener('click',  () => slider.scrollBy({ left: -200, behavior: 'smooth' }));

// ---- Icons alert (your existing code) ----
document.querySelectorAll('.icon').forEach(icon => {
  icon.addEventListener('click', () => alert('Feature coming soon!'));
});

// ---- Load sarees when page opens ----
// If database is set up, this loads live data.
loadSarees('Paithani', 'newest');