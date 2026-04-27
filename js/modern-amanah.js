(function () {
  // =========================
  // 1. BASIC WEBSITE EFFECTS
  // =========================

  const nav = document.querySelector('#ftco-navbar');

  function updateNavbar() {
    if (nav) {
      nav.classList.toggle('scrolled', window.scrollY > 30);
    }
  }

  updateNavbar();
  window.addEventListener('scroll', updateNavbar);


  // Active navbar based on current page
  const page = location.pathname.split('/').pop() || 'index.html';

  document.querySelectorAll('.navbar-nav .nav-item').forEach(function (item) {
    const link = item.querySelector('a');

    if (!link) return;

    const href = link.getAttribute('href') || '';
    const isActive = href === page || (page === 'index.html' && href === '#menu-coffee');

    item.classList.toggle('active', isActive);
  });


  // Simple reveal animation
  const revealItems = document.querySelectorAll(
    '.ftco-section, .ftco-intro, .ftco-about, .menu-entry, .cart-total, .contact-form, .contact-info'
  );

  revealItems.forEach(function (item) {
    item.classList.add('reveal');
  });

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal').forEach(function (item) {
    observer.observe(item);
  });


  // Toast message
  function toast(message) {
    let toastBox = document.querySelector('.toast-msg');

    if (!toastBox) {
      toastBox = document.createElement('div');
      toastBox.className = 'toast-msg';
      document.body.appendChild(toastBox);
    }

    toastBox.textContent = message;
    toastBox.classList.add('show');

    clearTimeout(window.__amanahToast);

    window.__amanahToast = setTimeout(function () {
      toastBox.classList.remove('show');
    }, 2200);
  }


  // =========================
  // 2. CART STORAGE SETUP
  // =========================

  const CART_KEY = 'amanahCoffeeCart';
  const ORDER_KEY = 'amanahCoffeeOrders';

  function getCart() {
    const cart = localStorage.getItem(CART_KEY);
    return cart ? JSON.parse(cart) : [];
  }

  function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  }

  function formatPrice(price) {
    return 'RM ' + Number(price).toFixed(2);
  }


  // =========================
  // 3. ADD TO CART
  // =========================

  const addToCartButtons = document.querySelectorAll('.add-to-cart');

  addToCartButtons.forEach(function (button) {
    button.addEventListener('click', function (event) {
      event.preventDefault();

      const product = {
        id: button.dataset.id,
        name: button.dataset.name,
        price: Number(button.dataset.price),
        image: button.dataset.image,
        quantity: 1
      };

      let cart = getCart();

      const existingProduct = cart.find(function (item) {
        return item.id === product.id;
      });

      if (existingProduct) {
        existingProduct.quantity = existingProduct.quantity + 1;
      } else {
        cart.push(product);
      }

      saveCart(cart);
      toast(product.name + ' added to cart ☕');

      // If user adds product while already on cart page, refresh the cart display
      if (document.querySelector('#cartTableBody')) {
        renderCart();
      }
    });
  });


  // =========================
  // 4. CART PAGE DISPLAY
  // =========================

  const cartTableBody = document.querySelector('#cartTableBody');
  const cartSubtotal = document.querySelector('#cartSubtotal');
  const emptyCartMessage = document.querySelector('#emptyCartMessage');
  const orderNowBtn = document.querySelector('#orderNowBtn');

  if (cartTableBody) {
    renderCart();
  }

  function renderCart() {
    const cart = getCart();

    cartTableBody.innerHTML = '';

    if (cart.length === 0) {
      if (emptyCartMessage) emptyCartMessage.classList.remove('d-none');
      if (cartSubtotal) cartSubtotal.textContent = 'RM 0.00';
      if (orderNowBtn) orderNowBtn.disabled = true;
      return;
    }

    if (emptyCartMessage) emptyCartMessage.classList.add('d-none');
    if (orderNowBtn) orderNowBtn.disabled = false;

    let subtotal = 0;

    cart.forEach(function (item) {
      const itemTotal = item.price * item.quantity;
      subtotal = subtotal + itemTotal;

      const row = document.createElement('tr');
      row.className = 'text-center';

      row.innerHTML = `
        <td class="product-remove">
          <a href="#" class="remove-cart-item" data-id="${item.id}">
            <span class="icon-close">×</span>
          </a>
        </td>

        <td class="image-prod">
          <div class="img" style="background-image: url(${item.image});"></div>
        </td>

        <td class="product-name text-left">
          <h3>${item.name}</h3>
          <p>Freshly prepared Amanah Coffee order.</p>
        </td>

        <td class="price">${formatPrice(item.price)}</td>

        <td class="quantity">
          <input 
            type="number" 
            class="quantity form-control input-number cart-quantity" 
            value="${item.quantity}" 
            min="1" 
            max="100"
            data-id="${item.id}">
        </td>

        <td class="total">${formatPrice(itemTotal)}</td>
      `;

      cartTableBody.appendChild(row);
    });

    cartSubtotal.textContent = formatPrice(subtotal);

    setupQuantityButtons();
    setupDeleteButtons();
  }


  // =========================
  // 5. UPDATE QUANTITY
  // =========================

  function setupQuantityButtons() {
    const quantityInputs = document.querySelectorAll('.cart-quantity');

    quantityInputs.forEach(function (input) {
      input.addEventListener('input', function () {
        const productId = input.dataset.id;
        let newQuantity = Number(input.value);

        if (newQuantity < 1 || isNaN(newQuantity)) {
          newQuantity = 1;
        }

        let cart = getCart();

        cart = cart.map(function (item) {
          if (item.id === productId) {
            item.quantity = newQuantity;
          }

          return item;
        });

        saveCart(cart);
        renderCart();
      });
    });
  }


  // =========================
  // 6. DELETE ITEM
  // =========================

  function setupDeleteButtons() {
    const deleteButtons = document.querySelectorAll('.remove-cart-item');

    deleteButtons.forEach(function (button) {
      button.addEventListener('click', function (event) {
        event.preventDefault();

        const productId = button.dataset.id;

        let cart = getCart();

        cart = cart.filter(function (item) {
          return item.id !== productId;
        });

        saveCart(cart);
        renderCart();
        toast('Item removed from cart');
      });
    });
  }


 // =========================
