
console.log('shamsi-datepicker.js loaded');

import jalaali from 'jalaali-js';

const afghanMonths = [
  'Hamal', 'Sawr', 'Jawza', 'Saratan', 'Asad', 'Sunbula',
  'Mizan', 'Aqrab', 'Qaws', 'Jadi', 'Dalw', 'Hut'
];

function shamsiDatePicker(selector, options = {}) {
  console.log('shamsiDatePicker function called');
  const input = document.querySelector(selector);
  if (!input) return;

  const container = document.createElement('div');
  container.className = 'shamsi-datepicker-container';
  document.body.appendChild(container);

  let today = jalaali.toJalaali(new Date());
  let currentYear = today.jy;
  let currentMonth = today.jm;

  function renderCalendar(year, month) {
    container.innerHTML = '';
    const header = document.createElement('div');
    header.className = 'shamsi-datepicker-header';
    header.innerHTML = `
      <button class="prev-month">&lt;</button>
      <span>${afghanMonths[month - 1]} ${year}</span>
      <button class="next-month">&gt;</button>
    `;
    container.appendChild(header);

    const daysContainer = document.createElement('div');
    daysContainer.className = 'shamsi-datepicker-days';
    const firstDay = jalaali.jalaaliMonthLength(year, month > 6 ? 7 : 1);
    for (let i = 0; i < firstDay; i++) {
      const emptyDay = document.createElement('div');
      daysContainer.appendChild(emptyDay);
    }

    const monthLength = jalaali.jalaaliMonthLength(year, month);
    for (let i = 1; i <= monthLength; i++) {
      const day = document.createElement('div');
      day.textContent = i;
      day.dataset.day = i;
      day.addEventListener('click', () => {
        const selectedDate = `${year}-${String(month).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
        input.value = selectedDate;
        container.style.display = 'none';
      });
      daysContainer.appendChild(day);
    }
    container.appendChild(daysContainer);

    header.querySelector('.prev-month').addEventListener('click', () => {
      currentMonth--;
      if (currentMonth < 1) {
        currentMonth = 12;
        currentYear--;
      }
      renderCalendar(currentYear, currentMonth);
    });

    header.querySelector('.next-month').addEventListener('click', () => {
      currentMonth++;
      if (currentMonth > 12) {
        currentMonth = 1;
        currentYear++;
      }
      renderCalendar(currentYear, currentMonth);
    });
  }

  input.addEventListener('focus', () => {
    const rect = input.getBoundingClientRect();
    container.style.top = `${rect.bottom + window.scrollY}px`;
    container.style.left = `${rect.left + window.scrollX}px`;
    container.style.display = 'block';
    renderCalendar(currentYear, currentMonth);
  });

  document.addEventListener('click', (e) => {
    if (!container.contains(e.target) && e.target !== input) {
      container.style.display = 'none';
    }
  });
}

window.shamsiDatePicker = shamsiDatePicker;
document.dispatchEvent(new CustomEvent('shamsi-datepicker-ready'));



