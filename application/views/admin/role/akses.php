
<main class="app-main">
    <section class="content-header">
        <div class="container-fluid">
            <div class="page-heading-card">
                <h3>Pengaturan Hak Akses</h3>
                <p>
                    Role: <strong><?= html_escape($role->nama_role); ?></strong>
                </p>
            </div>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Permission</h3>
                </div>

                <form method="POST"
                      action="<?= site_url('role/simpan_akses/' . $role->id); ?>">

                    <?php if ($this->config->item('csrf_protection')): ?>
                        <input type="hidden"
                               name="<?= $this->security->get_csrf_token_name(); ?>"
                               value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php endif; ?>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Menu / Permission</th>
                                    <th class="text-center">View</th>
                                    <th class="text-center">Add</th>
                                    <th class="text-center">Edit</th>
                                    <th class="text-center">Delete</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($permissions)): ?>
                                    <?php foreach ($permissions as $permission): ?>
                                        <?php
                                        $permission_id = $permission->id;
                                        $akses_role = $akses[$permission_id] ?? null;
                                        ?>

                                        <tr>
                                            <td>
                                                <strong>
                                                    <?= html_escape($permission->nama_permission); ?>
                                                </strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?= html_escape($permission->deskripsi ?? ''); ?>
                                                </small>
                                            </td>

                                            <?php foreach (['view', 'add', 'edit', 'delete'] as $aksi): ?>
                                                <?php
                                                $kolom = 'can_' . $aksi;
                                                $checked = $akses_role && (int) $akses_role->$kolom === 1;
                                                ?>

                                                <td class="text-center">
                                                    <input type="checkbox"
                                                           name="akses[<?= $permission_id; ?>][<?= $aksi; ?>]"
                                                           value="1"
                                                           <?= $checked ? 'checked' : ''; ?>>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada data permission.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Hak Akses
                        </button>

                        <a href="<?= site_url('role'); ?>" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </section>
</main>
