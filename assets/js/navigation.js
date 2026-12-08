"use strict"

// Handle back link functionality 
document.addEventListener('DOMContentLoaded', () => {
    const backLink = document.querySelector('.back-link');

    if (!backLink || !document.referrer) {
        return;
    }

    const previousPage = new URL(document.referrer);

    if (previousPage.origin === window.location.origin) {
        backLink.addEventListener('click', (event) => {
            event.preventDefault();
            window.history.back();
        });
    }
});