// Set the rent due date (Modify this to the actual date)
const dueDate = new Date("March 18, 2024 00:00:00").getTime();

// Update the countdown every second
const countDownTimer = setInterval(function() {

    // Get today's date and time
    const now = new Date().getTime();

    // Calculate remaining time 
    const distance = dueDate - now;

    // Time calculations for days, hours, minutes and seconds
    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // Display the result in the HTML elements
    document.getElementById("dueDate").textContent = new Date(dueDate).toLocaleDateString();
    document.getElementById("days").textContent = days;
    document.getElementById("hours").textContent = hours;
    document.getElementById("minutes").textContent = minutes;
    document.getElementById("seconds").textContent = seconds;

}, 1000);
