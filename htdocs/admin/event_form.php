<?php
$isEdit = isset($event) && !empty($event['id']);
?>
<form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">عنوان الفعالية</label>
            <input type="text" name="title" class="form-control" required value="<?= h($event['title'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">التصنيف</label>
            <select name="category" class="form-select" required>
                <?php foreach (categories() as $cat): ?>
                    <option value="<?= h($cat) ?>" <?= (($event['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= h($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">التاريخ</label>
            <input type="date" name="event_date" class="form-control" required value="<?= h($event['event_date'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">المكان</label>
            <input type="text" name="location" class="form-control" required value="<?= h($event['location'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">رابط صورة من الإنترنت اختياري</label>
            <input type="url" name="image" class="form-control" placeholder="https://..." value="<?= h($event['image'] ?? '') ?>">
            <div class="form-text">يمكن تركه فارغاً ورفع صورة من الجهاز؛ سيتم تخزين الصورة في الاستضافة داخل assets/img/uploads.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label">رفع صورة من الجهاز</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
        </div>
        <div class="col-12">
            <label class="form-label">الوصف الكامل</label>
            <textarea name="description" rows="7" class="form-control" required><?= h($event['description'] ?? '') ?></textarea>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'حفظ التعديلات' : 'إضافة الفعالية' ?></button>
        <a href="<?= url('admin/dashboard.php') ?>" class="btn btn-outline-secondary">إلغاء</a>
    </div>
</form>
