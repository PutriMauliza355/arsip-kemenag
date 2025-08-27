document.addEventListener('DOMContentLoaded', function () {
    let input = document.getElementById('searchInput');
    if (!input) return;

    input.addEventListener('keyup', function () {
        let search = this.value.toLowerCase();
        let rows = document.querySelectorAll('#dataTable tbody tr');

        rows.forEach(function (row) {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(search) ? '' : 'none';
        });
    });
});
