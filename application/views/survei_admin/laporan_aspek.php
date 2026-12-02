<div class="container-fluid sk-wrap">
<style>
	.sk-wrap { --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --blue:#2563eb; --gold:#f59e0b; color:var(--ink); padding-bottom:16px; }
	.sk-header { background:linear-gradient(135deg,#102a43,#1e4e79 62%,#2563eb); color:#fff; border-radius:14px; padding:20px 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; }
	.sk-header h2 { margin:0; font-size:1.1rem; font-weight:800; }
	.sk-header p { margin:4px 0 0; font-size:.78rem; color:#cfe3f7; }
	.sk-actions { display:flex; gap:8px; flex-wrap:wrap; }
	.sk-btn { display:inline-flex; align-items:center; gap:6px; padding:8px 13px; border:1px solid rgba(255,255,255,.32); border-radius:9px; color:#fff; background:rgba(255,255,255,.14); font-size:.78rem; font-weight:700; text-decoration:none; }
	.sk-btn:hover { color:#fff; background:rgba(255,255,255,.26); text-decoration:none; }
	.sk-panel { margin-top:16px; background:#fff; border:1px solid var(--line); border-radius:12px; box-shadow:0 2px 8px rgba(15,23,42,.04); }
	.sk-head { padding:14px 18px; border-bottom:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; }
	.sk-head h3 { margin:0; color:#1b3a5c; font-size:.9rem; font-weight:800; }
	.sk-head span { color:var(--muted); font-size:.74rem; }
	.sk-filter { padding:14px 18px; display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap; }
	.sk-filter .field { display:flex; flex-direction:column; gap:5px; }
	.sk-filter label { color:var(--muted); font-size:.66rem; font-weight:800; text-transform:uppercase; }
	.sk-filter select { min-width:140px; padding:8px 10px; border:1px solid var(--line); border-radius:8px; background:#f8fafc; color:#334155; font-size:.8rem; }
	.sk-filter button { padding:9px 16px; border:0; border-radius:8px; color:#fff; background:var(--blue); font-size:.8rem; font-weight:700; cursor:pointer; }
	.sk-reset { padding-bottom:9px; color:var(--muted); font-size:.76rem; }
	.sk-table-wrap { overflow-x:auto; }
	.sk-table { width:100%; border-collapse:collapse; font-size:.8rem; }
	.sk-table th { padding:11px 13px; background:#f8fafc; color:var(--muted); border-bottom:1px solid var(--line); font-size:.66rem; text-align:left; text-transform:uppercase; white-space:nowrap; }
	.sk-table td { padding:11px 13px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
	.sk-table tr:last-child td { border-bottom:0; }
	.sk-stars { color:var(--gold); white-space:nowrap; }
	.sk-count { display:inline-block; min-width:28px; color:var(--blue); font-weight:800; text-align:center; text-decoration:underline; }
	.sk-count.zero { color:#94a3b8; text-decoration:none; }
	.sk-aspek { display:flex; align-items:center; gap:9px; font-weight:700; }
	.sk-aspek i { color:var(--blue); }
	.sk-empty { padding:28px 16px; color:var(--muted); text-align:center; }
	@media(max-width:576px) { .sk-filter { align-items:stretch; flex-direction:column; } .sk-filter select { width:100%; } }
</style>

<div class="sk-header">
	<div>
		<h2><i class="fas fa-star-half-alt"></i> Laporan Detail Aspek Survei</h2>
		<p>Jumlah penilaian setiap aspek untuk bintang 1 sampai 5</p>
	</div>
	<div class="sk-actions">
		<a class="sk-btn" href="<?= site_url('survei_admin'); ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
		<a class="sk-btn" href="<?= site_url('survei_admin/data'); ?>"><i class="fas fa-list"></i> Data Survei</a>
	</div>
</div>

<div class="sk-panel">
	<form method="get" action="<?= site_url('survei_admin/laporan_aspek'); ?>" class="sk-filter">
		<div class="field">
			<label for="f-bulan">Bulan</label>
			<select id="f-bulan" name="bulan">
				<option value="">Semua bulan</option>
				<?php foreach ($bulan as $no => $nama): ?>
					<option value="<?= $no; ?>" <?= isset($f['bulan']) && (int) $f['bulan'] === $no ? 'selected' : ''; ?>><?= html_escape($nama); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="field">
			<label for="f-tahun">Tahun</label>
			<select id="f-tahun" name="tahun">
				<option value="">Semua tahun</option>
				<?php foreach ($tahun as $th): ?>
					<option value="<?= (int) $th; ?>" <?= isset($f['tahun']) && (int) $f['tahun'] === (int) $th ? 'selected' : ''; ?>><?= (int) $th; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="field">
			<label for="f-unit">Unit</label>
			<select id="f-unit" name="unit">
				<option value="">Semua unit</option>
				<?php foreach ($unit as $u): ?>
					<option value="<?= (int) $u->id_unit; ?>" <?= isset($f['id_unit']) && (int) $f['id_unit'] === (int) $u->id_unit ? 'selected' : ''; ?>><?= html_escape($u->nm_unit); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="field">
			<label for="f-skor">Bintang</label>
			<select id="f-skor" name="skor">
				<option value="">Semua bintang</option>
				<?php foreach ($label_skor as $nilai => $label): ?>
					<option value="<?= (int) $nilai; ?>" <?= isset($f['skor']) && (int) $f['skor'] === (int) $nilai ? 'selected' : ''; ?>><?= (int) $nilai; ?> bintang - <?= html_escape($label); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<button type="submit"><i class="fas fa-filter"></i> Terapkan</button>
		<?php if (!empty($f)): ?><a class="sk-reset" href="<?= site_url('survei_admin/laporan_aspek'); ?>"><i class="fas fa-times"></i> Reset</a><?php endif; ?>
	</form>
</div>

<div class="sk-panel">
	<div class="sk-head">
		<h3>Distribusi Bintang per Aspek</h3>
		<span>Klik angka untuk melihat jawaban dengan bintang tersebut</span>
	</div>
	<div class="sk-table-wrap">
		<table class="sk-table">
			<thead>
				<tr>
					<th>Aspek Layanan</th>
					<th>Total</th>
					<?php foreach ($label_skor as $nilai => $label): ?>
						<th><span class="sk-stars"><?= (int) $nilai; ?> <i class="fas fa-star"></i></span><br><?= html_escape($label); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
			<?php if (empty($rekap_aspek)): ?>
				<tr><td colspan="7" class="sk-empty">Belum ada jawaban survei untuk filter yang dipilih.</td></tr>
			<?php else: foreach ($rekap_aspek as $a): ?>
				<tr>
					<td><div class="sk-aspek"><i class="<?= html_escape($a->icon); ?>"></i><?= html_escape($a->nama_aspek); ?></div></td>
					<td><strong><?= (int) $a->jml; ?></strong></td>
					<?php foreach ($label_skor as $nilai => $label):
						$jml = (int) $a->{'skor_' . $nilai};
						$params = array();
						foreach (array('bulan', 'tahun', 'id_unit') as $key) {
							if (isset($f[$key])) {
								$params[$key === 'id_unit' ? 'unit' : $key] = $f[$key];
							}
						}
						$params['skor'] = $nilai;
						$url = site_url('survei_admin/laporan_aspek') . '?' . http_build_query($params);
						?>
						<td><?= $jml > 0 ? '<a class="sk-count" href="' . html_escape($url) . '">' . $jml . '</a>' : '<span class="sk-count zero">0</span>'; ?></td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php if (isset($f['skor'])): ?>
<div class="sk-panel">
	<div class="sk-head">
		<h3>Detail Jawaban <?= (int) $f['skor']; ?> Bintang - <?= html_escape($label_skor[$f['skor']]); ?></h3>
		<span><?= count($detail_skor); ?> jawaban aspek</span>
	</div>
	<div class="sk-table-wrap">
		<table class="sk-table">
			<thead>
				<tr><th>Tanggal Survei</th><th>Kode</th><th>Responden</th><th>Unit</th><th>Aspek</th><th>Nilai</th><th>Aksi</th></tr>
			</thead>
			<tbody>
			<?php if (empty($detail_skor)): ?>
				<tr><td colspan="7" class="sk-empty">Tidak ada jawaban untuk bintang dan filter yang dipilih.</td></tr>
			<?php else: foreach ($detail_skor as $jawaban): ?>
				<tr>
					<td><?= date('d M Y H:i', strtotime($jawaban->tanggal_survei)); ?></td>
					<td><strong><?= html_escape($jawaban->kode); ?></strong></td>
					<td><?= (int) $jawaban->is_anonim === 1 ? '(Anonim)' : html_escape($jawaban->nama ?: '-'); ?></td>
					<td><?= html_escape($jawaban->nm_unit ?: '-'); ?></td>
					<td><i class="<?= html_escape($jawaban->icon); ?>"></i> <?= html_escape($jawaban->nama_aspek); ?></td>
					<td><span class="sk-stars"><?= (int) $jawaban->skor; ?> <i class="fas fa-star"></i></span></td>
					<td><a href="<?= site_url('survei_admin/detail/' . (int) $jawaban->id_responden); ?>">Lihat survei</a></td>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
</div>
<?php endif; ?>
</div>
