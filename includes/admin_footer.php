</div><!-- /p-4 lg:p-8 -->
</main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Confirm delete
    function confirmDelete(msg) {
        return confirm(msg || 'Apakah Anda yakin ingin menghapus?');
    }
</script>
</body>

</html>