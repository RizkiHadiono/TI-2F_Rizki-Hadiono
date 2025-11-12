<?php
/**
 * FUNGSI: Menampilkan statistik Karyawan berdasarkan Masa Kerja (TUGAS 1.2)
 */

include 'views/header.php';
?>

<h2>Statistik Karyawan Berdasarkan Masa Kerja</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data dikelompokkan menggunakan <code>CASE WHEN</code> dan <code>COUNT()</code>.
</p>

<?php if ($stats->rowCount() > 0): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Level Pengalaman</th>
            <th>Jumlah Karyawan</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($level = $stats->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($level['experience_level']); ?></strong></td>
            <td style="text-align: center; ">
                <span style="padding: 0.25rem 0.75rem; background: #667eea; color: white; border-radius: 20px; ">
                    <?php echo $level['total_employees']; ?>
                </span>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <div class="alert alert-error">Tidak ada data masa kerja untuk ditampilkan.</div>
<?php endif; ?>

<?php include 'views/footer.php'; ?>