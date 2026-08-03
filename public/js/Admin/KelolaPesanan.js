document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('pesananTableBody');
    const rows = tableBody.getElementsByTagName('tr');
    const visibleRowCount = document.getElementById('visibleRowCount');
    const totalRowCount = document.getElementById('totalRowCount');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        let visibleCount = 0;

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const kodeCell = row.cells[0].textContent.toLowerCase();
            const namaCell = row.cells[1].textContent.toLowerCase();
            const rowStatus = row.getAttribute('data-status');

            const statusMatch = (statusValue === '' || rowStatus === statusValue);
            const searchMatch = (kodeCell.includes(searchTerm) || namaCell.includes(searchTerm));

            if (statusMatch && searchMatch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        }
        visibleRowCount.textContent = visibleCount;
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);

    // Inisialisasi hitungan saat halaman dimuat
    totalRowCount.textContent = rows.length;
    filterTable();
});