<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Template Transaksi</div>
            <div class="page-subtitle">Template menghasilkan baris jurnal siap pakai pada form jurnal baru</div>
        </div>
        <div class="no-print">
            <?php if ($can_manage) { ?><a href="<?=site_url('accounting/master/template_form');?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i> Template Baru</a><?php } ?>
            <a href="<?=site_url('accounting/master');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Master Data</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Sumber</th><th>Deskripsi</th><th class="text-center">Status</th><?php if ($can_manage) { ?><th class="text-center">Aksi</th><?php } ?></tr></thead>
                    <tbody>
                        <?php if (empty($rows)) { ?><tr><td colspan="<?=$can_manage ? 6 : 5;?>" class="empty-state">Belum ada template transaksi.</td></tr><?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td class="account-code"><?=html_escape($r->kode);?></td>
                            <td><?=html_escape($r->nama);?></td>
                            <td><span class="badge badge-light border"><?=html_escape((string) $r->sumber);?></span></td>
                            <td class="small"><?=html_escape((string) $r->deskripsi);?></td>
                            <td class="text-center"><?=accounting_status_badge((int) $r->is_active === 1 ? 'active' : 'inactive');?></td>
                            <?php if ($can_manage) { ?>
                            <td class="text-center text-nowrap">
                                <a href="<?=site_url('accounting/master/template_form/' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="post" action="<?=site_url('accounting/master/toggle_template/' . (int) $r->id);?>" class="d-inline" data-confirm="Ubah status template ini?">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-power-off"></i></button>
                                </form>
                            </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
