(function () {
  var datePicker = document.getElementById('booking-date-picker');
  var selectedDay = document.getElementById('selected-day');

  if (!datePicker || !selectedDay) {
    return;
  }

  datePicker.addEventListener('change', function () {
    var date = new Date(this.value + 'T00:00:00');
    selectedDay.textContent = date.toLocaleDateString('en-US', { weekday: 'long' });
  });
})();
