<?php
/**
 * FUNGSI: Menampilkan statistik Gaji per departemen (TUGAS 1.1)
 */

include 'views/header.php';
?>

<h2>Statistik Gaji per Departemen</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data ini di-generate secara real-time menggunakan fungsi agregat <code>AVG()</code>, <code>MAX()</code>, dan <code>MIN()</code>.
</p>

<?php if ($stats->rowCount() > 0): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Rata-rata Gaji</th>
            <th>Gaji Tertinggi</th>
            <th>Gaji Terendah</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($dept = $stats->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($dept['department']); ?></strong></td>
            <td><strong>Rp <?php echo number_format($dept['avg_salary'], 0, ',', '.'); ?></strong></td>
            <td style="color: #27ae60;">Rp <?php echo number_format($dept['max_salary'], 0, ',', '.'); ?></td>
            <td style="color: #c0392b;">Rp <?php echo number_format($dept['min_salary'], 0, ',', '.'); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <div class="alert alert-error">Tidak ada data gaji untuk ditampilkan.</div>
<?php endif; ?>

<?php include 'views/footer.php'; ?>