// 7. ORDER NOW - SEND TO MYSQL
// =========================

if (orderNowBtn) {
  orderNowBtn.addEventListener('click', function () {
    const cart = getCart();

    const customerNameInput = document.querySelector('#customerName');
    const customerPhoneInput = document.querySelector('#customerPhone');

    const customerName = customerNameInput ? customerNameInput.value.trim() : '';
    const customerPhone = customerPhoneInput ? customerPhoneInput.value.trim() : '';

    if (cart.length === 0) {
      toast('Your cart is empty');
      return;
    }

    if (customerName === '' || customerPhone === '') {
      toast('Please enter your name and phone number.');
      return;
    }

    const orderData = {
      customer_name: customerName,
      customer_phone: customerPhone,
      cart: cart
    };

    fetch('place_order.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(orderData)
    })
    .then(function (response) {
      return response.json();
    })
    .then(function (data) {
      if (data.success) {
        localStorage.removeItem(CART_KEY);
        toast('Order placed successfully. Admin can view it now.');

        setTimeout(function () {
          window.location.href = 'cart.html';
        }, 1200);
      } else {
        toast(data.message);
      }
    })
    .catch(function (error) {
      console.log(error);
      toast('Something went wrong while placing the order.');
    });
  });
}


  // =========================
  // 8. CONTACT FORM VALIDATION
  // =========================

  const contactForm = document.querySelector('.contact-form');

  if (contactForm) {
    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();

      const fields = contactForm.querySelectorAll('input[type="text"], textarea');

      const hasEmptyField = Array.from(fields).some(function (field) {
        return field.value.trim() === '';
      });

      if (hasEmptyField) {
        toast('Please fill in all fields first.');
      } else {
        toast('Message ready to send.');
      }
    });
  }
})();
