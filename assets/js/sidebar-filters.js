/**
 * Denim Yard - Interactive Waist Size Swatches & Collapsible Filter Groups
 */
document.addEventListener('DOMContentLoaded', function () {
    // Toggle Waist Size Chip selection state visually
    document.querySelectorAll('.dy-size-filter-Chip input[type="checkbox"]').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var chip = this.closest('.dy-size-filter-Chip');
            if (chip) {
                chip.classList.toggle('is-selected', this.checked);
            }
        });
    });

    // Collapsible filter sections
    document.querySelectorAll('.filter-group-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var group = this.closest('.filter-group');
            if (group) {
                group.classList.toggle('is-open');
                var body = group.querySelector('.filter-group-body');
                if (body) {
                    body.style.display = group.classList.contains('is-open') ? 'block' : 'none';
                }
            }
        });
    });
});
