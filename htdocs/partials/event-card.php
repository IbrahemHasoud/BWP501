<div class="card event-card">
    <img src="<?= h(image_url($event['image'])) ?>" class="event-img" alt="<?= h($event['title']) ?>">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="badge <?= category_badge_class($event['category']) ?>"><?= h($event['category']) ?></span>
            <small class="text-muted"><?= h($event['event_date']) ?></small>
        </div>
        <h5 class="card-title"><?= h($event['title']) ?></h5>
        <p class="card-text text-muted flex-grow-1"><?= h(short_text($event['description'])) ?></p>
        <p class="small mb-3">📍 <?= h($event['location']) ?></p>
        <a href="<?= url('event.php?id=' . $event['id']) ?>" class="btn btn-primary mt-auto" data-i18n="details">التفاصيل</a>
    </div>
</div>
