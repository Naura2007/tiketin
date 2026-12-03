// Filter kartu event berdasarkan chip kategori (sisi klien, untuk landing page statis)
document.addEventListener('DOMContentLoaded', function () {
    var chips = document.querySelectorAll('.chip');
    var cols = document.querySelectorAll('.event-col');
    var empty = document.getElementById('emptyState');

    if (!chips.length) return;

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            var filter = chip.getAttribute('data-filter');
            var shown = 0;

            chips.forEach(function (c) { c.classList.toggle('active', c === chip); });

            cols.forEach(function (col) {
                var match = filter === 'all' || col.getAttribute('data-cat') === filter;
                col.classList.toggle('d-none', !match);
                if (match) shown++;
            });

            if (empty) empty.classList.toggle('d-none', shown !== 0);
        });
    });
});
