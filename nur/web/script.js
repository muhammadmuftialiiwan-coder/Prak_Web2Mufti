document.addEventListener('DOMContentLoaded', () => {

  /* ================= MENU HAMBURGER ================= */
  const menuBtn = document.getElementById('menuBtn');
  const navMenu = document.getElementById('navMenu');

  if (menuBtn && navMenu) {
    menuBtn.addEventListener('click', e => {
      e.stopPropagation();
      navMenu.classList.toggle('active');
    });

    navMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navMenu.classList.remove('active');
      });
    });

    document.addEventListener('click', e => {
      if (!navMenu.contains(e.target) && !menuBtn.contains(e.target)) {
        navMenu.classList.remove('active');
      }
    });
  }

  /* ================= LOGIN & REGISTER ================= */
  const loginBox = document.getElementById('login');
  const loginBtn = document.getElementById('loginBtn');
  const loginSubmit = document.getElementById('loginSubmit');
  const registerSubmit = document.getElementById('registerSubmit');
  const showRegister = document.getElementById('showRegister');
  const loginError = document.getElementById('loginError');
  const username = document.getElementById('username');
  const password = document.getElementById('password');
  const formTitle = document.getElementById('formTitle');
  const getStarted = document.getElementById('getStarted');

  if (loginBtn) {
    loginBtn.onclick = e => {
      e.preventDefault();
      loginBox.classList.add('active');
    };
  }

  if (loginSubmit) {
    loginSubmit.onclick = () => {
      fetch('login.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `username=${encodeURIComponent(username.value)}&password=${encodeURIComponent(password.value)}`
      })
      .then(r => r.text())
      .then(r => {
        if (r.trim() === 'success') location.reload();
        else loginError.textContent = 'Username atau Password salah';
      });
    };
  }

  if (showRegister) {
    showRegister.onclick = e => {
      e.preventDefault();
      formTitle.textContent = 'Registrasi';
      loginSubmit.style.display = 'none';
      registerSubmit.style.display = 'block';
    };
  }

  if (registerSubmit) {
    registerSubmit.onclick = () => {
      fetch('register.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `username=${encodeURIComponent(username.value)}&password=${encodeURIComponent(password.value)}`
      })
      .then(r => r.text())
      .then(r => {
        if (r.trim() === 'success') {
          alert('Registrasi berhasil');
          formTitle.textContent = 'Login';
          registerSubmit.style.display = 'none';
          loginSubmit.style.display = 'block';
        } else {
          loginError.textContent = 'Registrasi gagal';
        }
      });
    };
  }

  /* ================= GET STARTED ================= */
  if (getStarted) {
    getStarted.onclick = e => {
      if (!document.body.classList.contains('logged-in')) {
        e.preventDefault();
        loginBox.classList.add('active');
      }
    };
  }

  /* ================= SLIDER HERO ================= */
  const slides = document.querySelectorAll('.slide');
  let heroIndex = 0;

  if (slides.length > 0) {
    setInterval(() => {
      slides[heroIndex].classList.remove('active');
      heroIndex = (heroIndex + 1) % slides.length;
      slides[heroIndex].classList.add('active');
    }, 3000);
  }
/* ================= SERVICE DETAIL + MEMBERSHIP ================= */

// ELEMENT
const serviceCards = document.querySelectorAll('.service-card');
const serviceModal = document.getElementById('serviceModal');
const serviceTitle = document.getElementById('serviceTitle');
const serviceImg = document.getElementById('serviceImg');
const serviceDesc = document.getElementById('serviceDesc');
const closeService = document.getElementById('closeService');
const prevBtn = document.getElementById('servicePrev');
const nextBtn = document.getElementById('serviceNext');
const priceList = document.getElementById('priceList');
const joinBtn = document.getElementById('joinMembership');
const bookingDate = document.getElementById('bookingDate');
const bookingTime = document.getElementById('bookingTime');

