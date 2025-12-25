/* BOOKINGS PER MONTH */
const bookingCtx = document.getElementById('bookingChart');

if (bookingCtx) {
  new Chart(bookingCtx, {
    type: 'line',
    data: {
      labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
      datasets: [{
        label: 'Bookings',
        data: [2,3,4,6,5,4,3,6,7,5,4,6],
        fill: true,
        backgroundColor: 'rgba(0,123,255,0.15)',
        borderColor: '#007bff',
        tension: 0.4
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } }
    }
  });
}

/* SYSTEM OVERVIEW */
const overviewCtx = document.getElementById('overviewChart');

if (overviewCtx) {
  new Chart(overviewCtx, {
    type: 'doughnut',
    data: {
      labels: ['Users', 'Packages', 'Bookings'],
      datasets: [{
        data: [124, 6, 31],
        backgroundColor: ['#4e73df','#1cc88a','#36b9cc']
      }]
    },
    options: {
      cutout: '70%'
    }
  });
}
document.addEventListener("DOMContentLoaded", () => {

  const ctx = document.getElementById("bookingChart");
  if (!ctx) return;

  new Chart(ctx, {
    type: "line",
    data: {
      labels: bookingMonths,
      datasets: [{
        label: "Bookings",
        data: bookingCounts,
        borderColor: "#007bff",
        backgroundColor: "rgba(0,123,255,0.2)",
        fill: true,
        tension: 0.4
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

});

