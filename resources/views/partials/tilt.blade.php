@verbatim
<script>
window.addEventListener('load', function () {
    const cards = document.querySelectorAll('.tilt');
    cards.forEach(function (card) {
        card.style.transition = 'transform 0.15s ease-out';
        card.addEventListener('mousemove', function (e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const cx = rect.width / 2;
            const cy = rect.height / 2;
            const rotateX = ((y - cy) / cy) * -8;
            const rotateY = ((x - cx) / cx) * 8;
            card.style.transform =
                'perspective(800px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) scale(1.03)';
        });
        card.addEventListener('mouseleave', function () {
            card.style.transform =
                'perspective(800px) rotateX(0deg) rotateY(0deg) scale(1)';
        });
    });
});
</script>
@endverbatim