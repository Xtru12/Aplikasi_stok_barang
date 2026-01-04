<div class="dashboard-container">
    <div class="sidebar">
    <h2 class="sidebar-title">
        <img src="images/Logo_2.png" alt="Logo" class="logo">
        <span class="title-text">
            Aplikasi Stok Barang<br>
            CV. Top Garment
        </span>
    </h2>
        <ul class="sidebar-menu">
            <li class="sidebar-category">Main Menu</li>
            <li class="dropdown">
            <a href="#" class="dropdown-toggle"><i class="fas fa-database"></i>Data Master</a>
                <ul class="dropdown-menu">
                    <li><a href="admin.php?pages=d-admin">Dashboard</a></li>
                    <li><a href="daftar_stok.php">Input Stok Persedian</a></li>
                </ul>
            </li>
            <li>
                <a href="admin.php?pages=b_masuk"><i class="fas fa-boxes-stacked"></i>Barang Masuk</a>
            </li>
            <li>
                <a href="admin.php?pages=b_keluar"><i class="fa-solid fa-cart-flatbed"></i>Barang Keluar</a>
            </li>
            <li>
                <a href="lihat_stok.php"><i class="fa-solid fa-layer-group"></i>Lihat Stok</a>
            </li>
            <li class="dropdown">
            <a href="#" class="dropdown-toggle"><i class="fas fa-file-invoice"></i>Laporan Stok</a>
                <ul class="dropdown-menu">
                    <li><a href="laporan_BM.php">Laporan Stok Barang Masuk</a></li>
                    <li><a href="laporan_BK.php">Laporan Stok Barang Keluar</a></li>
                </ul>
            </li>
                <a href="admin.php?pages=Lihat_kontak"><i class="fa-solid fa-address-book"></i>Lihat Kontak</a>
            </li>
            <li>
                <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i>Logout</a>
            </li>
        </ul>

        
    </div>
</div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dropdownToggles = document.querySelectorAll(".dropdown-toggle");

            dropdownToggles.forEach((toggle) => {
                toggle.addEventListener("click", function (e) {
                    e.preventDefault();
                    const parent = this.parentElement;

                    parent.classList.toggle("active");

                    document.querySelectorAll(".dropdown").forEach((dropdown) => {
                        if (dropdown !== parent) {
                            dropdown.classList.remove("active");
                        }
                    });
                });
            });
        });
    </script>