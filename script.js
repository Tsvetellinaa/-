"use strict";

let currentSlide = 0;

/*СЛАЙДШОУ*/
function showSlides() {
  const slides = document.getElementsByClassName("slide");
  if (!slides.length) return; // ако няма слайдове, излизаме тихо

  for (let i = 0; i < slides.length; i++) slides[i].style.display = "none";
  currentSlide++;
  if (currentSlide > slides.length) currentSlide = 1;
  slides[currentSlide - 1].style.display = "block";
  setTimeout(showSlides, 3000);
}

/*КАЛЕНДАРИ / ЗАЕТИ ДАТИ*/
let bookedDates = [];
let checkoutCalendar;

function initCalendars() {
  if (!window.flatpickr) return; // ако flatpickr не е зареден
  const inEl  = document.querySelector("#check_in");
  const outEl = document.querySelector("#check_out");
  if (!inEl || !outEl) return;   // ако няма полета за дати на тази страница

  fetch("get_booked_dates.php")
    .then(r => r.json())
    .then(data => {
      bookedDates = data || [];
      const baseOpts = { dateFormat: "Y-m-d", minDate: "today", disable: bookedDates };

      flatpickr("#check_in", {
        ...baseOpts,
        onChange: function(selectedDates, dateStr) {
          if (checkoutCalendar) checkoutCalendar.set("minDate", dateStr);
        }
      });
      checkoutCalendar = flatpickr("#check_out", baseOpts);
    })
    .catch(err => console.error("Грешка при зареждане на датите:", err));
}

/*СТАРТ*/
window.addEventListener("load", function () {
  showSlides();    // no-op ако няма .slide
  initCalendars(); // no-op ако няма #check_in/#check_out
});

/*ВАЛИДАЦИИ ФОРМА*/
(function () {
  // търсим формата за резервация
  const form = document.querySelector('form[action*="reservation.php"]') || document.querySelector("form");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    // четем по name=, защото някои id ги няма в HTML-а
    const val = sel => form.querySelector(sel)?.value?.trim() || "";

    const firstName = val('[name="name"]');
    const lastName  = val('[name="lastname"]');
    const email     = val('[name="email"]');
    const telnumber = val('[name="tel_number"]');
    const checkin   = document.querySelector("#check_in")?.value?.trim() || "";
    const checkout  = document.querySelector("#check_out")?.value?.trim() || "";

    const today = new Date(); today.setHours(0,0,0,0);

    if (!validateFirstName(firstName)) { alert("Моля, въведете валидно име. То трябва да започва с главна буква."); e.preventDefault(); return; }
    if (!validateLastName(lastName))   { alert("Моля, въведете валидна фамилия. Тя трябва да започва с главна буква."); e.preventDefault(); return; }
    if (!validateTelNumber(telnumber)) { alert("Моля, въведете валиден телефонен номер."); e.preventDefault(); return; }
    if (!validateEmail(email))         { alert("Моля, въведете валиден имейл адрес"); e.preventDefault(); return; }

    // валидираме датите 
    const dIn  = checkin  ? new Date(checkin)  : NaN;
    const dOut = checkout ? new Date(checkout) : NaN;

    if (!(dIn instanceof Date) || isNaN(dIn) || dIn < today) { 
      alert("Датата на настаняване не може да е в миналото."); e.preventDefault(); return; 
    }
    if (!(dOut instanceof Date) || isNaN(dOut) || dOut <= dIn) { 
      alert("Датата на освобождаване трябва да е след датата на настаняване."); e.preventDefault(); return; 
    }
  });
})();

/*функции за валидация*/
function validateFirstName(name) {
  const namePattern = /^([A-ZА-Я][a-zа-я]+)(-[A-ZА-Я][a-zа-я]+)?$/;
  return namePattern.test(name);
}
function validateLastName(lastname) {
  const lastnamePattern = /^([A-ZА-Я][a-zа-я]+)$/;
  return lastnamePattern.test(lastname);
}
function validateEmail(email) {
  const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z]{2,}$/;
  return emailPattern.test(email);
}
function validateTelNumber(telnumber) {
  const telnumberPattern = /^08[7-9]\d{7}$/;
  return telnumberPattern.test(telnumber);
}
