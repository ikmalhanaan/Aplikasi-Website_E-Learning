       </div> <!-- Penutup container-fluid dari header -->
    </div> <!-- Penutup content dari header -->
</div> <!-- Penutup wrapper dari header -->

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js untuk grafik -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Fungsi untuk toggle sidebar
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    const sidebar = document.getElementById('sidebar');

    if (sidebarCollapse) {
        sidebarCollapse.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }

    // Menjaga link sidebar tetap aktif berdasarkan URL
    const currentPath = window.location.pathname.split("/").pop();
    if (currentPath) {
        const activeLink = document.querySelector(`#sidebar .list-unstyled a[href="${currentPath}"]`);
        if (activeLink) {
            // Hapus kelas active dari semua link
            document.querySelectorAll('#sidebar .list-unstyled li').forEach(li => {
                li.classList.remove('active');
            });
            // Tambahkan kelas active ke parent dari link yang cocok
            activeLink.closest('li').classList.add('active');
        }
    }
});
</script>

</body>
</html>
