// app.js - Birthday Planner logic

document.addEventListener('DOMContentLoaded', () => {
    // Initial load of upcoming events
    refreshUpcomingEvents();

    // Poll for upcoming events every 30 seconds
    setInterval(refreshUpcomingEvents, 30000);

    // Countdown timer update if on view page
    const countdownEl = document.getElementById('countdown-timer');
    if (countdownEl) {
        const eventDateStr = countdownEl.dataset.date;
        const eventTimeStr = countdownEl.dataset.time;
        startCountdown(eventDateStr, eventTimeStr, countdownEl);
    }
});

/**
 * Refresh the "Upcoming Events" section via AJAX
 */
async function refreshUpcomingEvents() {
    const container = document.getElementById('upcoming-events-container');
    if (!container) return;

    try {
        const response = await fetch('/api/upcoming_events.php');
        if (response.ok) {
            const html = await response.text();
            container.innerHTML = html;
        }
    } catch (error) {
        console.error('Error refreshing events:', error);
    }
}

/**
 * Countdown timer logic
 */
function startCountdown(date, time, element) {
    const target = new Date(`${date}T${time}`).getTime();

    const update = () => {
        const now = new Date().getTime();
        const diff = target - now;

        if (diff < 0) {
            element.innerHTML = "Event has started!";
            return;
        }

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        element.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    };

    update();
    setInterval(update, 1000);
}

/**
 * Utility to show a simple toast notification
 */
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) {
        const div = document.createElement('div');
        div.id = 'toast-container';
        div.className = 'toast-container';
        document.body.appendChild(div);
    }

    const toastDiv = document.createElement('div');
    toastDiv.className = `toast align-items-center text-white bg-${type} border-0 show`;
    toastDiv.role = 'alert';
    toastDiv.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    document.getElementById('toast-container').appendChild(toastDiv);
    setTimeout(() => toastDiv.remove(), 5000);
}
