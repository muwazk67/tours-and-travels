// script.js

document.addEventListener('DOMContentLoaded', () => {

  // Helper function to show messages
  function showMessage(container, message, type = 'success') {
    const msgDiv = document.createElement('div');
    msgDiv.textContent = message;
    msgDiv.className = `
      p-3 rounded mb-4 text-white text-center
      ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}
      animate-fadeIn
    `;
    container.prepend(msgDiv);

    // Fade out and remove after 3 seconds
    setTimeout(() => {
      msgDiv.classList.add('opacity-0', 'transition', 'duration-1000');
      setTimeout(() => msgDiv.remove(), 1000);
    }, 3000);
  }

  // =========================
  // CONTACT FORM
  // =========================
  const contactForm = document.querySelector('#contact form');
  const contactContainer = document.querySelector('#contact');

  contactForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const username = document.querySelector('#contact #username').value.trim();
    const email = document.querySelector('#contact #email').value.trim();
    const message = document.querySelector('#contact #message').value.trim();

    if (!username || !email || !message) {
      showMessage(contactContainer, 'Please fill in all fields.', 'error');
      return;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      showMessage(contactContainer, 'Please enter a valid email address.', 'error');
      return;
    }

    showMessage(contactContainer, `Thank you, ${username}! Your message has been sent.`, 'success');
    contactForm.reset();
  });

  // =========================
  // BOOKING FORM
  // =========================
  const bookingForm = document.querySelector('#booking form');
  const bookingContainer = document.querySelector('#booking');

  bookingForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const fullname = document.querySelector('#booking #fullname').value.trim();
    const destination = document.querySelector('#booking #destination').value;
    const travelDate = document.querySelector('#booking #travelDate').value;
    const people = document.querySelector('#booking #people').value;

    if (!fullname || !destination || !travelDate || !people) {
      showMessage(bookingContainer, 'Please complete all booking details.', 'error');
      return;
    }

    if (parseInt(people) <= 0) {
      showMessage(bookingContainer, 'Number of travelers must be at least 1.', 'error');
      return;
    }

    const travelDateObj = new Date(travelDate);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (travelDateObj < today) {
      showMessage(bookingContainer, 'Travel date cannot be in the past.', 'error');
      return;
    }

    showMessage(bookingContainer, `Thank you, ${fullname}! Your booking for ${destination} on ${travelDate} for ${people} traveler(s) is confirmed.`, 'success');
    bookingForm.reset();
  });

});
