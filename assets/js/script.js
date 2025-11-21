// optional javascript
document.addEventListener('DOMContentLoaded', function () {
    // collect all fade-in elements in DOM order
    const nodes = Array.from(document.querySelectorAll('.fade-in'));
    // small base delay so card animates first then items stagger
    const baseDelay = 80;
    nodes.forEach((el, idx) => {
        setTimeout(() => el.classList.add('show'), baseDelay * idx);
    });

    // optional: smooth scroll to search results when using search param
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('action') === 'search') {
        // scroll a little to show results, after animations
        setTimeout(() => {
            const card = document.querySelector('.card');
            if (card) card.scrollIntoView({behavior: 'smooth', block: 'start'});
        }, baseDelay * (nodes.length) + 100);
    }
});