// DATA SLIDE DETAIL
const serviceDetail = {
  cardio: [
    {img:'images/cardio1.jpg', text:'Latihan treadmill & sepeda statis'},
    {img:'images/cardio2.jpg', text:'Meningkatkan stamina & jantung'},
    {img:'images/cardio3.jpg', text:'Program pembakaran lemak'}
  ],
  personal: [
    {img:'images/personal1.jpg', text:'Latihan 1-on-1 dengan trainer'},
    {img:'images/personal2.jpg', text:'Program sesuai target tubuh'},
    {img:'images/personal3.jpg', text:'Evaluasi & progress rutin'}
  ],
  body: [
    {img:'images/body1.jpg', text:'Latihan pembentukan otot'},
    {img:'images/body2.jpg', text:'Alat gym lengkap'},
    {img:'images/body3.jpg', text:'Program massa & cutting'}
  ]
};

// DATA PAKET HARGA
const packageData = {
  cardio: [
    {name:'Basic (1 Bulan)', price:150000},
    {name:'Pro (3 Bulan)', price:400000},
    {name:'Elite (6 Bulan)', price:700000}
  ],
  personal: [
    {name:'5 Sesi', price:500000},
    {name:'10 Sesi', price:900000},
    {name:'20 Sesi', price:1600000}
  ],
  body: [
    {name:'Bulanan', price:200000},
    {name:'3 Bulan', price:550000},
    {name:'6 Bulan', price:950000}
  ]
};

// STATE
let slideIndex = 0;
let currentSlides = [];
let selectedPackage = null;
let currentServiceKey = null;

// TAMPILKAN SLIDE
function showSlide(){
  serviceImg.onerror = () => {
    serviceImg.src = 'images/default.jpg';
  };
  serviceImg.src = currentSlides[slideIndex].img;
  serviceDesc.textContent = currentSlides[slideIndex].text;
}


// LOAD PAKET
function loadPackages(key){
  priceList.innerHTML = '';
  selectedPackage = null;

  packageData[key].forEach(pkg=>{
    const li = document.createElement('li');
    li.textContent = `${pkg.name} - Rp ${pkg.price.toLocaleString()}`;
    li.onclick = ()=>{
      document.querySelectorAll('#priceList li')
        .forEach(i=>i.classList.remove('active'));
      li.classList.add('active');
      selectedPackage = pkg;
    };
    priceList.appendChild(li);
  });
}

// KLIK CARD SERVICE
serviceCards.forEach(card=>{
  card.addEventListener('click',()=>{

    // WAJIB LOGIN
    if(!document.body.classList.contains('logged-in')){
      document.getElementById('login').classList.add('active');
      return;
    }

    currentServiceKey = card.dataset.service;
    currentSlides = serviceDetail[currentServiceKey];
    slideIndex = 0;

    serviceTitle.textContent = card.querySelector('h3').textContent;
    showSlide();
    loadPackages(currentServiceKey);

    bookingDate.value = '';
    bookingTime.value = '';

    serviceModal.classList.add('active');
  });
});

// NEXT & PREV SLIDE
nextBtn.onclick = ()=>{
  slideIndex = (slideIndex + 1) % currentSlides.length;
  showSlide();
};

prevBtn.onclick = ()=>{
  slideIndex = (slideIndex - 1 + currentSlides.length) % currentSlides.length;
  showSlide();
};

// JOIN MEMBERSHIP
joinBtn.onclick = () => {

  if (!selectedPackage) {
    alert('Silakan pilih paket terlebih dahulu');
    return;
  }

  const date = bookingDate.value;
  const time = bookingTime.value;

  if (!date || !time) {
    alert('Silakan pilih tanggal dan jam latihan');
    return;
  }

  const data =
    `service=${encodeURIComponent(currentServiceKey)}` +
    `&package=${encodeURIComponent(selectedPackage.name)}` +
    `&price=${selectedPackage.price}` +
    `&date=${date}` +
    `&time=${time}`;

  fetch('join_membership.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: data
  })
  .then(res => res.text())
  .then(res => {
    if (res.trim() === 'success') {
      alert('Membership berhasil didaftarkan!');
      serviceModal.classList.remove('active');
    } else if (res.trim() === 'nologin') {
      alert('Silakan login terlebih dahulu');
      document.getElementById('login').classList.add('active');
    } else {
      alert('Gagal menyimpan data');
    }
  });
};


// TUTUP MODAL
closeService.onclick = ()=>{
  serviceModal.classList.remove('active');
};
});