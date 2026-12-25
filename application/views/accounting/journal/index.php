<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Jurnal Umum</div>
            <div class="page-subtitle">Pencatatan transaksi double-entry, persetujuan, dan pembalikan jurnal</div>
        </div>
        <?php if ($can_create) { ?>
            <a href="<?=site_url('accounting/journal/create');?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i> Buat Jurnal</a>
        <?php } ?>
    </div>

    <div class="mb-3">
        <span class="badge badge-secondary p-2 mr-1">Draft: <?=(int) $status_count['draft'];?></span>
        <span class="badge badge-warning p-2 mr-1">Submitted: <?=(int) $status_count['submitted'];?></span>
        <span class="badge badge-success p-2 mr-1">Approved: <?=(int) $status_count['approved'];?></span>
        <span class="badge badge-danger p-2 mr-1">Rejected: <?=(int) $status_count['rejected'];?></span>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/journal');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Cari</label>
                    <input type="text" name="q" value="<?=html_escape($filters['q']);?>" class="form-control form-control-sm" placeholder="No jurnal, referensi, deskripsi">
                </div>
                <div class="col-md-2 mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <?php foreach (array('draft', 'submitted', 'approved', 'rejected') as $st) { ?>
                            <option value="<?=$st;?>" <?=$filters['status'] === $st ? 'selected' : '';?>><?=ucfirst($st);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Sumber</label>
                    <select name="sumber" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <?php foreach ($sumber_options as $s) { ?>
                            <option value="<?=html_escape($s);?>" <?=$filters['sumber'] === $s ? 'selected' : '';?>><?=html_escape($s);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Mulai Tanggal</label>
                    <input type="date" name="mulai" value="<?=html_escape($filters['mulai']);?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 mb-2">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" value="<?=html_escape($filters['sampai']);?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-1 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fas fa-search"></i></button>
                </div>
                <div class="col-md-3 mb-2">
                    <label>Periode</label>
                    <select name="periode_id" class="form-control form-control-sm">
                        <option value="0">Semua</option>
                        <?php foreach ($periods as $p) { ?>
                            <option value="<?=(int) $p->id;?>" <?=(int) $filters['periode_id'] === (int) $p->id ? 'selected' : '';?>><?=html_escape($p->nama . ' (' . $p->status . ')');?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label>Akun</label>
                    <select name="akun_id" class="form-control form-control-sm">
                        <option value="0">Semua</option>
                        <?php foreach ($accounts as $a) { ?>
                            <option value="<?=(int) $a->id;?>" <?=(int) $filters['akun_id'] === (int) $a->id ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label>Unit</label>
                    <select name="unit_id" class="form-control form-control-sm">
                        <option value="0">Semua</option>
                        <?php foreach ($units as $u) { ?>
                            <option value="<?=(int) $u->id_unit;?>" <?=(int) $filters['unit_id'] === (int) $u->id_unit ? 'selected' : '';?>><?=html_escape($u->nm_unit);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="<?=site_url('accounting/journal');?>" class="btn btn-sm btn-light border">Reset Filter</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>No Jurnal</th>
                            <th>Tanggal</th>
                            <th>Sumber</th>
                            <th>Referensi</th>
                            <th>Deskripsi</th>
                            <th class="num">Total Debit</th>
                            <th class="text-center">Baris</th>
                            <th class="text-center">Status</th>
                            <th>Dibuat</th>
                            <th class="text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)) { ?>
                            <tr><td colspan="10" class="empty-state">Belum ada jurnal yang sesuai filter.</td></tr>
                        <?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td><a href="<?=site_url('accounting/journal/detail/' . (int) $r->id);?>" class="font-weight-bold account-code"><?=html_escape($r->nomor_jurnal);?></a></td>
                            <td><?=accounting_date_id($r->tanggal);?></td>
                            <td><span class="badge badge-light border"><?=html_escape($r->sumber);?></span></td>
                            <td><?=html_escape((string) $r->referensi);?></td>
                            <td class="small"><?=html_escape($r->deskripsi);?></td>
                            <td class="num"><?=accounting_money($r->total_debit);?></td>
                            <td class="text-center"><?=(int) $r->jumlah_baris;?></td>
                            <td class="text-center"><?=accounting_status_badge($r->status);?></td>
                            <td class="small"><?=html_escape((string) $r->dibuat_nama);?></td>
                            <td class="text-center no-print">
                                <a href="<?=site_url('accounting/journal/detail/' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary" title="Detail"><i class="fas fa-eye"></i></a>
                                <?php if ($can_edit && in_array($r->status, array('draft', 'rejected'), TRUE)) { ?>
                                    <a href="<?=site_url('accounting/journal/edit/' . (int) $r->id);?>" class="btn btn-sm btn-outline-secondary" title="Ubah"><i class="fas fa-edit"></i></a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small text-muted">Total <?=(int) $total;?> jurnal</div>
                <div><?=$pagination;?></div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
