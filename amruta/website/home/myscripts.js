
setTimeout(() => {
  document.getElementById("splash").style.display = "none";
  document.getElementById("main-content").style.display = "block";
}, 5000);





window.addEventListener("scroll", function () {
  const header = document.getElementById("header");

  if (window.scrollY > 10) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }
});

document.addEventListener("DOMContentLoaded", function () {

  const track = document.getElementById("sliderTrack");
  const items = document.querySelectorAll(".item");

  const itemWidth = items[0].getBoundingClientRect().width + 20;
  let index = 0;

  /* CLONE first items */
  const clones = [];
  const visibleItems = 4; // how many visible at a time

  for (let i = 0; i < visibleItems; i++) {
    const clone = items[i].cloneNode(true);
    clone.classList.add("clone");
    track.appendChild(clone);
    clones.push(clone);
  }

  const totalItems = track.children.length;

  function slide() {
    index++;
    track.style.transform = `translateX(-${index * itemWidth}px)`;

    /* RESET silently */
    if (index === totalItems - visibleItems) {
      setTimeout(() => {
        track.style.transition = "none";
        index = 0;
        track.style.transform = "translateX(0)";
        track.offsetHeight; // force reflow
        track.style.transition = "transform 0.8s ease";
      }, 800);
    }
  }

  setInterval(slide, 3000);
});

// -------------------------
// Interactive chat widget
// -------------------------

document.addEventListener('DOMContentLoaded', function () {
  const chatToggle = document.getElementById('chatToggle');
  const chatPanel = document.getElementById('chatPanel');
  const chatClose = document.getElementById('chatClose');
  const chatForm = document.getElementById('chatForm');
  const chatInput = document.getElementById('chatInput');
  const chatBody = document.getElementById('chatBody');
  const chatSuggestions = document.getElementById('chatSuggestions');
  const typingIndicator = document.getElementById('typingIndicator');

  if (!chatToggle || !chatPanel) return;

  const STORAGE_KEY = 'site_chat_history_v1';

  function loadHistory() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) return;
      const history = JSON.parse(raw);
      history.forEach(m => appendMessage(m.text, m.role, false));
    } catch (e) {
      console.warn('Failed to load chat history', e);
    }
  }

  function saveHistory() {
    const msgs = Array.from(chatBody.querySelectorAll('.chat-message')).map(div => ({ role: div.classList.contains('user') ? 'user' : 'bot', text: div.textContent }));
    localStorage.setItem(STORAGE_KEY, JSON.stringify(msgs));
  }

  function appendMessage(text, cls, save = true) {
    const div = document.createElement('div');
    div.className = 'chat-message ' + cls;
    div.textContent = text;
    chatBody.appendChild(div);
    chatBody.scrollTop = chatBody.scrollHeight;
    if (save) saveHistory();
  }

  function setTyping(show) {
    if (show) {
      typingIndicator.classList.add('show');
      typingIndicator.setAttribute('aria-hidden', 'false');
    } else {
      typingIndicator.classList.remove('show');
      typingIndicator.setAttribute('aria-hidden', 'true');
    }
  }

  function generateReply(msg) {
    const t = msg.toLowerCase();
    // simple FAQ map
    if (t.includes('price') || t.includes('cost')) return 'Prices vary by product — which product are you interested in?';
    if (t.includes('shipping') || t.includes('delivery')) return 'Shipping usually takes 3-7 business days. Do you need express shipping?';
    if (t.includes('return') || t.includes('refund')) return 'Our return policy is 14 days with original packaging. Would you like the return form link?';
    if (t.includes('hello') || t.includes('hi') || t.includes('hey')) return "Hello! May I help you? Type your question and I'll try to assist.";
    if (t.includes('saree') || t.includes('dress') || t.includes('lehenga')) return 'We have several sarees and lehengas — do you want to see new arrivals or filtered by price?';
    // fallback asks for clarification
    return "Thanks — could you please provide more details (product name, order id, or specific question)?";
  }

  // quick suggestion clicks
  chatSuggestions.addEventListener('click', function (e) {
    const btn = e.target.closest('.suggestion');
    if (!btn) return;
    chatInput.value = btn.textContent;
    chatInput.focus();
  });

  // open/close
  let greeted = false;
  function openPanel() {
    chatPanel.classList.add('open');
    chatPanel.setAttribute('aria-hidden', 'false');
    chatInput && chatInput.focus();
    if (!greeted && chatBody.children.length === 0) {
      setTimeout(() => {
        appendMessage("Hello! May I help you? Type your questions below.", 'bot');
        greeted = true;
      }, 300);
    }
  }

  function closePanel() {
    chatPanel.classList.remove('open');
    chatPanel.setAttribute('aria-hidden', 'true');
  }

  chatToggle.addEventListener('click', function () {
    if (chatPanel.classList.contains('open')) closePanel();
    else openPanel();
  });

  chatClose && chatClose.addEventListener('click', closePanel);

  chatForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const value = chatInput.value.trim();
    if (!value) return;
    appendMessage(value, 'user');
    chatInput.value = '';

    // typing indicator and simulated response
    setTyping(true);
    setTimeout(() => {
      const reply = generateReply(value);
      setTyping(false);
      appendMessage(reply, 'bot');
    }, 800 + Math.random() * 700);
  });

  // load previous conversation
  loadHistory();
});


//rating system 
  const stars = document.querySelectorAll("#starRating span");
  const savedRating = localStorage.getItem("userRating");

  // Load saved rating
  if (savedRating) {
    stars.forEach((star, index) => {
      if (index < savedRating) {
        star.classList.add("active");
      }
    });
  }

  // Click event
  stars.forEach((star, index) => {
    star.addEventListener("click", () => {
      localStorage.setItem("userRating", index + 1);

      stars.forEach(s => s.classList.remove("active"));
      for (let i = 0; i <= index; i++) {
        stars[i].classList.add("active");
      }
    });
  });





