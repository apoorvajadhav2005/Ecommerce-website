// Shared cart/favorites helper for all product pages
const CART_KEY = 'amruta_cart';
const FAVORITE_KEY = 'amruta_favorites';

function getCart() {
  return JSON.parse(localStorage.getItem(CART_KEY) || '[]');
}
function saveCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
  updateCartCounter();
}
function updateCartCounter() {
  const count = getCart().reduce((acc, item) => acc + item.quantity, 0);
  document.querySelectorAll('.cart-count').forEach(el => el.textContent = count);
}

function addToCart(item) {
  const cart = getCart();
  const existing = cart.find(x => x.id === item.id);
  if (existing) existing.quantity += 1;
  else cart.push({...item, quantity: 1});
  saveCart(cart);
  alert(item.name + ' added to cart');
}

function renderAddButtons() {
  document.querySelectorAll('.product-card').forEach(card => {
    const id = parseInt(card.dataset.id);
    const name = card.dataset.name;
    const price = parseFloat(card.dataset.price);
    const image = card.querySelector('img')?.src || '';

    let tools = document.createElement('div');
    tools.className = 'product-actions';
    tools.innerHTML = `
      <button class="add-cart">Add to cart</button>
      <button class="toggle-fav">❤</button>
    `;
    card.appendChild(tools);

    tools.querySelector('.add-cart').addEventListener('click', () => {
      addToCart({id, name, price, image});
    });

    const favButton = tools.querySelector('.toggle-fav');
    const favs = JSON.parse(localStorage.getItem(FAVORITE_KEY) || '[]');
    if (favs.includes(id)) favButton.classList.add('fav-active');

    favButton.addEventListener('click', async () => {
      let current = JSON.parse(localStorage.getItem(FAVORITE_KEY) || '[]');
      const nowFav = !current.includes(id);
      if (nowFav) {
        current.push(id);
        favButton.classList.add('fav-active');
      } else {
        current = current.filter(x => x !== id);
        favButton.classList.remove('fav-active');
      }
      localStorage.setItem(FAVORITE_KEY, JSON.stringify(current));
      updateFavoriteCounter();

      try {
        await fetch('/amruta/toggle_favorite.php', {
          method:'POST',
          headers:{'Content-Type':'application/x-www-form-urlencoded'},
          body:'saree_id=' + encodeURIComponent(id)
        });
      } catch (err) {
        // ignore if user not logged in or offline
      }
    });
  });
}

function updateFavoriteCounter() {
  const count = JSON.parse(localStorage.getItem(FAVORITE_KEY) || '[]').length;
  document.querySelectorAll('.fav-count').forEach(el => el.textContent = count);
}

async function syncFavoritesFromServer() {
  try {
    const resp = await fetch('/amruta/get_favorites.php');
    const data = await resp.json();
    if (!data.error && Array.isArray(data)) {
      const ids = data.map(item => item.saree_id);
      localStorage.setItem(FAVORITE_KEY, JSON.stringify(ids));
      updateFavoriteCounter();
      document.querySelectorAll('.toggle-fav').forEach(el => {
        const card = el.closest('.product-card');
        if (!card) return;
        const id = parseInt(card.dataset.id);
        if (ids.includes(id)) el.classList.add('fav-active');
      });
    }
  } catch (err) {
    // ignore network or login errors
  }
}

document.addEventListener('DOMContentLoaded', () => {
  updateCartCounter();
  updateFavoriteCounter();
  renderAddButtons();
  syncFavoritesFromServer();
});
