
const card = document.getElementById('pokecard');
const header = document.getElementById('pokecard-header');

if (card && header) {

    let isDragging = false;
    let offsetX = 0;
    let offsetY = 0;

    header.addEventListener('pointerdown', function (event) {

        isDragging = true;

        const rect = card.getBoundingClientRect();

        offsetX = event.clientX - rect.left;
        offsetY = event.clientY - rect.top;

        // Switch from bottom/right positioning to top/left
        card.style.left = rect.left + 'px';
        card.style.top = rect.top + 'px';
        card.style.right = 'auto';
        card.style.bottom = 'auto';

        header.setPointerCapture(event.pointerId);

    });

    header.addEventListener('pointermove', function (event) {

        if (!isDragging) return;

        let x = event.clientX - offsetX;
        let y = event.clientY - offsetY;

        // Keep card inside the screen
        x = Math.max(0, Math.min(x, window.innerWidth - card.offsetWidth));
        y = Math.max(0, Math.min(y, window.innerHeight - card.offsetHeight));

        card.style.left = x + 'px';
        card.style.top = y + 'px';

    });

    header.addEventListener('pointerup', function () {
        isDragging = false;
    });

    header.addEventListener('pointercancel', function () {
        isDragging = false;
    });

}
