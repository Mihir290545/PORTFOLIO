<h1>Skills Management</h1>

<div class="grid-2" style="margin-bottom: 2rem;">
    <div class="card">
        <h3>Add Skill Category</h3>
        <form method="post" action="/admin/skills/categories">
            <?= \App\Services\CsrfService::field('admin_skill_cat') ?>
            <input type="hidden" name="_csrf_form" value="admin_skill_cat">
            <div class="form-group">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Display Order</label>
                <input type="number" name="display_order" class="form-control" value="0">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Add Category</button>
        </form>
    </div>

    <div class="card">
        <h3>Add Skill</h3>
        <form method="post" action="/admin/skills">
            <?= \App\Services\CsrfService::field('admin_skill_add') ?>
            <input type="hidden" name="_csrf_form" value="admin_skill_add">
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"><?= $e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Skill Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Display Order</label>
                <input type="number" name="display_order" class="form-control" value="0">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Add Skill</button>
        </form>
    </div>
</div>

<div class="grid-2">
    <?php foreach ($categories as $cat): ?>
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                <h3 style="margin: 0;"><?= $e($cat['name']) ?></h3>
                <form method="post" action="/admin/skills/categories/<?= (int) $cat['id'] ?>/delete" onsubmit="return confirm('Delete category and all its skills?');">
                    <?= \App\Services\CsrfService::field('admin_cat_del') ?>
                    <input type="hidden" name="_csrf_form" value="admin_cat_del">
                    <button type="submit" class="btn btn-secondary btn-sm">Delete Category</button>
                </form>
            </div>
            <table class="admin-table">
                <tbody>
                    <?php foreach ($cat['skills'] as $skill): ?>
                        <tr>
                            <td><?= $e($skill['name']) ?></td>
                            <td style="text-align: right;">
                                <form method="post" action="/admin/skills/<?= (int) $skill['id'] ?>/delete">
                                    <?= \App\Services\CsrfService::field('admin_skill_del') ?>
                                    <input type="hidden" name="_csrf_form" value="admin_skill_del">
                                    <button type="submit" class="btn btn-secondary btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>
</div>
