<?php
/**
 * FUNGSI: Menampilkan ringkasan karyawan global (TUGAS 1.3)
 */

include 'views/header.php';
?>

<h2>Ringkasan Karyawan (Global)</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Ringkasan global perusahaan menggunakan fungsi agregat <code>COUNT()</code>, <code>SUM()</code>, dan <code>AVG()</code>.
</p>

<div class="dashboard-cards">
    <div class="card" style="border-left-color: #f39c12;">
        <h3>Total Karyawan</h3>
        <div class="number" style="color: #f39c12;"><?php echo $overview['total_employees']; ?></div>
    </div>
    <div class="card" style="border-left-color: #27ae60;">
        <h3>Total Gaji Bulanan</h3>
        <div class="number" style="color: #27ae60; font-size: 1.5rem;">
            Rp <?php echo number_format($overview['total_monthly_salary'], 0, ',', '.'); ?>
        </div>
    </div>
    <div class="card" style="border-left-color: #3498db;">
        <h3>Rata-rata Masa Kerja</h3>
        <div class="number" style="color: #3498db;"><?php echo $overview['avg_years_service']; ?> tahun</div>
    </div>
</div>

<?php include 'views/footer.php'; ?>