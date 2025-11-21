<h1 class="fw-bold mb-4"><?= $data['page_title'] ?></h1>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Pemesan</th>
                    <th>Email</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['transactions'] as $tx): ?>
                <tr>
                    <td class="fw-bold"><?= $tx['order_id'] ?></td>
                    <td><?= $tx['user_name'] ?></td>
                    <td><?= $tx['customer_email'] ?></td>
                    <td class="fw-bold">Rp <?= number_format($tx['total_amount'], 0, ',', '.') ?></td>
                    <td>
                        <span
                            class="badge rounded-pill bg-<?= $tx['payment_status'] == 'paid' ? 'success' : 'warning' ?> text-dark text-capitalize">
                            <?= $tx['payment_status'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= BASEURL ?>/admin/edit/<?= $tx['id'] ?>"
                            class="btn btn-sm btn-outline-dark rounded-pill">
                            <i class="fa-solid fa-pen-to-square"></i> Ubah Status
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
